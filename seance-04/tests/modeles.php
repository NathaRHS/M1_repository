<?php

use App\Models\Equipement;
use App\Models\Pret;
use App\Core\Database;

$fichierTemporaire = tempnam(sys_get_temp_dir(), 'pret-test-');
if ($fichierTemporaire === false) {
    throw new RuntimeException('Impossible de créer la base temporaire de test.');
}

register_shutdown_function(static function () use ($fichierTemporaire): void {
    if (class_exists(Database::class, false)) {
        Database::deconnexion();
    }
    unlink($fichierTemporaire);
});

define('DB_FILE', $fichierTemporaire);
require __DIR__ . '/../config/config.php';

require RACINE . '/app/autoload.php';

$schema = file_get_contents(RACINE . '/schema.sql');
Database::connexion()->exec($schema);

function verifier(bool $condition, string $message): bool
{
    if ($condition) {
        echo "OK - $message \n" ;
    } else {
        echo "ÉCHEC - $message \n";
    }

    return $condition;


    
}

$resultats = [];

$resultats[] = verifier(
    array_column(Equipement::tous(), 'reference') === ['CA-007', 'PC-014', 'RP-003', 'VP-001'],
    'tous() renvoie les quatre équipements triés par référence'
);

$resultats[] = verifier(
    array_column(Equipement::tous('Cam'), 'reference') === ['CA-007'],
    'tous("Cam") filtre par désignation'
);

$resultats[] = verifier(
    (Equipement::trouver(1)['reference'] ?? null) === 'VP-001',
    'trouver(1) retrouve le vidéoprojecteur'
);

$resultats[] = verifier(
    Equipement::trouver(999) === false,
    'trouver(999) ne trouve aucun équipement'
);

$resultats[] = verifier(
    array_column(Equipement::disponibles(), 'reference') === ['RP-003', 'VP-001'],
    'disponibles() renvoie les deux équipements disponibles'
);

$valeurs = [
    'emprunteur' => 'Alice',
    'email' => 'alice@example.com',
    'equipement' => 3,
    'date_sortie' => '2026-12-29',
    'date_retour' => '2026-12-30',
    'remarques' => '',
];

$resultats[] = verifier(Pret::valider($valeurs) === [], 'Formulaire valide');

$emailInvalide = $valeurs;
$emailInvalide['email'] = 'adresse-invalide';
$resultats[] = verifier(Pret::valider($emailInvalide) !== [], 'E-mail invalide refusé');

$equipementPrete = $valeurs;
$equipementPrete['equipement'] = 2;
$resultats[] = verifier(
    Pret::valider($equipementPrete) !== [],
    'Équipement déjà prêté refusé'
);

$quatorzeJours = $valeurs;
$quatorzeJours['date_sortie'] = '2026-12-01';
$quatorzeJours['date_retour'] = '2026-12-15';
$resultats[] = verifier(Pret::valider($quatorzeJours) === [], 'Prêt de 14 jours accepté');

$quinzeJours = $quatorzeJours;
$quinzeJours['date_retour'] = '2026-12-16';
$resultats[] = verifier(Pret::valider($quinzeJours) !== [], 'Prêt de 15 jours refusé');

$retourAvant = $valeurs;
$retourAvant['date_sortie'] = '2026-12-10';
$retourAvant['date_retour'] = '2026-12-01';
$resultats[] = verifier(Pret::valider($retourAvant) !== [], 'Retour antérieur à la sortie refusé');

$retards = Pret::enRetard();
$resultats[] = verifier(
    count($retards) === 1 && $retards[0]['emprunteur'] === 'Hery' && $retards[0]['reference'] === 'PC-014',
    'enRetard() ne renvoie que le prêt non rendu dont la date prévue est dépassée'
);

$enregistre = Pret::enregistrer($valeurs);
$resultats[] = verifier(
    $enregistre && (Equipement::trouver(3)['etat'] ?? null) === 'Prêté',
    'Enregistrer un prêt fait passer l’équipement à Prêté'
);

$pretId = Pret::deEquipement(3)[0]['id'] ?? null;
$resultats[] = verifier(
    $pretId !== null
        && Pret::rendre($pretId) === 'ok'
        && (Equipement::trouver(3)['etat'] ?? null) === 'Disponible',
    'Rendre un prêt fait repasser l’équipement à Disponible'
);

exit(in_array(false, $resultats, true) ? 1 : 0);
