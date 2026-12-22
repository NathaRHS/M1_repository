<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$equipements = $pdo->query("SELECT etat, COUNT(*) AS nombre FROM equipements GROUP BY etat ORDER BY etat")->fetchAll();

$titre = 'Accueil';
$page = 'index';
require __DIR__ . '/inc/header.php';
?>

<main class="container my-4">
    <h2>Tableau de bord</h2>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>État</th>
                <th>Nombre</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($equipements as $eq) {
                echo '<tr>';
                echo '<td>' . e($eq['etat']) . '</td>';
                echo '<td>' . e($eq['nombre']) . '</td>';
                echo '</tr>';
            } ?>
        </tbody>
    </table>
</main>

<?php require __DIR__ . '/inc/footer.php'; ?>