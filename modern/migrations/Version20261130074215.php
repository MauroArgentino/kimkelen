<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261130074215 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE sf_guard_user ADD password VARCHAR(255) DEFAULT \'\' NOT NULL, ADD is_active TINYINT DEFAULT 1 NOT NULL, ADD is_super_admin TINYINT DEFAULT 0 NOT NULL, ADD must_change_password TINYINT DEFAULT 0 NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE sf_guard_user DROP password, DROP is_active, DROP is_super_admin, DROP must_change_password');
    }
}
