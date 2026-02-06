#!/usr/bin/env php
<?php
require_once __DIR__ . '/vendor/autoload.php';
use Hexa\Core\Database;

$action = $argv[1] ?? null;
$name = $argv[2] ?? null; // Nama Model (Contoh: Barang)
$options = $argv[3] ?? '';
$extra = $argv[4] ?? '';

if ($action === 'make:model') {
    if (!$name)
        die("Kasih nama modelnya, Bro! Contoh: verse make:model Barang\n");

    $tableName = strtolower($name) . 's';
    $isResource = ($options === '--resources' || $extra === '--resources');
    $flags = $options;

    // 1. GENERATE MODEL
    createFileFromStub('Model', "app/Models/{$name}.php", [
        'name' => $name,
        'table' => $tableName
    ]);
    echo "✅ Model created: app/Models/{$name}.php\n";

    // 2. CEK FLAGS -mcs

    // M - Migration
    if (str_contains($flags, 'm')) {
        $tableName = strtolower($name) . 's';
        $fileName = date('Y_m_d_His') . "_create_{$tableName}_table.php"; // Pake .php

        createFileFromStub('Migration', "database/migrations/{$fileName}", [
            'table' => $tableName
        ]);
        echo "✅ Migration created: database/migrations/{$fileName}\n";
    }

    // C - Controller
    if (str_contains($flags, 'c')) {
        $controllerName = $name . "Controller";
        $stubType = $isResource ? 'ControllerResource' : 'Controller';
        createFileFromStub($stubType, "app/Controllers/{$controllerName}.php", [
            'name' => $controllerName
        ]);
        echo "✅ Controller created: app/Controllers/{$controllerName}.php " . ($isResource ? '(Resource)' : '') . "\n";
    }

    // S - Seeder
    if (str_contains($flags, 's')) {
        $seederName = $name . "Seeder";
        $seederContent = "<?php\nnamespace Hexa\Database\Seeders;\n\nclass $seederName {\n    public function run() {\n        // Isi data dummy untuk tabel $tableName\n    }\n}";
        if (!is_dir("database/seeders"))
            mkdir("database/seeders", 0777, true);
        file_put_contents("database/seeders/{$seederName}.php", $seederContent);
        echo "✅ Seeder created: database/seeders/{$seederName}.php\n";
    }
}

// 3. Generate Migration (jika ada flag -s atau -c)
if ($action === 'migrate') {
    $migrationPath = __DIR__ . '/database/migrations';
    $files = scandir($migrationPath);

    echo "--- Hexa Migration Started ---\n";
    foreach ($files as $file) {
        if ($file === '.' || $file === '..')
            continue;

        // Load file php dan ambil object-nya
        $migration = require $migrationPath . '/' . $file;

        try {
            $migration->up(); // Jalankan fungsi up()
            echo "SUCCESS: $file (Migrated)\n";
        } catch (\Exception $e) {
            echo "ERROR di file $file: " . $e->getMessage() . "\n";
        }
    }
    echo "--- Migration Finished ---\n";
}
// if ($action === 'migrate') {
//     $tableName = strtolower(str_replace('Controller', '', $name)) . 's';
//     $fileName = date('Y_m_d_His') . "_create_{$tableName}_table.sql";
//     $sql = "CREATE TABLE IF NOT EXISTS $tableName (\n    id INT AUTO_INCREMENT PRIMARY KEY,\n    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP\n) ENGINE=INNODB;";
//     file_put_contents("database/migrations/$fileName", $sql);
//     echo "Migration created: database/migrations/$fileName\n";
// }

// Helper Function untuk isi template
function createFileFromStub($stubName, $dest, $replacements)
{
    $stubPath = __DIR__ . "/core/Stubs/{$stubName}.stub";
    if (!file_exists($stubPath))
        die("Error: Stub {$stubName} tidak ditemukan di $stubPath\n");

    $content = file_get_contents($stubPath);
    foreach ($replacements as $key => $value) {
        $content = str_replace("{{{$key}}}", $value, $content);
    }
    if (!is_dir(dirname($dest)))
        mkdir(dirname($dest), 0777, true);
    file_put_contents($dest, $content);
}