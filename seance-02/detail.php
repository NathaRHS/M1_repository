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
                    <a class="navbar-brand" href="index.html">Prêt de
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
                                    href="liste.html">Équipements</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link"
                                    href="formulaire.html">Nouveau prêt</a>
                            </li>
                        </ul>
                        <button id="btn-theme" type="button"
                            class="btn btn-outline-secondary">Thème</button>
                    </div>
                </div>
            </nav>
        </header>

        <main class="container my-4">
            <a href="liste.html">← Retour à la liste</a>
            <div class="card my-3">
                <div class="card-body">
                    <h2 class="card-title h4">
                        VP-001 · Vidéoprojecteur
                        <span class="badge text-bg-success">Disponible</span>
                    </h2>
                    <p class="card-text">Salle B12 · acheté en 2023</p>
                    <a href="formulaire.html"
                        class="btn btn-primary">Emprunter</a>
                </div>
            </div>

            <section>
                <h2 class="h4">Historique des prêts</h2>
                <ul class="list-group">
                    <li class="list-group-item">Rakoto · 12/11 → 14/11</li>
                    <li class="list-group-item">Rasoa · 03/11 → 05/11</li>
                </ul>
            </section>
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
