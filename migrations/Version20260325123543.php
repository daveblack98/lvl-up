<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260325123543 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TEMPORARY TABLE __temp__skill AS SELECT id, skill, description, goal_hours, is_active, user_id, created_at, progress FROM skill');
        $this->addSql('DROP TABLE skill');
        $this->addSql('CREATE TABLE skill (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, skill VARCHAR(255) NOT NULL, description VARCHAR(255) DEFAULT NULL, goal_hours INTEGER NOT NULL, is_active BOOLEAN NOT NULL, user_id INTEGER DEFAULT NULL, created_at DATETIME NOT NULL, progress INTEGER DEFAULT 0 NOT NULL, CONSTRAINT FK_5E3DE477A76ED395 FOREIGN KEY (user_id) REFERENCES user (id) ON UPDATE NO ACTION ON DELETE NO ACTION NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO skill (id, skill, description, goal_hours, is_active, user_id, created_at, progress) SELECT id, skill, description, goal_hours, is_active, user_id, created_at, progress FROM __temp__skill');
        $this->addSql('DROP TABLE __temp__skill');
        $this->addSql('CREATE INDEX IDX_5E3DE477A76ED395 ON skill (user_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TEMPORARY TABLE __temp__skill AS SELECT id, skill, description, goal_hours, is_active, created_at, progress, user_id FROM skill');
        $this->addSql('DROP TABLE skill');
        $this->addSql('CREATE TABLE skill (id INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, skill VARCHAR(255) NOT NULL, description VARCHAR(255) DEFAULT NULL, goal_hours INTEGER NOT NULL, is_active BOOLEAN NOT NULL, created_at DATETIME NOT NULL, progress INTEGER NOT NULL, user_id INTEGER DEFAULT NULL, CONSTRAINT FK_5E3DE477A76ED395 FOREIGN KEY (user_id) REFERENCES "user" (id) NOT DEFERRABLE INITIALLY IMMEDIATE)');
        $this->addSql('INSERT INTO skill (id, skill, description, goal_hours, is_active, created_at, progress, user_id) SELECT id, skill, description, goal_hours, is_active, created_at, progress, user_id FROM __temp__skill');
        $this->addSql('DROP TABLE __temp__skill');
        $this->addSql('CREATE INDEX IDX_5E3DE477A76ED395 ON skill (user_id)');
    }
}
