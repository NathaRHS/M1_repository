<?php
function action_accueil(): void
{
    $pdo = connecter();
    $etats = $pdo->query(
        'SELECT etat, COUNT(*) AS nombre FROM equipements GROUP BY etat ORDER BY etat'
    )->fetchAll();

    vue('accueil', ['etats' => $etats], 'Accueil');
}

function action_liste(): void
{
    $q = trim($_GET['q'] ?? '');

    $requete = connecter()->prepare(
        'SELECT * FROM equipements WHERE designation LIKE :q ORDER BY reference'
    );
    $requete->execute([':q' => '%' . $q . '%']);
    $equipements = $requete->fetchAll();

    vue('liste', ['equipements' => $equipements, 'q' => $q], 'Équipements');
}

function action_detail(int $id): void
{
    $pdo = connecter();

    $requete = $pdo->prepare('SELECT * FROM equipements WHERE id = :id');
    $requete->execute([':id' => $id]);
    $equipement = $requete->fetch();

    if ($equipement === false) {
        erreur(404, 'Équipement introuvable.');
    }

    $requete = $pdo->prepare(
        'SELECT * FROM prets WHERE equipement_id = :id ORDER BY date_sortie DESC, id DESC'
    );
    $requete->execute([':id' => $id]);
    $prets = $requete->fetchAll();

    vue('detail', ['equipement' => $equipement, 'prets' => $prets], 'Détail ' . $equipement['reference']);
}

// Une date est valide si elle a le format AAAA-MM-JJ et existe vraiment
function date_valide(string $date): bool
{
    $d = DateTime::createFromFormat('Y-m-d', $date);
    return $d !== false && $d->format('Y-m-d') === $date;
}

// Affiche le formulaire avec les valeurs saisies et les messages d'erreur
function afficher_formulaire(array $valeurs, array $erreurs): void
{
    $equipements = connecter()
        ->query("SELECT * FROM equipements WHERE etat = 'Disponible' ORDER BY reference")
        ->fetchAll();

    vue(
        'formulaire',
        ['equipements' => $equipements, 'valeurs' => $valeurs, 'erreurs' => $erreurs],
        'Nouveau prêt'
    );
}

function action_formulaire(): void
{
    $valeurs = [
        'emprunteur'  => '',
        'email'       => '',
        'equipement'  => (int) ($_GET['equipement'] ?? 0),
        'date_sortie' => '',
        'date_retour' => '',
        'remarques'   => '',
    ];
    afficher_formulaire($valeurs, []);
}

function action_enregistrer(): void
{
    $pdo = connecter();

    $valeurs = [
        'emprunteur'  => trim($_POST['emprunteur'] ?? ''),
        'email'       => trim($_POST['email'] ?? ''),
        'equipement'  => (int) ($_POST['equipement'] ?? 0),
        'date_sortie' => trim($_POST['date_sortie'] ?? ''),
        'date_retour' => trim($_POST['date_retour'] ?? ''),
        'remarques'   => trim($_POST['remarques'] ?? ''),
    ];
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
    } elseif (!date_valide($valeurs['date_sortie'])) {
        $erreurs[] = "La date de sortie n'est pas valide.";
    }

    if ($valeurs['date_retour'] === '') {
        $erreurs[] = 'La date de retour prévue est obligatoire.';
    } elseif (!date_valide($valeurs['date_retour'])) {
        $erreurs[] = "La date de retour prévue n'est pas valide.";
    }

    if (
        date_valide($valeurs['date_sortie']) && date_valide($valeurs['date_retour'])
        && $valeurs['date_retour'] < $valeurs['date_sortie']
    ) {
        $erreurs[] = 'Le retour prévu ne peut pas être antérieur à la date de sortie.';
    }

    $verif = $pdo->prepare('SELECT etat FROM equipements WHERE id = :id');
    $verif->execute([':id' => $valeurs['equipement']]);
    $ligne = $verif->fetch();
    if ($ligne === false) {
        $erreurs[] = "Cet équipement n'existe pas.";
    } elseif ($ligne['etat'] !== 'Disponible') {
        $erreurs[] = "Cet équipement n'est pas disponible.";
    }

    if (count($erreurs) === 0) {
        try {
            $pdo->beginTransaction();

            $maj = $pdo->prepare("UPDATE equipements SET etat = 'Prêté' WHERE id = :id AND etat = 'Disponible'");
            $maj->execute([':id' => $valeurs['equipement']]);

            if ($maj->rowCount() !== 1) {
                $pdo->rollBack();
                $erreurs[] = "Cet équipement n'est plus disponible.";
            } else {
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

                poser_message('Prêt enregistré.');
                rediriger('/equipements/' . $valeurs['equipement']);
            }
        } catch (PDOException $ex) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $erreurs[] = "Une erreur est survenue pendant l'enregistrement.";
        }
    }

    afficher_formulaire($valeurs, $erreurs);
}

function action_retour(int $id): void
{
    $pdo = connecter();

    $requete = $pdo->prepare('SELECT * FROM prets WHERE id = :id');
    $requete->execute([':id' => $id]);
    $pret = $requete->fetch();

    if ($pret === false) {
        erreur(404, 'Prêt introuvable.');
    }
    if ($pret['date_retour_effective'] !== null) {
        erreur(409, 'Ce prêt a déjà été rendu.');
    }

    try {
        $pdo->beginTransaction();

        $maj = $pdo->prepare('UPDATE prets SET date_retour_effective = :date WHERE id = :id AND date_retour_effective IS NULL');
        $maj->execute([':date' => date('Y-m-d'), ':id' => $id]);

        $pdo->prepare("UPDATE equipements SET etat = 'Disponible' WHERE id = :id")
            ->execute([':id' => $pret['equipement_id']]);

        $pdo->commit();
    } catch (PDOException $ex) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        erreur(500, "Une erreur est survenue pendant l'enregistrement du retour.");
    }

    poser_message('Retour enregistré.');
    rediriger('/equipements/' . $pret['equipement_id']);
}
