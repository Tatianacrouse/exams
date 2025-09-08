<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20240908000000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Create intervention table';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE intervention (
            id INT AUTO_INCREMENT NOT NULL, 
            reference VARCHAR(50) NOT NULL, 
            client_first_name VARCHAR(100) NOT NULL, 
            client_last_name VARCHAR(100) NOT NULL, 
            client_address LONGTEXT NOT NULL, 
            client_phone VARCHAR(20) NOT NULL, 
            client_email VARCHAR(180) DEFAULT NULL, 
            description LONGTEXT NOT NULL, 
            intervention_date DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', 
            status VARCHAR(50) NOT NULL, 
            technician VARCHAR(100) NOT NULL, 
            created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', 
            PRIMARY KEY(id)
        ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_D11814ABAEA34913 ON intervention (reference)');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE intervention');
    }
}
