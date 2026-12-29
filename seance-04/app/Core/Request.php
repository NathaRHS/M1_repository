<?php

namespace App\Core;

class Request
{
    public function methode(): string
    {
        return $_SERVER['REQUEST_METHOD'] ?? 'GET';
    }


    public function chemin(): string
    {
        $uri = $_SERVER['REQUEST_URI'] ?? '/';
        $chemin = parse_url($uri, PHP_URL_PATH);
        $chemin = rtrim(is_string($chemin) ? $chemin : '', '/');

        return $chemin === '' ? '/' : $chemin;
    }

    public function get(string $cle): string
    {
        $valeur = $_GET[$cle] ?? '';

        return is_string($valeur) ? trim($valeur) : '';
    }

    public function post(string $cle): string
    {
        $valeur = $_POST[$cle] ?? '';

        return is_string($valeur) ? trim($valeur) : '';
    }
}
