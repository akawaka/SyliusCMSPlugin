<?php

declare(strict_types=1);

namespace AKAWAKA\SyliusCMSPlugin\Migrations;

use AKAWAKA\SyliusCMSPlugin\Doctrine\Migrations\GeneratedIdentifier;
use Doctrine\DBAL\Schema\Schema;
use Doctrine\DBAL\Types\Types;
use Doctrine\Migrations\AbstractMigration;

final class Version20261017100034 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add the CMS homepage (one per channel).';
    }

    public function up(Schema $schema): void
    {
        $homepage = $schema->createTable('akawaka_cms_homepage');
        GeneratedIdentifier::add($schema, $homepage, $this->platform);
        $homepage->addColumn('status', Types::STRING, ['length' => 16]);
        $homepage->addColumn('created_at', Types::DATETIME_MUTABLE);
        $homepage->addColumn('updated_at', Types::DATETIME_MUTABLE, ['notnull' => false]);
        $homepage->addColumn('channel_id', Types::INTEGER);
        $homepage->addUniqueIndex(['channel_id'], 'UNIQ_26A6312372F5A1AA');
        $homepage->addForeignKeyConstraint('sylius_channel', ['channel_id'], ['id'], ['onDelete' => 'CASCADE'], 'FK_26A6312372F5A1AA');

        $translation = $schema->createTable('akawaka_cms_homepage_translation');
        GeneratedIdentifier::add($schema, $translation, $this->platform);
        $translation->addColumn('blocks', Types::JSON);
        $translation->addColumn('metaTitle', Types::STRING, ['length' => 255, 'notnull' => false]);
        $translation->addColumn('metaDescription', Types::TEXT, ['notnull' => false]);
        $translation->addColumn('ogImage', Types::STRING, ['length' => 255, 'notnull' => false]);
        $translation->addColumn('locale', Types::STRING, ['length' => 255]);
        $translation->addColumn('translatable_id', Types::INTEGER);
        $translation->addIndex(['translatable_id'], 'IDX_3932EBFA2C2AC5D3');
        $translation->addUniqueIndex(['translatable_id', 'locale'], 'akawaka_cms_homepage_translation_unique');
        $translation->addForeignKeyConstraint('akawaka_cms_homepage', ['translatable_id'], ['id'], ['onDelete' => 'CASCADE'], 'FK_3932EBFA2C2AC5D3');
    }

    public function down(Schema $schema): void
    {
        GeneratedIdentifier::dropTable($schema, 'akawaka_cms_homepage_translation', $this->platform);
        GeneratedIdentifier::dropTable($schema, 'akawaka_cms_homepage', $this->platform);
    }
}
