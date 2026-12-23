<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Generated with doctrine:migrations:diff, then edited by hand so existing data survives:
 * every "helpful" vote becomes a "like" reaction, and helpful_count is carried into reaction_count.
 */
final class Version20261124191406 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Reactions (5 types) replace helpful votes; director reviews.';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE director_review (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, rating SMALLINT NOT NULL, headline VARCHAR(120) NOT NULL, body CLOB NOT NULL, hidden BOOLEAN DEFAULT 0 NOT NULL, moderation_note VARCHAR(255) DEFAULT NULL, created_at DATETIME NOT NULL, updated_at DATETIME DEFAULT NULL, director_id INTEGER NOT NULL, author_id INTEGER NOT NULL, standout_film_id INTEGER DEFAULT NULL, CONSTRAINT FK_116435A1899FB366 FOREIGN KEY (director_id) REFERENCES person (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_116435A1F675F31B FOREIGN KEY (author_id) REFERENCES "user" (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_116435A161B0CDDB FOREIGN KEY (standout_film_id) REFERENCES movie (id) ON DELETE SET NULL NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX idx_director_review_created ON director_review (created_at)');
        $this->addSql('CREATE UNIQUE INDEX uniq_director_review_author ON director_review (director_id, author_id)');
        $this->addSql('CREATE INDEX IDX_116435A1899FB366 ON director_review (director_id)');
        $this->addSql('CREATE INDEX IDX_116435A1F675F31B ON director_review (author_id)');
        $this->addSql('CREATE INDEX IDX_116435A161B0CDDB ON director_review (standout_film_id)');
        $this->addSql('CREATE TABLE review_reaction (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, created_at DATETIME NOT NULL, type VARCHAR(16) NOT NULL, review_id INTEGER NOT NULL, user_id INTEGER NOT NULL, CONSTRAINT FK_87958EFC3E2E969B FOREIGN KEY (review_id) REFERENCES review (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_87958EFCA76ED395 FOREIGN KEY (user_id) REFERENCES "user" (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE UNIQUE INDEX uniq_reaction_review_user ON review_reaction (review_id, user_id)');
        $this->addSql('CREATE INDEX IDX_87958EFC3E2E969B ON review_reaction (review_id)');
        $this->addSql('CREATE INDEX IDX_87958EFCA76ED395 ON review_reaction (user_id)');
        // Keep existing votes: a "helpful" vote is carried over as a "like" reaction.
        $this->addSql("INSERT INTO review_reaction (created_at, type, review_id, user_id) SELECT created_at, 'like', review_id, voter_id FROM review_vote");
        $this->addSql('DROP TABLE review_vote');
        $this->addSql('CREATE TEMPORARY TABLE __temp__review AS SELECT id, rating, headline, body, contains_spoilers, hidden, moderation_note, helpful_count, created_at, updated_at, movie_id, author_id FROM review');
        $this->addSql('DROP TABLE review');
        $this->addSql('CREATE TABLE review (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, rating SMALLINT NOT NULL, headline VARCHAR(120) NOT NULL, body CLOB NOT NULL, contains_spoilers BOOLEAN DEFAULT 0 NOT NULL, hidden BOOLEAN DEFAULT 0 NOT NULL, moderation_note VARCHAR(255) DEFAULT NULL, reaction_count INTEGER DEFAULT 0 NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME DEFAULT NULL, movie_id INTEGER NOT NULL, author_id INTEGER NOT NULL, CONSTRAINT FK_794381C68F93B6FC FOREIGN KEY (movie_id) REFERENCES movie (id) ON UPDATE NO ACTION ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_794381C6F675F31B FOREIGN KEY (author_id) REFERENCES user (id) ON UPDATE NO ACTION ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO review (id, rating, headline, body, contains_spoilers, hidden, moderation_note, reaction_count, created_at, updated_at, movie_id, author_id) SELECT id, rating, headline, body, contains_spoilers, hidden, moderation_note, helpful_count, created_at, updated_at, movie_id, author_id FROM __temp__review');
        $this->addSql('DROP TABLE __temp__review');
        $this->addSql('CREATE INDEX IDX_794381C6F675F31B ON review (author_id)');
        $this->addSql('CREATE INDEX IDX_794381C68F93B6FC ON review (movie_id)');
        $this->addSql('CREATE UNIQUE INDEX uniq_review_movie_author ON review (movie_id, author_id)');
        $this->addSql('CREATE INDEX idx_review_created ON review (created_at)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE review_vote (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, created_at DATETIME NOT NULL, review_id INTEGER NOT NULL, voter_id INTEGER NOT NULL, CONSTRAINT FK_B8A4C87C3E2E969B FOREIGN KEY (review_id) REFERENCES review (id) ON UPDATE NO ACTION ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_B8A4C87CEBB4B8AD FOREIGN KEY (voter_id) REFERENCES user (id) ON UPDATE NO ACTION ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('CREATE INDEX IDX_B8A4C87CEBB4B8AD ON review_vote (voter_id)');
        $this->addSql('CREATE INDEX IDX_B8A4C87C3E2E969B ON review_vote (review_id)');
        $this->addSql('CREATE UNIQUE INDEX uniq_vote_review_voter ON review_vote (review_id, voter_id)');
        $this->addSql('DROP TABLE director_review');
        // Any reaction becomes a helpful vote again (the reaction type cannot be represented).
        $this->addSql('INSERT INTO review_vote (created_at, review_id, voter_id) SELECT created_at, review_id, user_id FROM review_reaction');
        $this->addSql('DROP TABLE review_reaction');
        $this->addSql('CREATE TEMPORARY TABLE __temp__review AS SELECT id, rating, contains_spoilers, reaction_count, headline, body, hidden, moderation_note, created_at, updated_at, movie_id, author_id FROM review');
        $this->addSql('DROP TABLE review');
        $this->addSql('CREATE TABLE review (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, rating SMALLINT NOT NULL, contains_spoilers BOOLEAN DEFAULT 0 NOT NULL, helpful_count INTEGER DEFAULT 0 NOT NULL, headline VARCHAR(120) NOT NULL, body CLOB NOT NULL, hidden BOOLEAN DEFAULT 0 NOT NULL, moderation_note VARCHAR(255) DEFAULT NULL, created_at DATETIME NOT NULL, updated_at DATETIME DEFAULT NULL, movie_id INTEGER NOT NULL, author_id INTEGER NOT NULL, CONSTRAINT FK_794381C68F93B6FC FOREIGN KEY (movie_id) REFERENCES movie (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE, CONSTRAINT FK_794381C6F675F31B FOREIGN KEY (author_id) REFERENCES "user" (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO review (id, rating, contains_spoilers, helpful_count, headline, body, hidden, moderation_note, created_at, updated_at, movie_id, author_id) SELECT id, rating, contains_spoilers, reaction_count, headline, body, hidden, moderation_note, created_at, updated_at, movie_id, author_id FROM __temp__review');
        $this->addSql('DROP TABLE __temp__review');
        $this->addSql('CREATE INDEX idx_review_created ON review (created_at)');
        $this->addSql('CREATE UNIQUE INDEX uniq_review_movie_author ON review (movie_id, author_id)');
        $this->addSql('CREATE INDEX IDX_794381C68F93B6FC ON review (movie_id)');
        $this->addSql('CREATE INDEX IDX_794381C6F675F31B ON review (author_id)');
    }
}
