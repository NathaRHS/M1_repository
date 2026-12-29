<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;
use DomainException;
use PDOException;

class PretController extends Controller
{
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
        try {
            $equipementId = Pret::rendre($id);
        } catch (DomainException $exception) {
            $this->erreur($exception->getCode(), $exception->getMessage());
            return;
        } catch (PDOException $exception) {
            $this->erreur(500, "Une erreur est survenue pendant l'enregistrement du retour.");
            return;
        }

        poser_message('Retour enregistré.');
        $this->rediriger('/equipements/' . $equipementId);
    }
}