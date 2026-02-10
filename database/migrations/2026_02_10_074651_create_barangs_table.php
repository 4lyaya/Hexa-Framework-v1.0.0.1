<?php
use Hexa\Core\Database;
use Hexa\Core\Database\Blueprint;

return new class {
    public function up() {
        $table = new Blueprint();

        $table->id();
        $table->string('nama');
        $table->string('harga');
        $table->timestamps();

        $sql = "CREATE TABLE IF NOT EXISTS barangs (
            " . $table->build() . "
        ) ENGINE = INNODB;";

        Database::getInstance()->getConnection()->exec($sql);
    }

    public function down() {
        Database::getInstance()->getConnection()->exec("DROP TABLE IF EXISTS barangs;");
    }
};