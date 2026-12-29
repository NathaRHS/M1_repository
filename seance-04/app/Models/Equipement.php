<?php

namespace App\Models;

use App\Core\Database;
use DateMalformedIntervalStringException;

class Equipement
{
    public static function trouver(int $id): array|false
    {
        $stmt = Database::connexion()->prepare('SELECT * FROM equipements WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public static function tous(string $recherche = ''): array
    {
        $parametres = [];
        $sql = 'SELECT * FROM equipements ORDER BY reference';

        if ($recherche !== '') {
            $sql = 'SELECT * FROM equipements WHERE designation LIKE :recherche ORDER BY reference';
            $parametres[':recherche'] = '%' . $recherche . '%';
        }

        $stmt = Database::connexion()->prepare($sql);
        $stmt->execute($parametres);

        return $stmt->fetchAll();
    }

    public static function disponibles(): array
    {
        $sql = "SELECT * FROM equipements WHERE etat = 'Disponible' ORDER BY reference";
        $stmt = Database::connexion()->query($sql);

        return $stmt->fetchAll();
    }

    public static function estDisponible(int $id): bool
    {
        $sql = "SELECT 1 FROM equipements WHERE id = :id AND etat = 'Disponible'";
        $stmt = Database::connexion()->prepare($sql);
        $stmt->execute([':id' => $id]);

        return $stmt->fetchColumn() !== false;
    }

    public static function decompte(): array
    {
        $sql = 'SELECT etat, COUNT(*) AS nombre FROM equipements GROUP BY etat ORDER BY etat';
        $stmt = Database::connexion()->query($sql);

        $decompte = [];
        foreach ($stmt->fetchAll() as $ligne) {
            $decompte[$ligne['etat']] = (int) $ligne['nombre'];
        }

        return $decompte;
    }
}
