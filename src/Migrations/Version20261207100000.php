<?php

declare(strict_types=1);

namespace AKAWAKA\SyliusCMSPlugin\Migrations;

use AKAWAKA\SyliusCMSPlugin\Doctrine\Migrations\GeneratedIdentifier;
use Doctrine\DBAL\Schema\Schema;
use Doctrine\DBAL\Types\Types;
use Doctrine\Migrations\AbstractMigration;

final class Version20261207100000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Translate the alternative text of the medias.';
    }

    public function up(Schema $schema): void
    {
        $translation = $schema->createTable('akawaka_cms_media_translation');
        GeneratedIdentifier::add($schema, $translation, $this->platform);
        $translation->addColumn('alt', Types::STRING, ['length' => 255, 'notnull' => false]);
        $translation->addColumn('locale', Types::STRING, ['length' => 255]);
        $translation->addColumn('translatable_id', Types::INTEGER);
        $translation->addIndex(['translatable_id'], 'IDX_B8400BFF2C2AC5D3');
        $translation->addUniqueIndex(['translatable_id', 'locale'], 'akawaka_cms_media_translation_unique');
        $translation->addForeignKeyConstraint('akawaka_cms_media', ['translatable_id'], ['id'], ['onDelete' => 'CASCADE'], 'FK_B8400BFF2C2AC5D3');

        $schema->getTable('akawaka_cms_media')->dropColumn('alt');
    }

    public function down(Schema $schema): void
    {
        $schema->getTable('akawaka_cms_media')->addColumn('alt', Types::STRING, ['length' => 255, 'notnull' => false]);
        GeneratedIdentifier::dropTable($schema, 'akawaka_cms_media_translation', $this->platform);
    }
}
