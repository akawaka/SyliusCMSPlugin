<?php

declare(strict_types=1);

namespace AKAWAKA\SyliusCMSPlugin\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261201100000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add the media library.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE akawaka_cms_media (id INT AUTO_INCREMENT NOT NULL, type VARCHAR(255) DEFAULT NULL, path VARCHAR(255) NOT NULL, name VARCHAR(255) NOT NULL, alt VARCHAR(255) DEFAULT NULL, mime_type VARCHAR(100) DEFAULT NULL, size INT DEFAULT NULL, width INT DEFAULT NULL, height INT DEFAULT NULL, created_at DATETIME NOT NULL, INDEX akawaka_cms_media_path_idx (path), PRIMARY KEY (id)) DEFAULT CHARACTER SET UTF8');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE akawaka_cms_media');
    }
}
