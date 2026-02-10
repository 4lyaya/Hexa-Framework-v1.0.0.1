<?php
namespace Hexa\Database\Seeders;
use Hexa\Core\Database;

class BarangSeeder
{
    public function run()
    {
        $db = Database::getInstance()->getConnection();

        $data = [
            ['nama' => 'Kopi Kapal Api', 'harga' => 3000],
            ['nama' => 'Indomie Goreng', 'harga' => 3500],
            ['nama' => 'Susu Ultra', 'harga' => 6000],
        ];

        foreach ($data as $item) {
            $stmt = $db->prepare("INSERT INTO barangs (nama, harga) VALUES (?, ?)");
            $stmt->execute([$item['nama'], $item['harga']]);
        }
    }
}