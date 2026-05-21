<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Usuario;

//require_once(__DIR__ . '/../core/Controller.php');
//require_once(__DIR__ . '/../models/Usuario.php');

class HomeController extends Controller 
{
    public function index()
    {
        $usuario = new Usuario();
        $data = $usuario->getUserData();

        //var_dump($data);

        $this->view('home/index', $data);
    }

    public function sobre()
    {
        echo "Página Sobre!";
    }

    public function contato()
    {
        echo "Página Contato!<br>";
        $this->view('home/contact');
    }
}