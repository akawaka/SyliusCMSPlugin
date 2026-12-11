<?php

declare(strict_types=1);

namespace AKAWAKA\SyliusCMSPlugin\Doctrine\Migrations;

use Doctrine\DBAL\Platforms\AbstractPlatform;
use Doctrine\DBAL\Platforms\PostgreSQLPlatform;
use Doctrine\DBAL\Schema\Schema;
use Doctrine\DBAL\Schema\Table;
use Doctrine\DBAL\Types\Types;

/**
 * Generated `id` primary key matching the ORM identity strategy configured by Sylius:
 * a dedicated `<table>_id_seq` sequence on PostgreSQL, an auto-increment column elsewhere.
 */
final class GeneratedIdentifier
{
    public static function add(Schema $schema, Table $table, AbstractPlatform $platform): void
    {
        $usesSequence = self::usesSequence($platform);

        $table->addColumn('id', Types::INTEGER, ['autoincrement' => !$usesSequence]);
        $table->setPrimaryKey(['id']);

        if ($usesSequence) {
            $schema->createSequence(self::sequenceName($table->getName()));
        }
    }

    public static function dropTable(Schema $schema, string $tableName, AbstractPlatform $platform): void
    {
        $schema->dropTable($tableName);

        $sequenceName = self::sequenceName($tableName);
        if (self::usesSequence($platform) && $schema->hasSequence($sequenceName)) {
            $schema->dropSequence($sequenceName);
        }
    }

    private static function usesSequence(AbstractPlatform $platform): bool
    {
        return $platform instanceof PostgreSQLPlatform;
    }

    private static function sequenceName(string $tableName): string
    {
        return $tableName . '_id_seq';
    }
}
