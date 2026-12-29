<?php

namespace App\Models;

use App\Core\Database;
use DateTime;
use PDOException;

class Pret
{

    public static function deEquipement(int $id): array
    {
        $stmt = Database::connexion()->prepare(
            'SELECT * FROM prets WHERE equipement_id = :id ORDER BY date_sortie DESC, id DESC'
        );
        $stmt->execute([':id' => $id]);

        return $stmt->fetchAll();
    }

    public static function valider(array $valeurs): array
    {
        $erreurs = [];

        if ($valeurs['emprunteur'] === '') {
            $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
        }

        if ($valeurs['email'] === '') {
            $erreurs[] = "L'adresse e-mail est obligatoire.";
        } elseif (filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL) === false) {
            $erreurs[] = "L'adresse e-mail n'est pas valide.";
        }

        if ($valeurs['date_sortie'] === '') {
            $erreurs[] = 'La date de sortie est obligatoire.';
        } elseif (!self::dateValide($valeurs['date_sortie'])) {
            $erreurs[] = "La date de sortie n'est pas valide.";
        }

        if ($valeurs['date_retour'] === '') {
            $erreurs[] = 'La date de retour prévue est obligatoire.';
        } elseif (!self::dateValide($valeurs['date_retour'])) {
            $erreurs[] = "La date de retour prévue n'est pas valide.";
        }

        if (
            self::dateValide($valeurs['date_sortie']) && self::dateValide($valeurs['date_retour'])
            && $valeurs['date_retour'] < $valeurs['date_sortie']
        ) {
            $erreurs[] = 'Le retour prévu ne peut pas être antérieur à la date de sortie.';
        }

        if (self::dateValide($valeurs['date_sortie']) && self::dateValide($valeurs['date_retour'])) {
            $sortie = new DateTime($valeurs['date_sortie']);
            $retour = new DateTime($valeurs['date_retour']);

            if ($sortie->diff($retour)->days > 14) {
                $erreurs[] = 'Un prêt ne peut pas dépasser 14 jours.';
            }
        }

        if (Equipement::trouver($valeurs['equipement']) === false) {
            $erreurs[] = "Cet équipement n'existe pas.";
        } elseif (!Equipement::estDisponible($valeurs['equipement'])) {
            $erreurs[] = "Cet équipement n'est pas disponible.";
        }

        return $erreurs;
    }

    public static function enregistrer(array $valeurs): bool
    {
        $pdo = Database::connexion();

        try {
            $pdo->beginTransaction();

            $maj = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = :id AND etat = 'Disponible'");
            $maj->execute([':id' => $valeurs['equipement']]);

            if ($maj->rowCount() !== 1) {
                $pdo->rollBack();
                return false;
            }

            $ajout = $pdo->prepare(
                'INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
                 VALUES (:equipement_id, :emprunteur, :email, :date_sortie, :date_retour, :remarques)'
            );
            $ajout->execute([
                ':equipement_id' => $valeurs['equipement'],
                ':emprunteur'    => $valeurs['emprunteur'],
                ':email'         => $valeurs['email'],
                ':date_sortie'   => $valeurs['date_sortie'],
                ':date_retour'   => $valeurs['date_retour'],
                ':remarques'     => $valeurs['remarques'] === '' ? null : $valeurs['remarques'],
            ]);

            $pdo->commit();
            return true;
        } catch (PDOException $ex) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            return false;
        }
    }
    // Prêts non rendus dont la date de retour prévue est dépassée
    public static function enRetard(): array
    {
        $sql = 'SELECT prets.*, equipements.reference, equipements.designation
                FROM prets
                JOIN equipements ON equipements.id = prets.equipement_id
                WHERE prets.date_retour_effective IS NULL
                  AND prets.date_retour_prevue < :aujourdhui
                ORDER BY prets.date_retour_prevue, prets.id';

        $stmt = Database::connexion()->prepare($sql);
        $stmt->execute([':aujourdhui' => date('Y-m-d')]);

        return $stmt->fetchAll();
    }

    public static function trouver(int $id): array|false
    {
        $stmt = Database::connexion()->prepare('SELECT * FROM prets WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public static function rendre(int $id): string
    {
        $pdo = Database::connexion();

        $stmt = $pdo->prepare('SELECT * FROM prets WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $pret = $stmt->fetch();

        if ($pret === false) {
            return 'introuvable';
        }
        if ($pret['date_retour_effective'] !== null) {
            return 'deja_rendu';
        }

        try {
            $pdo->beginTransaction();

            $maj = $pdo->prepare(
                'UPDATE prets SET date_retour_effective = :date WHERE id = :id AND date_retour_effective IS NULL'
            );
            $maj->execute([':date' => date('Y-m-d'), ':id' => $id]);

            $pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = :id")
                ->execute([':id' => $pret['equipement_id']]);

            $pdo->commit();
        } catch (PDOException $ex) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $ex;
        }

        return 'ok';
    }

    private static function dateValide(string $date): bool
    {
        $d = DateTime::createFromFormat('Y-m-d', $date);
        return $d !== false && $d->format('Y-m-d') === $date;
    }
}
