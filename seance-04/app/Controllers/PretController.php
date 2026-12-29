<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;
use PDOException;

class PretController extends Controller
{
    public function retards(): void
    {
        $this->vue('retards', ['prets' => Pret::enRetard()], 'Prêts en retard');
    }

    public function formulaire(): void
    {
        $valeurs = [
            'emprunteur' => '',
            'email' => '',
            'equipement' => (int) $this->requete->get('equipement'),
            'date_sortie' => '',
            'date_retour' => '',
            'remarques' => '',
        ];

        $this->vue('formulaire', [
            'equipements' => Equipement::disponibles(),
            'valeurs' => $valeurs,
            'erreurs' => [],
        ], 'Nouveau prêt');
    }

    public function enregistrer(): void
    {
        $valeurs = [
            'emprunteur' => $this->requete->post('emprunteur'),
            'email' => $this->requete->post('email'),
            'equipement' => (int) $this->requete->post('equipement'),
            'date_sortie' => $this->requete->post('date_sortie'),
            'date_retour' => $this->requete->post('date_retour'),
            'remarques' => $this->requete->post('remarques'),
        ];

        $erreurs = Pret::valider($valeurs);

        if ($erreurs === []) {
            try {
                if (Pret::enregistrer($valeurs)) {
                    poser_message('Prêt enregistré.');
                    $this->rediriger('/equipements/' . $valeurs['equipement']);
                    return;
                }

                $erreurs[] = "Cet équipement n'est plus disponible.";
            } catch (PDOException $exception) {
                $erreurs[] = "Une erreur est survenue pendant l'enregistrement.";
            }
        }

        $this->vue('formulaire', [
            'equipements' => Equipement::disponibles(),
            'valeurs' => $valeurs,
            'erreurs' => $erreurs,
        ], 'Nouveau prêt');
    }

    public function retour(int $id): void
    {
        $pret = Pret::trouver($id);
        if ($pret === false) {
            $this->erreur(404, 'Prêt introuvable.');
            return;
        }

        try {
            $resultat = Pret::rendre($id);
        } catch (PDOException $exception) {
            $this->erreur(500, "Une erreur est survenue pendant l'enregistrement du retour.");
            return;
        }

        if ($resultat === 'deja_rendu') {
            $this->erreur(409, 'Ce prêt a déjà été rendu.');
            return;
        }

        poser_message('Retour enregistré.');
        $this->rediriger('/equipements/' . $pret['equipement_id']);
    }
}
