<?php

declare(strict_types=1);

namespace AKAWAKA\SyliusCMSPlugin\Migrations;

use AKAWAKA\SyliusCMSPlugin\Doctrine\Migrations\GeneratedIdentifier;
use Doctrine\DBAL\Schema\Schema;
use Doctrine\DBAL\Types\Types;
use Doctrine\Migrations\AbstractMigration;

final class Version20261201100000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add the media library.';
    }

    public function up(Schema $schema): void
    {
        $media = $schema->createTable('akawaka_cms_media');
        GeneratedIdentifier::add($schema, $media, $this->platform);
        $media->addColumn('type', Types::STRING, ['length' => 255, 'notnull' => false]);
        $media->addColumn('path', Types::STRING, ['length' => 255]);
        $media->addColumn('name', Types::STRING, ['length' => 255]);
        $media->addColumn('alt', Types::STRING, ['length' => 255, 'notnull' => false]);
        $media->addColumn('mime_type', Types::STRING, ['length' => 100, 'notnull' => false]);
        $media->addColumn('size', Types::INTEGER, ['notnull' => false]);
        $media->addColumn('width', Types::INTEGER, ['notnull' => false]);
        $media->addColumn('height', Types::INTEGER, ['notnull' => false]);
        $media->addColumn('created_at', Types::DATETIME_MUTABLE);
        $media->addIndex(['path'], 'akawaka_cms_media_path_idx');
    }

    public function down(Schema $schema): void
    {
        GeneratedIdentifier::dropTable($schema, 'akawaka_cms_media', $this->platform);
    }
}
