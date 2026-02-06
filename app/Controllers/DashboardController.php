<?php
namespace Hexa\App\Controllers;

use Hexa\Core\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        // Proteksi Halaman
        if (!$this->session->get('user')) {
            return $this->redirectWith('/login', 'error', 'Woi, login dulu lah!');
        }

        return $this->render('dashboard/index');
    }
}