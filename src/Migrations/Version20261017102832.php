<?php

declare(strict_types=1);

namespace AKAWAKA\SyliusCMSPlugin\Migrations;

use AKAWAKA\SyliusCMSPlugin\Doctrine\Migrations\GeneratedIdentifier;
use Doctrine\DBAL\Schema\Schema;
use Doctrine\DBAL\Types\Types;
use Doctrine\Migrations\AbstractMigration;

final class Version20261017102832 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add the content blocks attached to twig hooks.';
    }

    public function up(Schema $schema): void
    {
        $block = $schema->createTable('akawaka_cms_content_block');
        GeneratedIdentifier::add($schema, $block, $this->platform);
        $block->addColumn('code', Types::STRING, ['length' => 255]);
        $block->addColumn('name', Types::STRING, ['length' => 255]);
        $block->addColumn('status', Types::STRING, ['length' => 16]);
        $block->addColumn('placements', Types::JSON);
        $block->addColumn('created_at', Types::DATETIME_MUTABLE);
        $block->addColumn('updated_at', Types::DATETIME_MUTABLE, ['notnull' => false]);
        $block->addUniqueIndex(['code'], 'UNIQ_29217BBA77153098');

        $channels = $schema->createTable('akawaka_cms_content_block_channels');
        $channels->addColumn('content_block_id', Types::INTEGER);
        $channels->addColumn('channel_id', Types::INTEGER);
        $channels->setPrimaryKey(['content_block_id', 'channel_id']);
        $channels->addIndex(['content_block_id'], 'IDX_B8CD06C5BB5A68E3');
        $channels->addIndex(['channel_id'], 'IDX_B8CD06C572F5A1AA');
        $channels->addForeignKeyConstraint('akawaka_cms_content_block', ['content_block_id'], ['id'], ['onDelete' => 'CASCADE'], 'FK_B8CD06C5BB5A68E3');
        $channels->addForeignKeyConstraint('sylius_channel', ['channel_id'], ['id'], ['onDelete' => 'CASCADE'], 'FK_B8CD06C572F5A1AA');

        $translation = $schema->createTable('akawaka_cms_content_block_translation');
        GeneratedIdentifier::add($schema, $translation, $this->platform);
        $translation->addColumn('blocks', Types::JSON);
        $translation->addColumn('locale', Types::STRING, ['length' => 255]);
        $translation->addColumn('translatable_id', Types::INTEGER);
        $translation->addIndex(['translatable_id'], 'IDX_27C3CFB52C2AC5D3');
        $translation->addUniqueIndex(['translatable_id', 'locale'], 'akawaka_cms_content_block_translation_unique');
        $translation->addForeignKeyConstraint('akawaka_cms_content_block', ['translatable_id'], ['id'], ['onDelete' => 'CASCADE'], 'FK_27C3CFB52C2AC5D3');
    }

    public function down(Schema $schema): void
    {
        GeneratedIdentifier::dropTable($schema, 'akawaka_cms_content_block_translation', $this->platform);
        $schema->dropTable('akawaka_cms_content_block_channels');
        GeneratedIdentifier::dropTable($schema, 'akawaka_cms_content_block', $this->platform);
    }
}
