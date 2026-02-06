<?php
namespace Hexa\App\Controllers;

use Hexa\Core\Controller;
use Hexa\App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        $userModel = new User();
        // $users = $userModel->getAllUsers();

        // return $this->render('users/index', ['users' => $users]);
    }

    public function register($request)
    {
        // Validasi data input
        $data = $this->validate($request, [
            'username' => 'required|min:5',
            'email' => 'required|email',
            'password' => 'required|min:8'
        ]);

        // Jika lolos, $data berisi input yang sudah bersih
        echo "User " . $data['username'] . " berhasil divalidasi!";
    }
}