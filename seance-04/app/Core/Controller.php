<?php

namespace App\Core;

class Controller
{
    protected Request $requete;

    public function __construct(Request $requete)
    {
        $this->requete = $requete;
    }


    public function vue(string $gabarit, array $donnees, string $titre): void
    {
        extract($donnees);
        ob_start();

        require RACINE . '/app/Views/' . $gabarit . '.php';
        $contenu = ob_get_clean();

        require RACINE . '/app/Views/layout.php';
    }

    public function rediriger(string $chemin): void
    {
        header('Location: /' . ltrim($chemin, '/'), true, 302);
        exit;
    }
    public function erreur(int $code, string $message): void
    {
        http_response_code($code);

        $this->vue(
            'erreur',
            ['code' => $code, 'message' => $message],
            'Erreur ' . $code
        );

        exit;
    }
}
