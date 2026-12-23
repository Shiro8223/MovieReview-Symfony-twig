<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261124232219 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Moderation queue (approved_at, report counters) and member reports; existing visible reviews count as already approved.';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE review_report (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, created_at DATETIME NOT NULL, reason VARCHAR(20) NOT NULL, review_id INTEGER DEFAULT NULL, director_review_id INTEGER DEFAULT NULL, reporter_id INTEGER NOT NULL, CONSTRAINT FK_4E5930443E2E969B FOREIGN KEY (review_id) REFERENCES review (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_4E59304456159581 FOREIGN KEY (director_review_id) REFERENCES director_review (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_4E593044E1CFE6F5 FOREIGN KEY (reporter_id) REFERENCES "user" (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE UNIQUE INDEX uniq_report_review_reporter ON review_report (review_id, reporter_id)');
        $this->addSql('CREATE UNIQUE INDEX uniq_report_director_review_reporter ON review_report (director_review_id, reporter_id)');
        $this->addSql('CREATE INDEX IDX_4E5930443E2E969B ON review_report (review_id)');
        $this->addSql('CREATE INDEX IDX_4E59304456159581 ON review_report (director_review_id)');
        $this->addSql('CREATE INDEX IDX_4E593044E1CFE6F5 ON review_report (reporter_id)');
        $this->addSql('ALTER TABLE director_review ADD COLUMN approved_at DATETIME DEFAULT NULL');
        $this->addSql('ALTER TABLE director_review ADD COLUMN report_count INTEGER DEFAULT 0 NOT NULL');
        $this->addSql('ALTER TABLE director_review ADD COLUMN last_reported_at DATETIME DEFAULT NULL');
        $this->addSql('ALTER TABLE review ADD COLUMN approved_at DATETIME DEFAULT NULL');
        $this->addSql('ALTER TABLE review ADD COLUMN report_count INTEGER DEFAULT 0 NOT NULL');
        $this->addSql('ALTER TABLE review ADD COLUMN last_reported_at DATETIME DEFAULT NULL');
        // Content that was live before the queue existed is treated as already checked.
        $this->addSql('UPDATE review SET approved_at = created_at WHERE hidden = 0');
        $this->addSql('UPDATE director_review SET approved_at = created_at WHERE hidden = 0');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE review_report');
        $this->addSql('CREATE TEMPORARY TABLE __temp__director_review AS SELECT id, rating, headline, body, hidden, moderation_note, created_at, updated_at, director_id, author_id, standout_film_id FROM director_review');
        $this->addSql('DROP TABLE director_review');
        $this->addSql('CREATE TABLE director_review (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, rating SMALLINT NOT NULL, headline VARCHAR(120) NOT NULL, body CLOB NOT NULL, hidden BOOLEAN DEFAULT 0 NOT NULL, moderation_note VARCHAR(255) DEFAULT NULL, created_at DATETIME NOT NULL, updated_at DATETIME DEFAULT NULL, director_id INTEGER NOT NULL, author_id INTEGER NOT NULL, standout_film_id INTEGER DEFAULT NULL, CONSTRAINT FK_116435A1899FB366 FOREIGN KEY (director_id) REFERENCES person (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_116435A1F675F31B FOREIGN KEY (author_id) REFERENCES "user" (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_116435A161B0CDDB FOREIGN KEY (standout_film_id) REFERENCES movie (id) ON DELETE SET NULL NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO director_review (id, rating, headline, body, hidden, moderation_note, created_at, updated_at, director_id, author_id, standout_film_id) SELECT id, rating, headline, body, hidden, moderation_note, created_at, updated_at, director_id, author_id, standout_film_id FROM __temp__director_review');
        $this->addSql('DROP TABLE __temp__director_review');
        $this->addSql('CREATE INDEX idx_director_review_created ON director_review (created_at)');
        $this->addSql('CREATE UNIQUE INDEX uniq_director_review_author ON director_review (director_id, author_id)');
        $this->addSql('CREATE INDEX IDX_116435A1899FB366 ON director_review (director_id)');
        $this->addSql('CREATE INDEX IDX_116435A1F675F31B ON director_review (author_id)');
        $this->addSql('CREATE INDEX IDX_116435A161B0CDDB ON director_review (standout_film_id)');
        $this->addSql('CREATE TEMPORARY TABLE __temp__review AS SELECT id, rating, contains_spoilers, reaction_count, headline, body, hidden, moderation_note, created_at, updated_at, movie_id, author_id FROM review');
        $this->addSql('DROP TABLE review');
        $this->addSql('CREATE TABLE review (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, rating SMALLINT NOT NULL, contains_spoilers BOOLEAN DEFAULT 0 NOT NULL, reaction_count INTEGER DEFAULT 0 NOT NULL, headline VARCHAR(120) NOT NULL, body CLOB NOT NULL, hidden BOOLEAN DEFAULT 0 NOT NULL, moderation_note VARCHAR(255) DEFAULT NULL, created_at DATETIME NOT NULL, updated_at DATETIME DEFAULT NULL, movie_id INTEGER NOT NULL, author_id INTEGER NOT NULL, CONSTRAINT FK_794381C68F93B6FC FOREIGN KEY (movie_id) REFERENCES movie (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_794381C6F675F31B FOREIGN KEY (author_id) REFERENCES "user" (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO review (id, rating, contains_spoilers, reaction_count, headline, body, hidden, moderation_note, created_at, updated_at, movie_id, author_id) SELECT id, rating, contains_spoilers, reaction_count, headline, body, hidden, moderation_note, created_at, updated_at, movie_id, author_id FROM __temp__review');
        $this->addSql('DROP TABLE __temp__review');
        $this->addSql('CREATE INDEX idx_review_created ON review (created_at)');
        $this->addSql('CREATE UNIQUE INDEX uniq_review_movie_author ON review (movie_id, author_id)');
        $this->addSql('CREATE INDEX IDX_794381C68F93B6FC ON review (movie_id)');
        $this->addSql('CREATE INDEX IDX_794381C6F675F31B ON review (author_id)');
    }
}
