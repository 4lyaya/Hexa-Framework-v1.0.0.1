<?php
namespace Hexa\App\Controllers;

use Hexa\Core\Controller;

class HomeController extends Controller
{
    public function index()
    {
        return $this->render('home', ['name' => 'Akmal']);
    }
}