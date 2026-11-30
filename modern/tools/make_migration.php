<?php

$migrationDir = dirname(__DIR__) . '/migrations';
$sql = file_get_contents($migrationDir . '/baseline.sql');
$lines = array_values(array_filter(array_map('trim', preg_split("/\r\n|\n|\r/", $sql)), fn ($l) => $l !== ''));

$up = '';
foreach ($lines as $line) {
    $up .= '        $this->addSql(' . var_export($line, true) . ");\n";
}

$down = "        \$this->addSql('SET FOREIGN_KEY_CHECKS = 0');\n";
foreach (array_reverse($lines) as $line) {
    if (preg_match('/^CREATE TABLE\s+`?([^\s(`]+)`?/i', $line, $m)) {
        $down .= '        $this->addSql(' . var_export('DROP TABLE IF EXISTS `' . $m[1] . '`', true) . ");\n";
    }
}
$down .= "        \$this->addSql('SET FOREIGN_KEY_CHECKS = 1');\n";

$class = <<<'PHP'
<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Esquema inicial derivado de los 7 archivos config/*-schema.yml de Kimkëlen 3.10.7.
 * 103 tablas, 154 claves foráneas. No incluye datos.
 */
final class Version20261130000000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Esquema inicial de Kimkëlen (Propel -> Doctrine ORM)';
    }

    public function up(Schema $schema): void
    {
PHP;
$class .= $up;
$class .= <<<'PHP'
    }

    public function down(Schema $schema): void
    {
PHP;
$class .= $down;
$class .= "    }\n}\n";

file_put_contents($migrationDir . '/Version20261130000000.php', $class);
echo 'sentencias=' . count($lines) . "\n";
