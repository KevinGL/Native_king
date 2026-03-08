<?php
require_once 'Controller.php';      //Pas d'autoloader pour le moment

use Controller\Controller;

class HomeController extends Controller
{
    public function index()
    {
        //

        return $this->render_view("Home/index.php", ["name" => "François"]);
    }
}