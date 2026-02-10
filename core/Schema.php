<?php

namespace Hexa\Core;

use Hexa\Core\Database;
use Hexa\Core\Database\Blueprint;

class Schema
{
    public static function create($table, $callback)
    {
        $blueprint = new Blueprint();

        // Jalankan closure untuk mengisi blueprint
        $callback($blueprint);

        // Rakit SQL
        $sql = "CREATE TABLE IF NOT EXISTS `$table` (\n            " . $blueprint->build() . "\n        ) ENGINE = INNODB;";

        try {
            $db = Database::getInstance()->getConnection();
            $db->exec($sql);
            echo "Successfully created table: $table\n";
        } catch (\PDOException $e) {
            die("Migration Error on table [$table]: " . $e->getMessage());
        }
    }

    public static function dropIfExists($table)
    {
        $sql = "DROP TABLE IF EXISTS `$table`;";
        Database::getInstance()->getConnection()->exec($sql);
        echo "Successfully dropped table: $table\n";
    }
}