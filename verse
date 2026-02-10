#!/usr/bin/env php
<?php
require_once __DIR__ . '/vendor/autoload.php';
use Hexa\Core\Database;

// --- STYLE HELPERS (ANSI Colors) ---
$green = "\e[32m";
$blue = "\e[34m";
$yellow = "\e[33m";
$red = "\e[31m";
$cyan = "\e[36m";
$grey = "\e[90m"; // Tambahkan ini biar nggak undefined
$bold = "\e[1m";
$reset = "\e[0m";

$action = $argv[1] ?? null;
$allArgs = array_slice($argv, 2);

// Ambil name dengan lebih cerdas: cari argumen pertama yang BUKAN flag (tidak diawali -)
$name = null;
foreach ($allArgs as $arg) {
    if (!str_starts_with($arg, '-')) {
        $name = $arg;
        break;
    }
}

// Deteksi Flags secara fleksibel
$isResource = in_array('--resources', $allArgs);
$withSeed = in_array('--seed', $allArgs);

// Ambil options seperti -mcs
$options = "";
foreach ($allArgs as $arg) {
    if (str_starts_with($arg, '-') && !str_contains($arg, '=')) {
        $options .= ltrim($arg, '-');
    }
}

switch ($action) {
    // 1. START SERVER
    case 'start':
        $port = 8000;
        echo "\n{$bold}{$cyan}HEXA VERSE{$reset} development server\n";
        echo "{$blue}INFO{$reset}  Server running on {$bold}http://localhost:$port{$reset}\n\n";
        echo "  {$yellow}Press Ctrl+C to stop the server{$reset}\n\n";
        passthru("php -S localhost:$port -t public");
        break;

    // 2. MAKE MODEL
    case 'make:model':
        if (!$name) {
            die("{$red}ERROR{$reset}  Model name is required. Example: {$grey}verse make:model Barang -mcs{$reset}\n");
        }
        $tableName = strtolower($name) . 's';

        createFileFromStub('Model', "app/Models/{$name}.php", ['name' => $name, 'table' => $tableName]);
        echo "{$green}DONE{$reset}  Model {$bold}app/Models/{$name}.php{$reset} created successfully.\n";

        if (str_contains($options, 'm'))
            generateMigration($tableName);
        if (str_contains($options, 'c'))
            generateController($name, $isResource);
        if (str_contains($options, 's'))
            generateSeeder($name, $tableName);
        break;

    // 3. MIGRATIONS
    case 'migrate':
    case 'migrate:fresh':
        $db = Database::getInstance()->getConnection();
        $migrationPath = __DIR__ . '/database/migrations';

        echo "\n{$bold}{$blue}RUNNING MIGRATIONS{$reset}\n";

        if ($action === 'migrate:fresh') {
            echo "{$yellow}fresh{$reset}  Rolling back all tables...\n";
            $db->exec("SET FOREIGN_KEY_CHECKS = 0");
            $tables = $db->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
            foreach ($tables as $table) {
                $db->exec("DROP TABLE $table");
                echo "  {$red}dropped{$reset} {$table}\n";
            }
            $db->exec("SET FOREIGN_KEY_CHECKS = 1");
        }

        if (!is_dir($migrationPath))
            die("{$red}ERROR{$reset}  Migrations directory not found.\n");

        $files = scandir($migrationPath);
        foreach ($files as $file) {
            if ($file === '.' || $file === '..' || pathinfo($file, PATHINFO_EXTENSION) !== 'php')
                continue;

            // Require file migration
            $migration = require $migrationPath . '/' . $file;

            try {
                $migration->up();
                echo "  {$green}migrated{$reset} {$file}\n";
            } catch (\Exception $e) {
                echo "  {$red}failed{$reset}   {$file} -> " . $e->getMessage() . "\n";
            }
        }
        echo "{$green}SUCCESS{$reset} All migrations completed.\n";

        if ($withSeed) {
            echo "\n{$bold}{$blue}AUTO SEEDING{$reset}\n";
            runSeeder('DatabaseSeeder');
        }
        break;

    // 4. DB SEED
    case 'db:seed':
        echo "\n{$bold}{$blue}RUNNING SEEDER{$reset}\n";
        $target = 'DatabaseSeeder';
        foreach ($allArgs as $arg) {
            if (str_starts_with($arg, '--class=')) {
                $target = str_replace('--class=', '', $arg);
            }
        }
        runSeeder($target);
        echo "{$green}SUCCESS{$reset} Seeding process finished.\n";
        break;

    // 5. SHORTCUTS
    case 'make:view':
        if (!$name) {
            die("{$red}ERROR{$reset}  View name is required.\n");
        }

        $viewFile = str_replace('.', '/', $name) . ".glass.php";
        $viewPath = "resources/views/{$viewFile}";

        if (!is_dir(dirname($viewPath))) {
            mkdir(dirname($viewPath), 0777, true);
        }
        $template = "<div>\n    \n</div>";

        if (file_exists($viewPath)) {
            echo "{$yellow}WARNING{$reset} View {$bold}{$viewFile}{$reset} already exists.\n";
        } else {
            file_put_contents($viewPath, $template);
            echo "{$green}DONE{$reset}  View {$bold}resources/views/{$viewFile}{$reset} created.\n";
        }
        break;

    case 'make:controller':
        if (!$name)
            die("{$red}ERROR{$reset}  Controller name is required.\n");
        generateController(str_replace('Controller', '', $name), $isResource);
        break;

    case 'make:migration':
        if (!$name)
            die("{$red}ERROR{$reset}  Migration name is required.\n");
        $tableName = str_replace(['create_', '_table'], '', $name);
        generateMigration($tableName, $name);
        break;

    default:
        showHelp($cyan, $bold, $reset, $yellow, $green);
        break;
}

// --- HELPER FUNCTIONS ---

function runSeeder($className)
{
    global $green, $red, $reset;
    $seederFile = __DIR__ . "/database/seeders/{$className}.php";

    if (!file_exists($seederFile)) {
        echo "  {$red}error{$reset}    Seeder file {$className}.php not found.\n";
        return;
    }

    require_once $seederFile;
    $fullClass = "\\Hexa\\Database\\Seeders\\" . $className;

    if (!class_exists($fullClass)) {
        echo "  {$red}error{$reset}    Class {$fullClass} not found.\n";
        return;
    }

    $seeder = new $fullClass();
    $result = $seeder->run();

    if (is_array($result)) {
        foreach ($result as $class) {
            // Ambil nama class pendek jika menggunakan namespace lengkap
            $parts = explode('\\', $class);
            $shortName = end($parts);
            runSeeder($shortName);
        }
    } else {
        echo "  {$green}seeding{$reset}  {$className}\n";
    }
}

function generateMigration($tableName, $customName = null)
{
    global $green, $bold, $reset;
    $name = $customName ?: "create_{$tableName}_table";
    $fileName = date('Y_m_d_His') . "_{$name}.php";
    createFileFromStub('Migration', "database/migrations/{$fileName}", ['table' => $tableName]);
    echo "{$green}DONE{$reset}  Migration {$bold}{$fileName}{$reset} created.\n";
}

function generateController($name, $isResource)
{
    global $green, $bold, $reset;
    $controllerName = str_ends_with($name, 'Controller') ? $name : $name . "Controller";
    $stubType = $isResource ? 'ControllerResource' : 'Controller';
    createFileFromStub($stubType, "app/Controllers/{$controllerName}.php", ['name' => $controllerName]);
    echo "{$green}DONE{$reset}  Controller {$bold}{$controllerName}.php" . ($isResource ? " (Resource)" : "") . " created.\n";
}

function generateSeeder($name, $tableName)
{
    global $green, $bold, $reset;
    $seederName = $name . "Seeder";
    $content = "<?php\nnamespace Hexa\Database\Seeders;\nuse Hexa\Core\Database;\n\nclass $seederName {\n    public function run() {\n        \$db = Database::getInstance()->getConnection();\n        echo \"Seeding $tableName...\\n\";\n    }\n}";
    if (!is_dir("database/seeders"))
        mkdir("database/seeders", 0777, true);
    file_put_contents("database/seeders/{$seederName}.php", $content);
    echo "{$green}DONE{$reset}  Seeder {$bold}{$seederName}.php{$reset} created.\n";
}

function createFileFromStub($stubName, $dest, $replacements)
{
    $stubPath = __DIR__ . "/core/Stubs/{$stubName}.stub";
    if (!file_exists($stubPath))
        die("❌ Error: Stub {$stubName} not found.\n");
    $content = file_get_contents($stubPath);
    foreach ($replacements as $key => $value)
        $content = str_replace("{{{$key}}}", $value, $content);
    if (!is_dir(dirname($dest)))
        mkdir(dirname($dest), 0777, true);
    file_put_contents($dest, $content);
}

function showHelp($cyan, $bold, $reset, $yellow, $green)
{
    echo "\n{$bold}{$cyan}HEXA VERSE CLI{$reset}\n";
    echo "{$yellow}Usage:{$reset} verse <command> [arguments] [options]\n\n";
    echo "{$bold}Available Commands:{$reset}\n";
    echo "  {$green}start{$reset}             Run local development server\n";
    echo "  {$green}make:model{$reset}        Create Model, Migration, Controller, & Seeder\n";
    echo "  {$green}make:migration{$reset}    Create a new migration file\n";
    echo "  {$green}make:controller{$reset}   Create a new controller file\n";
    echo "  {$green}make:view{$reset}         Create a new .glass.php view\n";
    echo "  {$green}migrate{$reset}           Run database migrations\n";
    echo "  {$green}migrate:fresh{$reset}     Drop all tables and re-run all migrations\n";
    echo "  {$green}db:seed{$reset}           Seed the database with records\n\n";
}