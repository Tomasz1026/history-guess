<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261130182019 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE figure (id BINARY(16) NOT NULL, name VARCHAR(255) NOT NULL, image_path VARCHAR(255) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE game (id VARCHAR(255) NOT NULL, user_id BINARY(16) DEFAULT NULL, score SMALLINT NOT NULL, start_date_time DATETIME NOT NULL, end_date_time DATETIME DEFAULT NULL, game_status VARCHAR(255) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE game_round (id VARCHAR(255) NOT NULL, game_id BINARY(16) NOT NULL, figure_id BINARY(16) NOT NULL, round SMALLINT NOT NULL, round_status VARCHAR(255) NOT NULL, tries SMALLINT NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP TABLE figure');
        $this->addSql('DROP TABLE game');
        $this->addSql('DROP TABLE game_round');
    }
}
