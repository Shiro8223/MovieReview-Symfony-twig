<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261122093658 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Initial CineCritique schema: users, movies, people (directors/cast), genres, reviews and helpful-votes.';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE genre (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, name VARCHAR(60) NOT NULL, slug VARCHAR(80) NOT NULL)');
        $this->addSql('CREATE UNIQUE INDEX uniq_genre_name ON genre (name)');
        $this->addSql('CREATE UNIQUE INDEX uniq_genre_slug ON genre (slug)');
        $this->addSql('CREATE TABLE movie (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, title VARCHAR(160) NOT NULL, slug VARCHAR(190) NOT NULL, release_year SMALLINT NOT NULL, running_time SMALLINT NOT NULL, synopsis CLOB DEFAULT NULL, poster_filename VARCHAR(255) DEFAULT NULL, review_count INTEGER DEFAULT 0 NOT NULL, average_rating DOUBLE PRECISION DEFAULT NULL, created_at DATETIME NOT NULL, updated_at DATETIME DEFAULT NULL, director_id INTEGER NOT NULL, added_by_id INTEGER DEFAULT NULL, CONSTRAINT FK_1D5EF26F899FB366 FOREIGN KEY (director_id) REFERENCES person (id) NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_1D5EF26F55B127A4 FOREIGN KEY (added_by_id) REFERENCES "user" (id) ON DELETE SET NULL NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX idx_movie_year ON movie (release_year)');
        $this->addSql('CREATE INDEX idx_movie_rating ON movie (average_rating)');
        $this->addSql('CREATE UNIQUE INDEX uniq_movie_slug ON movie (slug)');
        $this->addSql('CREATE UNIQUE INDEX uniq_movie_title_year ON movie (title, release_year)');
        $this->addSql('CREATE INDEX IDX_1D5EF26F899FB366 ON movie (director_id)');
        $this->addSql('CREATE INDEX IDX_1D5EF26F55B127A4 ON movie (added_by_id)');
        $this->addSql('CREATE TABLE movie_cast (movie_id INTEGER NOT NULL, person_id INTEGER NOT NULL, PRIMARY KEY (movie_id, person_id), CONSTRAINT FK_E1DE98FB8F93B6FC FOREIGN KEY (movie_id) REFERENCES movie (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_E1DE98FB217BBB47 FOREIGN KEY (person_id) REFERENCES person (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_E1DE98FB8F93B6FC ON movie_cast (movie_id)');
        $this->addSql('CREATE INDEX IDX_E1DE98FB217BBB47 ON movie_cast (person_id)');
        $this->addSql('CREATE TABLE movie_genre (movie_id INTEGER NOT NULL, genre_id INTEGER NOT NULL, PRIMARY KEY (movie_id, genre_id), CONSTRAINT FK_FD1229648F93B6FC FOREIGN KEY (movie_id) REFERENCES movie (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_FD1229644296D31F FOREIGN KEY (genre_id) REFERENCES genre (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_FD1229648F93B6FC ON movie_genre (movie_id)');
        $this->addSql('CREATE INDEX IDX_FD1229644296D31F ON movie_genre (genre_id)');
        $this->addSql('CREATE TABLE person (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, name VARCHAR(120) NOT NULL, slug VARCHAR(140) NOT NULL)');
        $this->addSql('CREATE UNIQUE INDEX uniq_person_name ON person (name)');
        $this->addSql('CREATE UNIQUE INDEX uniq_person_slug ON person (slug)');
        $this->addSql('CREATE TABLE review (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, rating SMALLINT NOT NULL, headline VARCHAR(120) NOT NULL, body CLOB NOT NULL, contains_spoilers BOOLEAN DEFAULT 0 NOT NULL, hidden BOOLEAN DEFAULT 0 NOT NULL, moderation_note VARCHAR(255) DEFAULT NULL, helpful_count INTEGER DEFAULT 0 NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME DEFAULT NULL, movie_id INTEGER NOT NULL, author_id INTEGER NOT NULL, CONSTRAINT FK_794381C68F93B6FC FOREIGN KEY (movie_id) REFERENCES movie (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_794381C6F675F31B FOREIGN KEY (author_id) REFERENCES "user" (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX idx_review_created ON review (created_at)');
        $this->addSql('CREATE UNIQUE INDEX uniq_review_movie_author ON review (movie_id, author_id)');
        $this->addSql('CREATE INDEX IDX_794381C68F93B6FC ON review (movie_id)');
        $this->addSql('CREATE INDEX IDX_794381C6F675F31B ON review (author_id)');
        $this->addSql('CREATE TABLE review_vote (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, created_at DATETIME NOT NULL, review_id INTEGER NOT NULL, voter_id INTEGER NOT NULL, CONSTRAINT FK_B8A4C87C3E2E969B FOREIGN KEY (review_id) REFERENCES review (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_B8A4C87CEBB4B8AD FOREIGN KEY (voter_id) REFERENCES "user" (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE UNIQUE INDEX uniq_vote_review_voter ON review_vote (review_id, voter_id)');
        $this->addSql('CREATE INDEX IDX_B8A4C87C3E2E969B ON review_vote (review_id)');
        $this->addSql('CREATE INDEX IDX_B8A4C87CEBB4B8AD ON review_vote (voter_id)');
        $this->addSql('CREATE TABLE "user" (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, email VARCHAR(180) NOT NULL, display_name VARCHAR(40) NOT NULL, roles CLOB NOT NULL, password VARCHAR(255) NOT NULL, avatar_filename VARCHAR(255) DEFAULT NULL, bio VARCHAR(500) DEFAULT NULL, banned BOOLEAN DEFAULT 0 NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME DEFAULT NULL)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_IDENTIFIER_EMAIL ON "user" (email)');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_USER_DISPLAY_NAME ON "user" (display_name)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE genre');
        $this->addSql('DROP TABLE movie');
        $this->addSql('DROP TABLE movie_cast');
        $this->addSql('DROP TABLE movie_genre');
        $this->addSql('DROP TABLE person');
        $this->addSql('DROP TABLE review');
        $this->addSql('DROP TABLE review_vote');
        $this->addSql('DROP TABLE "user"');
    }
}
