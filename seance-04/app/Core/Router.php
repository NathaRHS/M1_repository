<?php

namespace App\Core;

class Router
{
    public function __construct(private array $routes)
    {
    }

    public function repartir(Request $requete): void
    {
        $methode = $requete->methode();
        $chemin = $requete->chemin();
        $cheminConnu = false;

        foreach ($this->routes as [$methodeRoute, $motif, $action]) {
            if (preg_match($motif, $chemin, $trouve) !== 1) {
                continue;
            }

            $cheminConnu = true;

            if ($methodeRoute !== $methode) {
                continue;
            }

            [$classe, $nomMethode] = $action;
            $controleur = new $classe($requete);

            array_shift($trouve);
            $parametres = array_map('intval', $trouve);

            $controleur->$nomMethode(...$parametres);
            return;
        }

        $controleur = new Controller($requete);

        if ($cheminConnu) {
            $controleur->erreur(405, 'Méthode non autorisée pour cette adresse.');
            return;
        }

        $controleur->erreur(404, 'Page introuvable.');
    }
}