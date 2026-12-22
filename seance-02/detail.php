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

// Identifiant invalide ou équipement inexistant : code HTTP 404
if ($equipement === false) {
    http_response_code(404);
} else {
    // Historique des prêts de cet équipement, le plus récent en premier
    $requete = $pdo->prepare('SELECT * FROM prets WHERE equipement_id = :id ORDER BY date_sortie DESC, id DESC');
    $requete->execute([':id' => $id]);
    $prets = $requete->fetchAll();

    // Couleur de la pastille selon l'état
    if ($equipement['etat'] === 'Disponible') {
        $couleur = 'success';
    } elseif ($equipement['etat'] === 'Prêté') {
        $couleur = 'warning';
    } elseif ($equipement['etat'] === 'En panne') {
        $couleur = 'danger';
    }
}

?>

<!DOCTYPE html>
<html lang="fr" data-bs-theme="dark">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
            rel="stylesheet">
        <link href="css/style.css" rel="stylesheet">

        <title>Détail | Prêt de matériel</title>
    </head>
    <body>
        <header>
            <h1>Prêt de matériel</h1>
            <nav class="navbar navbar-expand-lg bg-body-tertiary">
                <div class="container-fluid">
                    <a class="navbar-brand" href="index.php">Prêt de
                        matériel</a>
                    <button class="navbar-toggler" type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#navbarSupportedContent"
                        aria-controls="navbarSupportedContent"
                        aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse"
                        id="navbarSupportedContent">
                        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                            <li class="nav-item">
                                <a class="nav-link"
                                    href="liste.php">Équipements</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link"
                                    href="formulaire.php">Nouveau prêt</a>
                            </li>
                        </ul>
                        <button id="btn-theme" type="button"
                            class="btn btn-outline-secondary">Thème</button>
                    </div>
                </div>
            </nav>
        </header>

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

        <footer class="text-body-secondary text-center border-top py-3">
            <p>© 2026 ITUniversity</p>
        </footer>

        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        <script>
            const bouton = document.getElementById("btn-theme");
            const html = document.documentElement;

            bouton.addEventListener("click", function () {
                if (html.getAttribute("data-bs-theme") === "dark") {
                    html.setAttribute("data-bs-theme", "light");
                } else {
                    html.setAttribute("data-bs-theme", "dark");
                }
            });
        </script>
    </body>
</html>
