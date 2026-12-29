<?php $chemin = chemin_courant(); ?>
<!DOCTYPE html>
<html lang="fr" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title><?= e($titre) ?> | <?= e(NOM_APPLICATION) ?></title>
</head>
<body>
    <header>
        <nav class="navbar navbar-expand-lg bg-body-tertiary">
            <div class="container-fluid">
                <a class="navbar-brand" href="<?= url('/') ?>"><?= e(NOM_APPLICATION) ?></a>
                <button class="navbar-toggler" type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarSupportedContent"
                    aria-controls="navbarSupportedContent"
                    aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link<?= str_starts_with($chemin, '/equipements') ? ' active' : '' ?>"
                               href="<?= url('/equipements') ?>">Équipements</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link<?= $chemin === '/prets/nouveau' ? ' active' : '' ?>"
                               href="<?= url('/prets/nouveau') ?>">Nouveau prêt</a>
                        </li>
                    </ul>
                    <button id="btn-theme" type="button"
                        class="btn btn-outline-secondary">Thème</button>
                </div>
            </div>
        </nav>
    </header>

    <main class="container my-4">
        <?php if ($message = lire_message()): ?>
            <div class="alert alert-success"><?= e($message) ?></div>
        <?php endif; ?>
        <?= $contenu ?>
    </main>

    <footer class="text-body-secondary text-center border-top py-3">
        <p>© 2026 ITUniversity</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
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
