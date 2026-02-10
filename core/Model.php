<?php

namespace Hexa\Core;

use PDO;

abstract class Model
{
    protected static $pdo;
    protected $table;

    public function __construct()
    {
        if (!self::$pdo) {
            // Langsung konek ke DB (minimalis: konfigurasi bisa dipindah ke .env nanti)
            self::$pdo = new PDO("mysql:host=localhost;dbname=hexa_db", "root", "");
        }

        // Otomatis tentukan nama table dari nama Class (Task -> tasks)
        if (!$this->table) {
            $this->table = strtolower((new \ReflectionClass($this))->getShortName()) . 's';
        }
    }

    // Ambil Semua
    public function all()
    {
        return self::$pdo->query("SELECT * FROM {$this->table}")->fetchAll(PDO::FETCH_OBJ);
    }

    // Simpan Data (Minimalis: Key array otomatis jadi nama kolom)
    public function create(array $data)
    {
        $keys = array_keys($data);
        $fields = implode(", ", $keys);
        $params = ":" . implode(", :", $keys);

        $sql = "INSERT INTO {$this->table} ($fields) VALUES ($params)";
        $stmt = self::$pdo->prepare($sql);
        return $stmt->execute($data);
    }

    // Hapus Data
    public function delete($id)
    {
        $stmt = self::$pdo->prepare("DELETE FROM {$this->table} WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function getConnection()
    {
        return self::$pdo;
    }
}