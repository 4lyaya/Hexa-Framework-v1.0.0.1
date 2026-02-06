<?php
namespace Hexa\Core;

class Session
{
    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function set($key, $value)
    {
        $_SESSION[$key] = $value;
    }

    public function get($key)
    {
        return $_SESSION[$key] ?? null;
    }

    public function remove($key)
    {
        unset($_SESSION[$key]);
    }

    public function destroy()
    {
        session_destroy();
    }

    // Flash Message (Pesan yang cuma muncul sekali pas redirect, misal: "Login Berhasil")
    public function setFlash($key, $message)
    {
        $_SESSION['flash'][$key] = [
            'value' => $message,
            'remove' => false
        ];
    }

    public function getFlash($key)
    {
        return $_SESSION['flash'][$key]['value'] ?? null;
    }

    public function __destruct()
    {
        // Hapus flash message yang sudah ditandai untuk dihapus
        $flashMessages = $_SESSION['flash'] ?? [];
        foreach ($flashMessages as $key => &$flashMessage) {
            if ($flashMessage['remove']) {
                unset($flashMessages[$key]);
            } else {
                $flashMessage['remove'] = true;
            }
        }
        $_SESSION['flash'] = $flashMessages;
    }
}