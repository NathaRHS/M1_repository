<h2>Tableau de bord</h2>
<table class="table table-striped">
    <thead>
        <tr>
            <th>État</th>
            <th>Nombre</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($etats as $ligne): ?> <tr>
                <td>
                    <span class="badge text-bg-<?= classe_etat($ligne['etat']) ?>"><?= e($ligne['etat']) ?></span>
                </td>
                <td><?= e($ligne['nombre']) ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>