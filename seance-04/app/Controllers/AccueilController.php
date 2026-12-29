<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;


class AccueilController extends Controller
{
    public function index(): void
    {
        $decompte = Equipement::decompte();
        $etats = [];

        foreach ($decompte as $etat => $nombre) {
            $etats[] = [
                'etat' => $etat,
                'nombre' => $nombre,
            ];
        }

        $this->vue('accueil', ['etats' => $etats], 'Accueil');
    }
}
