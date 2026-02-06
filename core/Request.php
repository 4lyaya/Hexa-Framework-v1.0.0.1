<?php
namespace Hexa\Core;

class Request
{
    // Ambil path URL (misal: /profile)
    public function getPath()
    {
        // Ambil URI (misal: /Akmal%20Raditya/v1.0.0.1/profile)
        $path = $_SERVER['REQUEST_URI'] ?? '/';

        // Buang Query String (misal: ?id=1)
        $path = explode('?', $path)[0];

        // --- BAGIAN PENTING UNTUK LARAGON/SUBFOLDER ---
        // Kita ambil path folder tempat index.php berada
        $scriptName = $_SERVER['SCRIPT_NAME']; // /Akmal.../v1.0.0.1/public/index.php
        $baseDir = dirname($scriptName);      // /Akmal.../v1.0.0.1/public

        // Buang baseDir dari path agar dapet path bersih (misal: /profile)
        if (strpos($path, $baseDir) === 0) {
            $path = substr($path, strlen($baseDir));
        }

        // Pastikan diawali / dan tidak kosong
        return empty($path) ? '/' : $path;
    }

    // Cek metode HTTP (GET atau POST)
    public function getMethod()
    {
        return strtoupper($_SERVER['REQUEST_METHOD']);
    }

    // Ambil semua data input (mirip $request->all() di Laravel)
    public function getBody()
    {
        $body = [];
        if ($this->getMethod() === 'GET') {
            foreach ($_GET as $key => $value) {
                $body[$key] = filter_input(INPUT_GET, $key, FILTER_SANITIZE_SPECIAL_CHARS);
            }
        }
        if ($this->getMethod() === 'POST') {
            foreach ($_POST as $key => $value) {
                $body[$key] = filter_input(INPUT_POST, $key, FILTER_SANITIZE_SPECIAL_CHARS);
            }
        }
        return $body;
    }
}