<?php

namespace App\Command;

use App\Entity\SfGuardUser;
use Doctrine\DBAL\Connection;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\Yaml\Yaml;

#[AsCommand(
    name: 'app:load-fixtures',
    description: 'Carga los fixtures YAML del legacy de Kimkëlen en la base moderna',
)]
final class LoadFixturesCommand extends Command
{
    /** @var array<string, array<string, int>> */
    private array $ids = [];

    private int $rows = 0;
    private int $unresolved = 0;
    private int $skippedFields = 0;
    private int $skippedClasses = 0;

    /** @var array<string, int> */
    private array $skippedFieldNames = [];

    /** @var array<int, string> */
    private array $unresolvedDetails = [];

    public function __construct(
        private readonly EntityManagerInterface $em,
        private readonly UserPasswordHasherInterface $hasher,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->addOption('force', null, InputOption::VALUE_NONE, 'Vacia las tablas antes de cargar');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        ini_set('memory_limit', '512M');
        $io = new SymfonyStyle($input, $output);
        $io->title('Carga de fixtures legacy (Propel YAML -> Doctrine)');

        $legacyDir = dirname(__DIR__, 3);
        $files = glob($legacyDir . '/data/fixtures/*.yml') ?: [];
        sort($files);

        if (!$files) {
            $io->error("No se encontraron fixtures en $legacyDir/data/fixtures");

            return Command::FAILURE;
        }

        $connection = $this->em->getConnection();
        $loadedClasses = [];
        $force = (bool) $input->getOption('force');
        if ($force) {
            $this->ids = [];
        }

        foreach ($files as $file) {
            $raw = $this->renderFixture(basename($file), $file);
            $data = Yaml::parse($this->sanitizeYaml($raw)) ?? [];
            unset($raw);

            $classes = [];
            foreach ($data as $fixtureClass => $records) {
                $entityClass = $this->entityClass((string) $fixtureClass);
                if ($entityClass === null) {
                    $io->text(sprintf('  <comment>omitida</comment> clase legacy %s (sin entidad moderna)', $fixtureClass));
                    $this->skippedClasses++;
                    continue;
                }
                $classes[] = $entityClass;
                $loadedClasses[$entityClass] = true;
            }

            if ($force) {
                $this->purge($connection, $classes);
            } elseif ($this->hasData($connection, $classes)) {
                $io->error('Las tablas destino ya tienen datos. Usá --force para vaciarlas antes de cargar.');

                return Command::FAILURE;
            }

            $before = $this->rows;

            foreach ($data as $fixtureClass => $records) {
                $entityClass = $this->entityClass((string) $fixtureClass);
                if ($entityClass === null) {
                    continue;
                }

                $metadata = $this->em->getClassMetadata($entityClass);
                $table = $metadata->getTableName();

                $fieldByColumn = [];
                foreach ($metadata->fieldMappings as $mapping) {
                    $fieldByColumn[$mapping['columnName']] = true;
                }

                /** @var array<string, string> $assocByColumn */
                $assocByColumn = [];
                foreach ($metadata->associationMappings as $mapping) {
                    foreach ($mapping['joinColumns'] as $joinColumn) {
                        $assocByColumn[$joinColumn['name']] = $mapping['targetEntity'];
                    }
                }

                $short = $this->shortName($entityClass);
                $connection->beginTransaction();

                try {
                    foreach ((array) $records as $symbol => $values) {
                        $row = [];
                        foreach ((array) $values as $column => $value) {
                            if (isset($assocByColumn[$column])) {
                                $targetShort = $this->shortName($assocByColumn[$column]);
                                if (is_string($value) && isset($this->ids[$targetShort][$value])) {
                                    $row[$column] = $this->ids[$targetShort][$value];
                                } elseif (is_numeric($value)) {
                                    $row[$column] = (int) $value;
                                } else {
                                    $row[$column] = null;
                                    $this->unresolved++;
                                    if (count($this->unresolvedDetails) < 20) {
                                        $this->unresolvedDetails[] = sprintf('%s.%s = %s', $short, $column, var_export($value, true));
                                    }
                                }
                                continue;
                            }

                            if (!isset($fieldByColumn[$column])) {
                                $this->skippedFields++;
                                $this->skippedFieldNames[(string) $column] = ($this->skippedFieldNames[(string) $column] ?? 0) + 1;
                                continue;
                            }

                            // sfGuard guardaba passwords en claro en los fixtures;
                            // Symfony los almacena hasheados.
                            if ($entityClass === SfGuardUser::class && $column === 'password') {
                                $user = (new SfGuardUser())->setUsername((string) ($values['username'] ?? ''));
                                $row['password'] = $this->hasher->hashPassword($user, ltrim((string) $value, '@'));
                                continue;
                            }

                            if (is_bool($value)) {
                                $value = $value ? 1 : 0;
                            }
                            if (is_array($value)) {
                                $value = null;
                            }
                            $row[$column] = $value;
                        }

                        $connection->insert($table, $row);
                        $id = (int) $connection->lastInsertId();
                        $this->ids[$short][(string) $symbol] = $id;
                        if ($fixtureClass !== $short) {
                            $this->ids[(string) $fixtureClass][(string) $symbol] = $id;
                        }
                        $this->rows++;
                    }
                    $connection->commit();
                } catch (\Throwable $e) {
                    $connection->rollBack();
                    $io->error(sprintf('Error en %s (%s): %s', basename($file), $short, $e->getMessage()));

                    return Command::FAILURE;
                }
            }

            $io->text(sprintf('  %s: %s registros', basename($file), number_format($this->rows - $before)));
            unset($data);
            gc_collect_cycles();
        }

        if ($this->unresolvedDetails) {
            $io->warning('Referencias sin resolver: ' . implode(', ', $this->unresolvedDetails));
        }
        if ($this->skippedFieldNames) {
            $detalle = [];
            foreach ($this->skippedFieldNames as $column => $n) {
                $detalle[] = "$column ($n)";
            }
            $io->note('Campos ignorados: ' . implode(', ', $detalle));
        }

        $io->success(sprintf(
            "Cargados %s registros en %d clases. Referencias sin resolver: %d. Campos ignorados: %d. Clases sin entidad: %d.",
            number_format($this->rows),
            count($loadedClasses),
            $this->unresolved,
            $this->skippedFields,
            $this->skippedClasses,
        ));

        return Command::SUCCESS;
    }

    private function renderFixture(string $name, string $path): string
    {
        ob_start();
        include $path;
        $content = (string) ob_get_clean();

        if (!mb_check_encoding($content, 'UTF-8')) {
            $content = mb_convert_encoding($content, 'UTF-8', 'ISO-8859-1');
        }

        return $content;
    }

    private function sanitizeYaml(string $content): string
    {
        $lines = preg_split("/\r\n|\n|\r/", $content) ?: [];
        $out = [];
        $seen = [];
        $prevIndent = -1;

        foreach ($lines as $line) {
            if (preg_match('/^(\s*)([\w-]+)\s*:(?:\s|$)/', $line, $m)) {
                $indent = strlen($m[1]);
                $key = $m[2];
                if ($indent < $prevIndent) {
                    foreach (array_keys($seen) as $level) {
                        if ($level >= $indent) unset($seen[$level]);
                    }
                } elseif ($indent === $prevIndent) {
                    foreach (array_keys($seen) as $level) {
                        if ($level > $indent) unset($seen[$level]);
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

            // Propel permite scalars que empiezan con @; Symfony/Yaml los reserva.
            $line = preg_replace('/^(\s*[\w-]+:\s*)(@[^\s]+)\s*$/', "$1'$2'", $line) ?? $line;
            $out[] = $line;
        }

        return implode("\n", $out);
    }

    private function entityClass(string $fixtureClass): ?string
    {
        $aliases = ['sfGuardUser' => 'SfGuardUser'];
        $name = $aliases[$fixtureClass] ?? $fixtureClass;
        $class = 'App\\Entity\\' . $name;

        return class_exists($class) ? $class : null;
    }

    private function shortName(string $class): string
    {
        $pos = strrpos($class, '\\');

        return $pos === false ? $class : substr($class, $pos + 1);
    }

    /** @param array<int, array{records:array}> $parsed */
    private function countRecords(array $parsed): int
    {
        return array_sum(array_map(fn ($b) => count($b['records']), $parsed));
    }

    /** @param array<string, bool> $classes */
    private function hasData(Connection $connection, array $classes): bool
    {
        foreach ($classes as $class) {
            $table = $this->em->getClassMetadata($class)->getTableName();
            if ((int) $connection->fetchOne("SELECT COUNT(*) FROM `$table`") > 0) {
                return true;
            }
        }

        return false;
    }

    /** @param array<string, bool> $classes */
    private function purge(Connection $connection, array $classes): void
    {
        $tables = [];
        foreach ($classes as $class) {
            $tables[] = $this->em->getClassMetadata($class)->getTableName();
        }
        $connection->executeStatement('SET FOREIGN_KEY_CHECKS = 0');
        foreach (array_reverse($tables) as $table) {
            $connection->executeStatement("TRUNCATE TABLE `$table`");
        }
        $connection->executeStatement('SET FOREIGN_KEY_CHECKS = 1');
    }
}
