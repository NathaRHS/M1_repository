<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();

$equipements = $pdo->query("SELECT * FROM equipements WHERE etat = 'Disponible' ORDER BY reference")->fetchAll();


function dateValide(string $date): bool
{
    $d = DateTime::createFromFormat('Y-m-d', $date);
    return $d !== false && $d->format('Y-m-d') === $date;
}

$erreurs = [];
$emprunteur = '';
$email = '';
$date_sortie = '';
$date_retour = '';
$remarques = '';

$equipement_id = (int) ($_GET['equipement'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $emprunteur = trim($_POST['emprunteur'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $equipement_id = (int) ($_POST['equipement'] ?? 0);
    $date_sortie = trim($_POST['date_sortie'] ?? '');
    $date_retour = trim($_POST['date_retour'] ?? '');
    $remarques = trim($_POST['remarques'] ?? '');

    if ($emprunteur === '') {
        $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
    }

    if ($email === '') {
        $erreurs[] = "L'adresse e-mail est obligatoire.";
    } elseif (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $erreurs[] = "L'adresse e-mail n'est pas valide.";
    }

    if ($date_sortie === '') {
        $erreurs[] = "La date de sortie est obligatoire.";
    } elseif (!dateValide($date_sortie)) {
        $erreurs[] = "La date de sortie n'est pas valide.";
    }

    if ($date_retour === '') {
        $erreurs[] = "La date de retour prévue est obligatoire.";
    } elseif (!dateValide($date_retour)) {
        $erreurs[] = "La date de retour prévue n'est pas valide.";
    }

    
    if (dateValide($date_sortie) && dateValide($date_retour) && $date_retour < $date_sortie) {
        $erreurs[] = "Le retour prévu ne peut pas être antérieur à la date de sortie.";
    }

    
    $verif = $pdo->prepare('SELECT etat FROM equipements WHERE id = :id');
    $verif->execute([':id' => $equipement_id]);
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
            $maj->execute([':id' => $equipement_id]);

            if ($maj->rowCount() !== 1) {
                $pdo->rollBack();
                $erreurs[] = "Cet équipement n'est plus disponible.";
            } else {
                $ajout = $pdo->prepare(
                    'INSERT INTO prets (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
                     VALUES (:equipement_id, :emprunteur, :email, :date_sortie, :date_retour, :remarques)'
                );
                $ajout->execute([
                    ':equipement_id' => $equipement_id,
                    ':emprunteur'    => $emprunteur,
                    ':email'         => $email,
                    ':date_sortie'   => $date_sortie,
                    ':date_retour'   => $date_retour,
                    ':remarques'     => $remarques === '' ? null : $remarques,
                ]);
                $pdo->commit();

                
                header('Location: detail.php?id=' . $equipement_id);
                exit;
            }
        } catch (PDOException $ex) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $erreurs[] = "Une erreur est survenue pendant l'enregistrement.";
        }
    } 
}
?>
<!DOCTYPE html>
<html lang="fr" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link
        href="https:
        rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">

    <title>Nouveau prêt | Prêt de matériel</title>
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
                            <a class="nav-link active" aria-current="page"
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
        <h2>Nouveau prêt</h2>
        <?php if (count($erreurs) > 0): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach ($erreurs as $erreur): ?>
                        <li><?= e($erreur) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="#" method="post">

            <label for="emprunteur" class="form-label">Nom de
                l'emprunteur</label>
            <input type="text" id="emprunteur" class="form-control"
                name="emprunteur" value="<?= e($emprunteur) ?>" required>

            <label for="email" class="form-label">E-mail </label>
            <input type="email" id="email" class="form-control" name="email"
                value="<?= e($email) ?>" required>

            <label for="equipement" class="form-label">Équipement</label>
            <select id="equipement" class="form-select" name="equipement">
                <?php
                foreach ($equipements as $eq) { ?>
                    <option value="<?= (int) $eq['id'] ?>" <?= (int) $eq['id'] === $equipement_id ? 'selected' : '' ?>><?= e($eq['designation']) ?></option>
                <?php } ?>
            </select>

            <div class="row">
                <div class="col-md-6">
                    <label for="date_sortie" class="form-label">Date de sortie</label>
                    <input type="date" id="date_sortie" class="form-control"
                        name="date_sortie" value="<?= e($date_sortie) ?>" required>
                </div>
                <div class="col-md-6">
                    <label for="date_retour" class="form-label">Retour prévu</label>
                    <input type="date" id="date_retour" class="form-control"
                        name="date_retour" value="<?= e($date_retour) ?>" required>
                </div>
            </div>

            <label for="remarques" class="form-label">Remarques</label>
            <textarea id="remarques" class="form-control" name="remarques"
                rows="3"><?= e($remarques) ?></textarea>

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