<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$q = trim($_GET['q'] ?? '');
$requete = $pdo->prepare('SELECT * FROM equipements WHERE designation LIKE :q ORDER BY reference');
$requete->execute([':q' => '%' . $q . '%']);
$equipements = $requete->fetchAll();
$titre = 'Équipements';
$page = 'liste';
require __DIR__ . '/inc/header.php';
?>


    <main class="container my-4">
        <h2>Équipements</h2>
        <form action="liste.php" method="get" class="row g-2 my-3">
            <div class="col-auto">
                <label for="q" class="visually-hidden">Rechercher une désignation</label>
                <input type="search" id="q" name="q" class="form-control"
                    placeholder="Rechercher une désignation" value="<?= e($q) ?>">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary">Rechercher</button>
            </div>
        </form>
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

<?php require __DIR__ . '/inc/footer.php'; ?>
