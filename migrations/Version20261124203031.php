<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Adds the UK GDPR consent record for new members (nullable: older accounts predate the terms).
 */
final class Version20261124203031 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Record of consent to the terms and privacy notice (terms_accepted_at, terms_version).';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE user ADD COLUMN terms_accepted_at DATETIME DEFAULT NULL');
        $this->addSql('ALTER TABLE user ADD COLUMN terms_version VARCHAR(20) DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TEMPORARY TABLE __temp__user AS SELECT id, email, display_name, roles, password, avatar_filename, bio, banned, created_at, updated_at FROM "user"');
        $this->addSql('DROP TABLE "user"');
        $this->addSql('CREATE TABLE "user" (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, email VARCHAR(180) NOT NULL, display_name VARCHAR(40) NOT NULL, roles CLOB NOT NULL, password VARCHAR(255) NOT NULL, avatar_filename VARCHAR(255) DEFAULT NULL, bio VARCHAR(500) DEFAULT NULL, banned BOOLEAN DEFAULT 0 NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME DEFAULT NULL)');
        $this->addSql('INSERT INTO "user" (id, email, display_name, roles, password, avatar_filename, bio, banned, created_at, updated_at) SELECT id, email, display_name, roles, password, avatar_filename, bio, banned, created_at, updated_at FROM __temp__user');
        $this->addSql('DROP TABLE __temp__user');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_IDENTIFIER_EMAIL ON "user" (email)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_USER_DISPLAY_NAME ON "user" (display_name)');
    }
}
