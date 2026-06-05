<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260604134658 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE currencies ADD name VARCHAR(255) NOT NULL');
        $this->addSql('ALTER TABLE currencies ADD symbol VARCHAR(255) NOT NULL');
        $this->addSql('ALTER TABLE currencies ADD source VARCHAR(255) NOT NULL');
        $this->addSql('ALTER TABLE currencies ADD rate DOUBLE PRECISION NOT NULL');
        $this->addSql('ALTER TABLE currencies ADD created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL');
        $this->addSql('ALTER TABLE currencies ADD updated_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE currencies DROP name');
        $this->addSql('ALTER TABLE currencies DROP symbol');
        $this->addSql('ALTER TABLE currencies DROP source');
        $this->addSql('ALTER TABLE currencies DROP rate');
        $this->addSql('ALTER TABLE currencies DROP created_at');
        $this->addSql('ALTER TABLE currencies DROP updated_at');
    }
}
