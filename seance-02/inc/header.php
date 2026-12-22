<?php
// Variables attendues, à définir dans la page AVANT d'inclure ce fichier :
//   $titre : titre de l'onglet
//   $page  : 'liste', 'formulaire' ou 'detail' (pour le lien actif)
$titre = $titre ?? 'Prêt de matériel';
$page = $page ?? '';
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

    <title><?= e($titre) ?> | Prêt de matériel</title>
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
                            <a class="nav-link<?= $page === 'liste' ? ' active' : '' ?>"
                                <?= $page === 'liste' ? 'aria-current="page"' : '' ?>
                                href="liste.php">Équipements</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link<?= $page === 'formulaire' ? ' active' : '' ?>"
                                <?= $page === 'formulaire' ? 'aria-current="page"' : '' ?>
                                href="formulaire.php">Nouveau prêt</a>
                        </li>
                    </ul>
                    <button id="btn-theme" type="button"
                        class="btn btn-outline-secondary">Thème</button>
                </div>
            </div>
        </nav>
    </header>
