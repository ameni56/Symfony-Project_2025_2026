<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251015210315 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE categorie (id INT AUTO_INCREMENT NOT NULL, nom_categorie VARCHAR(255) NOT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE categorie_author (categorie_id INT NOT NULL, author_id INT NOT NULL, INDEX IDX_3B8972F1BCF5E72D (categorie_id), INDEX IDX_3B8972F1F675F31B (author_id), PRIMARY KEY(categorie_id, author_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE categorie_author ADD CONSTRAINT FK_3B8972F1BCF5E72D FOREIGN KEY (categorie_id) REFERENCES categorie (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE categorie_author ADD CONSTRAINT FK_3B8972F1F675F31B FOREIGN KEY (author_id) REFERENCES author (id) ON DELETE CASCADE');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE categorie_author DROP FOREIGN KEY FK_3B8972F1BCF5E72D');
        $this->addSql('ALTER TABLE categorie_author DROP FOREIGN KEY FK_3B8972F1F675F31B');
        $this->addSql('DROP TABLE categorie');
        $this->addSql('DROP TABLE categorie_author');
    }
}
