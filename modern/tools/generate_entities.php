<?php

require __DIR__ . '/../vendor/autoload.php';

use Symfony\Component\Yaml\Yaml;

/**
 * Elimina claves duplicadas dentro del mismo bloque YAML.
 * El YAML legacy de Propel tiene onDelete repetido en algunas columnas.
 */
function sanitizeYaml(string $content): string
{
    $lines = preg_split("/\r\n|\n|\r/", $content);
    $out = [];
    $seen = [];
    $prevIndent = -1;

    foreach ($lines as $line) {
        if (preg_match('/^(\s*)([\w-]+)\s*:(?:\s|$)/', $line, $m)) {
            $indent = strlen($m[1]);
            $key = $m[2];

            if ($indent < $prevIndent) {
                foreach (array_keys($seen) as $level) {
                    if ($level >= $indent) {
                        unset($seen[$level]);
                    }
                }
            } elseif ($indent === $prevIndent) {
                foreach (array_keys($seen) as $level) {
                    if ($level > $indent) {
                        unset($seen[$level]);
                    }
                }
            } else {
                unset($seen[$indent]);
            }

            if (isset($seen[$indent][$key])) {
                continue;
            }
            $seen[$indent][$key] = true;
            $prevIndent = $indent;
        }
        $out[] = $line;
    }

    return implode("\n", $out);
}

function snakeCase(string $name): string
{
    return strtolower(preg_replace('/(?<!^)[A-Z]/', '_$0', $name));
}

function normalizeClassName(string $name): string
{
    return pascalCase($name);
}

function camelCase(string $name): string
{
    return lcfirst(str_replace(' ', '', ucwords(str_replace('_', ' ', $name))));
}

function pascalCase(string $name): string
{
    return str_replace(' ', '', ucwords(str_replace('_', ' ', $name)));
}

/** @return array{type:string, params:array<string,string|int>} */
function mapType(?string $raw, array $meta): array
{
    $type = strtolower(trim((string) $raw));
    $params = [];

    if (preg_match('/^varchar\((\d+)\)$/', $type, $m)) {
        return ['type' => 'Types::STRING', 'params' => ['length' => (int) $m[1]]];
    }

    switch ($type) {
        case '':
        case 'integer':
        case 'bigint':
            return ['type' => $type === 'bigint' ? 'Types::BIGINT' : 'Types::INTEGER', 'params' => $params];
        case 'boolean':
            return ['type' => 'Types::BOOLEAN', 'params' => $params];
        case 'longvarchar':
            return ['type' => 'Types::TEXT', 'params' => $params];
        case 'decimal':
            $params['precision'] = (int) ($meta['size'] ?? 10);
            $params['scale'] = (int) ($meta['scale'] ?? 2);
            return ['type' => 'Types::DECIMAL', 'params' => $params];
        case 'float':
            return ['type' => 'Types::FLOAT', 'params' => $params];
        case 'date':
            return ['type' => 'Types::DATE_IMMUTABLE', 'params' => $params];
        case 'time':
            return ['type' => 'Types::TIME_IMMUTABLE', 'params' => $params];
        case 'blob':
            return ['type' => 'Types::BLOB', 'params' => $params];
        default:
            if (preg_match('/^varchar\((\d+)\)$/', $type, $m)) {
                return ['type' => 'Types::STRING', 'params' => ['length' => (int) $m[1]]];
            }
            fwrite(STDERR, "  Tipo no mapeado: '$type' — se usa text\n");
            return ['type' => 'Types::TEXT', 'params' => $params];
    }
}

function renderValue(mixed $value): string
{
    if ($value === null || strtolower((string) $value) === 'null') {
        return 'null';
    }
    if (is_bool($value)) {
        return $value ? 'true' : 'false';
    }
    if (strtolower((string) $value) === 'true') {
        return 'true';
    }
    if (strtolower((string) $value) === 'false') {
        return 'false';
    }
    if (is_numeric($value)) {
        return (string) $value;
    }
    return "'" . str_replace("'", "''", (string) $value) . "'";
}

$root = dirname(dirname(__DIR__));
$files = glob("$root/config/*schema.yml");
$classes = [];
$duplicateClasses = [];

foreach ($files as $file) {
    $data = Yaml::parse(sanitizeYaml(file_get_contents($file)));
    foreach (($data['classes'] ?? []) as $name => $def) {
        if (isset($classes[$name])) {
            $duplicateClasses[] = $name . ' (' . basename($file) . ')';
            continue;
        }
        $classes[$name] = [
            'file' => basename($file),
            'table' => $def['tableName'] ?? $def['tablename'] ?? snakeCase((string) $name),
            'class' => normalizeClassName((string) $name),
            'columns' => $def['columns'] ?? [],
            'uniques' => $def['columns']['_uniques'] ?? [],
            'indexes' => $def['columns']['_indexes'] ?? [],
        ];
    }
}

// Tabla del plugin sfGuard, referenciada desde person-schema.yml.
// Se incluye como entidad mínima de compatibilidad; la seguridad se rediseñará en Symfony.
$classes['SfGuardUser'] = [
    'file' => 'sfGuardPlugin (stub)',
    'table' => 'sf_guard_user',
    'class' => 'SfGuardUser',
    'columns' => [
        'id' => [],
        'username' => ['type' => 'varchar(255)', 'required' => true],
    ],
    'uniques' => [],
    'indexes' => [],
];

$byTable = [];
foreach ($classes as $name => $def) {
    $byTable[$def['table']] = $def['class'];
}

// Propel agrega una columna id implícita cuando la clase no declara clave primaria.
foreach ($classes as $name => $def) {
    $hasId = array_key_exists('id', $def['columns']);
    $hasPk = false;
    foreach ($def['columns'] as $meta) {
        if (is_array($meta) && !empty($meta['primaryKey']) && str_starts_with(strtolower((string) $meta['primaryKey']), 'true')) {
            $hasPk = true;
            break;
        }
    }
    if (!$hasId && !$hasPk) {
        $classes[$name]['columns'] = ['id' => []] + $def['columns'];
        echo "  id implícito agregado a $name\n";
    }
}

$unresolved = [];
foreach ($classes as $def) {
    foreach ($def['columns'] as $col => $meta) {
        if (is_array($meta) && isset($meta['foreignTable']) && !isset($byTable[$meta['foreignTable']])) {
            $unresolved[$meta['foreignTable']] = ($unresolved[$meta['foreignTable']] ?? 0) + 1;
        }
    }
}

echo 'archivos=' . count($files) . ' clases=' . count($classes) . ' tablas_resueltas=' . count($byTable) . "\n";
echo 'duplicados=' . (implode(', ', $duplicateClasses) ?: 'ninguno') . "\n";
echo 'tablas_sin_entidad=' . (implode(', ', array_keys($unresolved)) ?: 'ninguna') . "\n";

$targetDir = "$root/modern/src/Entity";
if (!is_dir($targetDir)) {
    mkdir($targetDir, 0777, true);
}

$fkCount = 0;
$generated = [];

foreach ($classes as $name => $def) {
    $className = $def['class'];
    if (!preg_match('/^[A-Z][A-Za-z0-9]*$/', $className)) {
        fwrite(STDERR, "  Nombre de clase inválido: '$className' — se omite\n");
        continue;
    }

    $properties = [];
    $methods = [];
    $usesRelation = false;
    $usedProps = [];
    $pkGenerated = false;

    foreach ($def['columns'] as $col => $meta) {
        if (!is_string($col) || str_starts_with($col, '_')) {
            continue;
        }
        $meta = is_array($meta) ? $meta : [];
        $prop = camelCase($col);
        $isPk = $col === 'id' || ($meta['primaryKey'] ?? false) === true;

        if ($isPk && !$pkGenerated) {
            $properties[] = "    #[ORM\\Id]\n    #[ORM\\GeneratedValue]\n    #[ORM\\Column(type: Types::INTEGER)]\n    private ?int \$id = null;";
            $methods[] = "    public function getId(): ?int\n    {\n        return \$this->id;\n    }\n\n    public function setId(?int \$id): static\n    {\n        \$this->id = \$id;\n\n        return \$this;\n    }";
            $usedProps['id'] = true;
            $pkGenerated = true;
            continue;
        }

        $foreignTable = $meta['foreignTable'] ?? null;
        if ($foreignTable !== null && isset($byTable[$foreignTable]) && !$isPk) {
            $target = $byTable[$foreignTable];
            $relProp = preg_replace('/_id$/', '', $col) ?: $col;
            $relProp = camelCase($relProp);
            if (isset($usedProps[$relProp]) || $relProp === '') {
                $relProp = camelCase(snakeCase($target)) . 'Rel';
            }
            while (isset($usedProps[$relProp])) {
                $relProp .= 'Rel';
            }
            $usedProps[$relProp] = true;

            $nullable = !($meta['required'] ?? false);
            $onDelete = strtoupper(str_replace('-', '_', (string) ($meta['onDelete'] ?? '')));
            $onDelete = match ($onDelete) {
                'CASCADE' => 'CASCADE',
                'SETNULL', 'SET_NULL' => 'SET NULL',
                'RESTRICT' => 'RESTRICT',
                default => null,
            };
            $join = ["name: '$col'", "referencedColumnName: '" . ($meta['foreignReference'] ?? 'id') . "'", 'nullable: ' . ($nullable ? 'true' : 'false')];
            if ($onDelete !== null) {
                $join[] = "onDelete: '$onDelete'";
            }
            $properties[] = "    #[ORM\\ManyToOne(targetEntity: $target::class)]\n    #[ORM\\JoinColumn(" . implode(', ', $join) . ")]\n    private ?$target \$$relProp = null;";
            $methods[] = "    public function get" . ucfirst($relProp) . "(): ?$target\n    {\n        return \$this->$relProp;\n    }\n\n    public function set" . ucfirst($relProp) . "(?$target \$$relProp): static\n    {\n        \$this->$relProp = \$$relProp;\n\n        return \$this;\n    }";
            $usesRelation = true;
            $fkCount++;
            continue;
        }

        $rawType = $meta['type'] ?? ($col === 'created_at' || $col === 'updated_at' ? 'datetime' : null);
        if ($rawType === 'datetime') {
            $mapped = ['type' => 'Types::DATETIME_IMMUTABLE', 'params' => []];
        } else {
            $mapped = mapType($rawType === null ? null : (string) $rawType, $meta);
        }

        $isIdColumn = $col === 'id';
        $nullable = $isIdColumn ? false : !($meta['required'] ?? false);
        $columnAttrs = ["name: '$col'", 'type: ' . $mapped['type']];
        foreach ($mapped['params'] as $key => $value) {
            $columnAttrs[] = "$key: $value";
        }
        $columnAttrs[] = 'nullable: ' . ($nullable ? 'true' : 'false');

        $hasDefault = array_key_exists('default', $meta);
        $isDecimalDefault = $mapped['type'] === 'Types::DECIMAL'
            && $hasDefault
            && is_numeric($meta['default'])
            && strtolower((string) $meta['default']) !== 'null';
        // MariaDB normaliza los defaults decimales a la escala de la columna (0 -> 0.00).
        $defaultExpr = $isDecimalDefault
            ? "'" . number_format((float) $meta['default'], (int) ($mapped['params']['scale'] ?? 2), '.', '') . "'"
            : renderValue($meta['default'] ?? null);
        if ($hasDefault && strtolower((string) $meta['default']) !== 'null') {
            $columnAttrs[] = "options: ['default' => $defaultExpr]";
        }

        if (!isset($usedProps[$prop])) {
            $usedProps[$prop] = true;
        } else {
            $prop = $col;
        }

        $phpType = match ($mapped['type']) {
            'Types::INTEGER', 'Types::BIGINT' => 'int',
            'Types::BOOLEAN' => 'bool',
            'Types::FLOAT' => 'float',
            'Types::DECIMAL' => 'string',
            'Types::DATE_IMMUTABLE' => 'DateTimeImmutable',
            'Types::TIME_IMMUTABLE' => 'DateTimeImmutable',
            'Types::DATETIME_IMMUTABLE' => 'DateTimeImmutable',
            'Types::BLOB' => 'string',
            default => 'string',
        };
        $nullablePhp = $nullable || $hasDefault;
        $phpHint = ($nullablePhp ? '?' : '') . ($phpType === 'DateTimeImmutable' ? '\\DateTimeImmutable' : $phpType);
        $defaultInit = $nullablePhp ? ' = null' : '';
        if (!$nullablePhp && $hasDefault) {
            $defaultInit = ' = ' . $defaultExpr;
        }

        $properties[] = '    #[ORM\\Column(' . implode(', ', $columnAttrs) . ")]\n    private $phpHint \$$prop$defaultInit;";
        $setterType = $phpHint;
        $methods[] = "    public function get" . ucfirst($prop) . "(): $phpHint\n    {\n        return \$this->$prop;\n    }\n\n    public function set" . ucfirst($prop) . "($setterType \$$prop): static\n    {\n        \$this->$prop = \$$prop;\n\n        return \$this;\n    }";
    }

    $header = "<?php\n\nnamespace App\\Entity;\n\nuse Doctrine\\DBAL\\Types\\Types;\nuse Doctrine\\ORM\\Mapping as ORM;\n";
    if ($usesRelation) {
        $header .= "\n";
    }
    $classAttrs = "#[ORM\\Entity]\n#[ORM\\Table(name: '" . $def['table'] . "')]";
    if ($def['file'] === 'sfGuardPlugin (stub)') {
        $classAttrs = "/** Entidad mínima de compatibilidad con las claves foráneas del legacy. */\n" . $classAttrs;
    }
    $body = "$header\n$classAttrs\nclass $className\n{\n" . implode("\n\n", $properties) . "\n\n" . implode("\n\n", $methods) . "\n}\n";

    file_put_contents("$targetDir/$className.php", $body);
    $generated[] = $className;
}

echo 'entidades_generadas=' . count($generated) . " relaciones=$fkCount\n";
echo 'directorio=' . $targetDir . "\n";
