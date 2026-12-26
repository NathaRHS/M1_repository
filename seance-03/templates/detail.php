<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$id = (int) ($_GET['id'] ?? 0);
$equipement = false;
$prets = [];
$couleur = 'secondary';

if ($id > 0) {
    $requete = $pdo->prepare('SELECT * FROM equipements WHERE id = :id');
    $requete->execute([':id' => $id]);
    $equipement = $requete->fetch();
}


if ($equipement === false) {
    http_response_code(404);
} else {
    
    $requete = $pdo->prepare('SELECT * FROM prets WHERE equipement_id = :id ORDER BY date_sortie DESC, id DESC');
    $requete->execute([':id' => $id]);
    $prets = $requete->fetchAll();

    
    if ($equipement['etat'] === 'Disponible') {
        $couleur = 'success';
    } elseif ($equipement['etat'] === 'Prêté') {
        $couleur = 'warning';
    } elseif ($equipement['etat'] === 'En panne') {
        $couleur = 'danger';
    }
}

$titre = $equipement === false ? 'Équipement introuvable' : 'Détail ' . $equipement['reference'];
$page = 'detail';
require __DIR__ . '/inc/header.php';
?>

        <main class="container my-4">
            <a href="liste.php">← Retour à la liste</a>
            <?php if ($equipement === false): ?>
                <div class="alert alert-danger my-3">
                    Équipement introuvable : l'identifiant demandé est invalide ou n'existe pas.
                </div>
            <?php else: ?>
            <div class="card my-3">
                <div class="card-body">
                    <h2 class="card-title h4">
                      <?= e($equipement['reference']) ?> · <?= e($equipement['designation']) ?>
                        <span class="badge text-bg-<?= $couleur ?>"><?= e($equipement['etat']) ?></span>
                    </h2>
                    <?php if ($equipement['etat'] === 'Disponible'): ?>
                        <a href="formulaire.php?equipement=<?= (int) $equipement['id'] ?>"
                            class="btn btn-primary">Emprunter</a>
                    <?php endif; ?>
                </div>
            </div>

            <section>
                <h2 class="h4">Historique des prêts</h2>
                <?php if (count($prets) === 0): ?>
                    <p class="text-body-secondary">Aucun prêt enregistré pour cet équipement.</p>
                <?php else: ?>
                    <ul class="list-group">
                        <?php foreach ($prets as $pret): ?>
                            <li class="list-group-item">
                                <?= e($pret['emprunteur']) ?> ·
                                <?= date('d/m/Y', strtotime($pret['date_sortie'])) ?>
                                → <?= date('d/m/Y', strtotime($pret['date_retour_prevue'])) ?>
                                <?php if ($pret['date_retour_effective'] !== null): ?>
                                    <span class="badge text-bg-success">Retourné le <?= date('d/m/Y', strtotime($pret['date_retour_effective'])) ?></span>
                                <?php else: ?>
                                    <span class="badge text-bg-warning">En cours</span>
                                <?php endif; ?>
                                <?php if ($pret['remarques'] !== null): ?>
                                    <div class="small text-body-secondary"><?= e($pret['remarques']) ?></div>
                                <?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </section>
            <?php endif; ?>
        </main>

<?php require __DIR__ . '/inc/footer.php'; ?>

