<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
?>
<!-- ... en-tête et navigation de la séance 1 ... -->

<!DOCTYPE html>
<html lang="fr" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">

    <title>Équipements | Prêt de matériel</title>
</head>





<body>
    <header>
        <h1>Prêt de matériel</h1>
        <nav class="navbar navbar-expand-lg bg-body-tertiary">
            <div class="container-fluid">
                <a class="navbar-brand" href="index.php">Prêt de matériel</a>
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
                            <a class="nav-link active" aria-current="page"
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
        <h2>Équipements</h2>
        <?php
        if (count($equipements) == 0) {
            echo " Aucun équipement ";
        } else {

        ?>

            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>Référence</th>
                        <th>Désignation</th>
                        <th>État</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($equipements as $eq): ?>
                        <?php
                        if ($eq['etat'] === 'Disponible') {
                            $couleur = 'success';
                        } elseif ($eq['etat'] === 'Prêté') {
                            $couleur = 'warning';
                        } elseif ($eq['etat'] === 'En panne') {
                            $couleur = 'danger';
                        } else {
                            $couleur = 'secondary';
                        }
                        ?>
                        <tr>
                            <td><?= e($eq['reference']) ?></td>
                            <td><?= e($eq['designation']) ?></td>
                            <td><span class="badge text-bg-<?= $couleur ?>"><?= e($eq['etat']) ?></span></td>
                            <td><a class="btn btn-sm btn-outline-primary" href="detail.php?id=<?= (int) $eq['id'] ?>">Voir</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php } ?>
    </main>

    <footer class="text-body-secondary text-center border-top py-3">
        <p>© 2026 ITUniversity</p>
    </footer>

    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const bouton = document.getElementById("btn-theme");
        const html = document.documentElement;

        bouton.addEventListener("click", function() {
            if (html.getAttribute("data-bs-theme") === "dark") {
                html.setAttribute("data-bs-theme", "light");
            } else {
                html.setAttribute("data-bs-theme", "dark");
            }
        });
    </script>
</body>

</html>