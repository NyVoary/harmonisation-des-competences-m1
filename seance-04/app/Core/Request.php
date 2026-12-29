<?php
namespace App\Core;

class Request
{

    public function __construct(){}

    public function methode(): string
    {
        return $_SERVER['REQUEST_METHOD'];
    }

    public function chemin(): string
    {
        $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        return '/' . trim($chemin, '/');
    }

    public function get($cle): string
    {
        return trim($_GET[$cle] ?? '');
    }

    public function post($cle): string
    {
        return trim($_POST[$cle] ?? '');
    }
}