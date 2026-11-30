<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261130214911 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE game CHANGE id id BINARY(16) NOT NULL');
        $this->addSql('ALTER TABLE game_round CHANGE id id BINARY(16) NOT NULL, CHANGE game_id game_id BINARY(16) DEFAULT NULL, CHANGE figure_id figure_id BINARY(16) DEFAULT NULL, CHANGE tries attempts SMALLINT NOT NULL');
        $this->addSql('ALTER TABLE game_round ADD CONSTRAINT FK_F7DD93BBE48FD905 FOREIGN KEY (game_id) REFERENCES game (id)');
        $this->addSql('ALTER TABLE game_round ADD CONSTRAINT FK_F7DD93BB5C011B5 FOREIGN KEY (figure_id) REFERENCES figure (id)');
        $this->addSql('CREATE INDEX IDX_F7DD93BBE48FD905 ON game_round (game_id)');
        $this->addSql('CREATE INDEX IDX_F7DD93BB5C011B5 ON game_round (figure_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE game CHANGE id id VARCHAR(255) NOT NULL');
        $this->addSql('ALTER TABLE game_round DROP FOREIGN KEY FK_F7DD93BBE48FD905');
        $this->addSql('ALTER TABLE game_round DROP FOREIGN KEY FK_F7DD93BB5C011B5');
        $this->addSql('DROP INDEX IDX_F7DD93BBE48FD905 ON game_round');
        $this->addSql('DROP INDEX IDX_F7DD93BB5C011B5 ON game_round');
        $this->addSql('ALTER TABLE game_round CHANGE id id VARCHAR(255) NOT NULL, CHANGE game_id game_id BINARY(16) NOT NULL, CHANGE figure_id figure_id BINARY(16) NOT NULL, CHANGE attempts tries SMALLINT NOT NULL');
    }
}
