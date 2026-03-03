<?php
session_start();

require '../vendor/autoload.php';
require '../routes/web.php';
require '../bootstrap/app.php';


class HomeController {
    public function index ()
    {
        dd(view('Teste'));
    }
}

$controller = new HomeController();
dd($controller->index());
dd($_ENV['DB_HOST']);