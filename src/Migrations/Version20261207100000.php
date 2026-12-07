<?php

declare(strict_types=1);

namespace AKAWAKA\SyliusCMSPlugin\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

final class Version20261207100000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Translate the alternative text of the medias.';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('CREATE TABLE akawaka_cms_media_translation (id INT AUTO_INCREMENT NOT NULL, alt VARCHAR(255) DEFAULT NULL, locale VARCHAR(255) NOT NULL, translatable_id INT NOT NULL, INDEX IDX_B8400BFF2C2AC5D3 (translatable_id), UNIQUE INDEX akawaka_cms_media_translation_unique (translatable_id, locale), PRIMARY KEY (id)) DEFAULT CHARACTER SET UTF8');
        $this->addSql('ALTER TABLE akawaka_cms_media_translation ADD CONSTRAINT FK_B8400BFF2C2AC5D3 FOREIGN KEY (translatable_id) REFERENCES akawaka_cms_media (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE akawaka_cms_media DROP alt');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE akawaka_cms_media ADD alt VARCHAR(255) DEFAULT NULL');
        $this->addSql('DROP TABLE akawaka_cms_media_translation');
    }
}
