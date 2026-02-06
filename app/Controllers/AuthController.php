<?php
namespace Hexa\App\Controllers;

use Hexa\Core\Controller;
use Hexa\App\Models\User;

class AuthController extends Controller
{

    public function register()
    {
        return $this->render('auth/register');
    }

    public function handleRegister($request)
    {
        // 1. Validasi Input (Pakai fitur Validator yang kita buat tadi)
        $data = $this->validate($request, [
            'name' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:8'
        ]);

        // 2. Simpan ke Database
        $userModel = new User();

        // Cek apakah email sudah ada
        if ($userModel->findByEmail($data['email'])) {
            die("Email sudah terdaftar, Bro!");
        }

        if ($userModel->create($data)) {
            echo "Registrasi Berhasil! Silakan Login.";
            // Nanti di sini kita ganti jadi redirect
        }
    }

    public function login()
    {
        return $this->render('auth/login');
    }

    public function handleLogin($request)
    {
        $data = $this->validate($request, [
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $userModel = new User();
        $user = $userModel->findByEmail($data['email']);

        if ($user && password_verify($data['password'], $user->password)) {
            $this->session->set('user', $user->id);

            // Pakai fitur baru!
            return $this->redirectWith('/dashboard', 'success', 'Berhasil login, selamat datang!');
        }

        // Jika gagal
        return $this->redirectWith('/login', 'error', 'Email atau password salah!');
    }

    public function logout()
    {
        $this->session->remove('user');
        $this->session->destroy();
        header('Location: /login');
    }
}