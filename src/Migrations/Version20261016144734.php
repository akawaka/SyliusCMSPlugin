<?php

declare(strict_types=1);

namespace AKAWAKA\SyliusCMSPlugin\Migrations;

use AKAWAKA\SyliusCMSPlugin\Doctrine\Migrations\GeneratedIdentifier;
use Doctrine\DBAL\Schema\Schema;
use Doctrine\DBAL\Types\Types;
use Doctrine\Migrations\AbstractMigration;

final class Version20261016144734 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add the CMS pages.';
    }

    public function up(Schema $schema): void
    {
        $page = $schema->createTable('akawaka_cms_page');
        GeneratedIdentifier::add($schema, $page, $this->platform);
        $page->addColumn('code', Types::STRING, ['length' => 255]);
        $page->addColumn('status', Types::STRING, ['length' => 16]);
        $page->addColumn('created_at', Types::DATETIME_MUTABLE);
        $page->addColumn('updated_at', Types::DATETIME_MUTABLE, ['notnull' => false]);
        $page->addUniqueIndex(['code'], 'UNIQ_D47FB41B77153098');

        $channels = $schema->createTable('akawaka_cms_page_channels');
        $channels->addColumn('page_id', Types::INTEGER);
        $channels->addColumn('channel_id', Types::INTEGER);
        $channels->setPrimaryKey(['page_id', 'channel_id']);
        $channels->addIndex(['page_id'], 'IDX_32725DDCC4663E4');
        $channels->addIndex(['channel_id'], 'IDX_32725DDC72F5A1AA');
        $channels->addForeignKeyConstraint('akawaka_cms_page', ['page_id'], ['id'], ['onDelete' => 'CASCADE'], 'FK_32725DDCC4663E4');
        $channels->addForeignKeyConstraint('sylius_channel', ['channel_id'], ['id'], ['onDelete' => 'CASCADE'], 'FK_32725DDC72F5A1AA');

        $translation = $schema->createTable('akawaka_cms_page_translation');
        GeneratedIdentifier::add($schema, $translation, $this->platform);
        $translation->addColumn('title', Types::STRING, ['length' => 255, 'notnull' => false]);
        $translation->addColumn('slug', Types::STRING, ['length' => 255, 'notnull' => false]);
        $translation->addColumn('blocks', Types::JSON);
        $translation->addColumn('metaTitle', Types::STRING, ['length' => 255, 'notnull' => false]);
        $translation->addColumn('metaDescription', Types::TEXT, ['notnull' => false]);
        $translation->addColumn('ogImage', Types::STRING, ['length' => 255, 'notnull' => false]);
        $translation->addColumn('locale', Types::STRING, ['length' => 255]);
        $translation->addColumn('translatable_id', Types::INTEGER);
        $translation->addIndex(['translatable_id'], 'IDX_36A57D422C2AC5D3');
        $translation->addUniqueIndex(['locale', 'slug'], 'akawaka_cms_page_slug_locale');
        $translation->addUniqueIndex(['translatable_id', 'locale'], 'akawaka_cms_page_translation_unique');
        $translation->addForeignKeyConstraint('akawaka_cms_page', ['translatable_id'], ['id'], ['onDelete' => 'CASCADE'], 'FK_36A57D422C2AC5D3');
    }

    public function down(Schema $schema): void
    {
        GeneratedIdentifier::dropTable($schema, 'akawaka_cms_page_translation', $this->platform);
        $schema->dropTable('akawaka_cms_page_channels');
        GeneratedIdentifier::dropTable($schema, 'akawaka_cms_page', $this->platform);
    }
}
