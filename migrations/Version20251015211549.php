<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251015211549 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE author_categorie (author_id INT NOT NULL, categorie_id INT NOT NULL, INDEX IDX_F299011DF675F31B (author_id), INDEX IDX_F299011DBCF5E72D (categorie_id), PRIMARY KEY(author_id, categorie_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE author_categorie ADD CONSTRAINT FK_F299011DF675F31B FOREIGN KEY (author_id) REFERENCES author (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE author_categorie ADD CONSTRAINT FK_F299011DBCF5E72D FOREIGN KEY (categorie_id) REFERENCES categorie (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE categorie_author DROP FOREIGN KEY FK_3B8972F1F675F31B');
        $this->addSql('ALTER TABLE categorie_author DROP FOREIGN KEY FK_3B8972F1BCF5E72D');
        $this->addSql('DROP TABLE categorie_author');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE categorie_author (categorie_id INT NOT NULL, author_id INT NOT NULL, INDEX IDX_3B8972F1BCF5E72D (categorie_id), INDEX IDX_3B8972F1F675F31B (author_id), PRIMARY KEY(categorie_id, author_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB COMMENT = \'\' ');
        $this->addSql('ALTER TABLE categorie_author ADD CONSTRAINT FK_3B8972F1F675F31B FOREIGN KEY (author_id) REFERENCES author (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE categorie_author ADD CONSTRAINT FK_3B8972F1BCF5E72D FOREIGN KEY (categorie_id) REFERENCES categorie (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE author_categorie DROP FOREIGN KEY FK_F299011DF675F31B');
        $this->addSql('ALTER TABLE author_categorie DROP FOREIGN KEY FK_F299011DBCF5E72D');
        $this->addSql('DROP TABLE author_categorie');
    }
}
