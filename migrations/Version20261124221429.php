<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Watched films + public/private flag. Generated with doctrine:migrations:diff, then a backfill was added:
 * every existing review marks its film as watched (a review implies the film was watched).
 */
final class Version20261124221429 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Watched films (backfilled from existing reviews) and the watched_public profile flag.';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE watched_film (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, watched_at DATETIME NOT NULL, user_id INTEGER NOT NULL, movie_id INTEGER NOT NULL, CONSTRAINT FK_70B7D34BA76ED395 FOREIGN KEY (user_id) REFERENCES "user" (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_70B7D34B8F93B6FC FOREIGN KEY (movie_id) REFERENCES movie (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX idx_watched_at ON watched_film (watched_at)');
        $this->addSql('CREATE UNIQUE INDEX uniq_watched_user_movie ON watched_film (user_id, movie_id)');
        $this->addSql('CREATE INDEX IDX_70B7D34BA76ED395 ON watched_film (user_id)');
        $this->addSql('CREATE INDEX IDX_70B7D34B8F93B6FC ON watched_film (movie_id)');
        $this->addSql('ALTER TABLE user ADD COLUMN watched_public BOOLEAN DEFAULT 0 NOT NULL');
        $this->addSql('INSERT INTO watched_film (watched_at, user_id, movie_id) SELECT created_at, author_id, movie_id FROM review');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE watched_film');
        $this->addSql('CREATE TEMPORARY TABLE __temp__user AS SELECT id, email, display_name, roles, password, avatar_filename, bio, banned, terms_accepted_at, terms_version, created_at, updated_at FROM "user"');
        $this->addSql('DROP TABLE "user"');
        $this->addSql('CREATE TABLE "user" (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, email VARCHAR(180) NOT NULL, display_name VARCHAR(40) NOT NULL, roles CLOB NOT NULL, password VARCHAR(255) NOT NULL, avatar_filename VARCHAR(255) DEFAULT NULL, bio VARCHAR(500) DEFAULT NULL, banned BOOLEAN DEFAULT 0 NOT NULL, terms_accepted_at DATETIME DEFAULT NULL, terms_version VARCHAR(20) DEFAULT NULL, created_at DATETIME NOT NULL, updated_at DATETIME DEFAULT NULL)');
        $this->addSql('INSERT INTO "user" (id, email, display_name, roles, password, avatar_filename, bio, banned, terms_accepted_at, terms_version, created_at, updated_at) SELECT id, email, display_name, roles, password, avatar_filename, bio, banned, terms_accepted_at, terms_version, created_at, updated_at FROM __temp__user');
        $this->addSql('DROP TABLE __temp__user');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_IDENTIFIER_EMAIL ON "user" (email)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_USER_DISPLAY_NAME ON "user" (display_name)');
    }
}
