<!DOCTYPE html>
<html lang="fr" data-bs-theme="dark">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
            rel="stylesheet">
        <link href="css/style.css" rel="stylesheet">

        <title>Nouveau prêt | Prêt de matériel</title>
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
                                <a class="nav-link active" aria-current="page"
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
            <h2>Nouveau prêt</h2>
            <form action="#" method="post">

                <label for="emprunteur" class="form-label">Nom de
                    l'emprunteur</label>
                <input type="text" id="emprunteur" class="form-control"
                    name="emprunteur" required>

                <label for="email" class="form-label">E-mail </label>
                <input type="email" id="email" class="form-control" name="email"
                    required>

                <label for="equipement" class="form-label">Équipement</label>
                <select id="equipement" class="form-select" name="equipement">
                    <option value="VP-001">Vidéoprojecteur</option>
                    <option value="PC-002">Ordinateur portable</option>
                    <option value="CA-003">Caméra</option>
                    <option value="MI-004">Microphone</option>
                </select>

                <div class="row">
                    <div class="col-md-6">
                        <label for="date_sortie" class="form-label">Date de sortie</label>
                        <input type="date" id="date_sortie" class="form-control"
                            name="date_sortie" required>
                    </div>
                    <div class="col-md-6">
                        <label for="date_retour" class="form-label">Retour prévu</label>
                        <input type="date" id="date_retour" class="form-control"
                            name="date_retour" required>
                    </div>
                </div>

                <label for="remarques" class="form-label">Remarques</label>
                <textarea id="remarques" class="form-control" name="remarques"
                    rows="3"></textarea>

                <button class="btn btn-primary my-4" type="submit">Enregistrer le prêt</button>
            </form>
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
