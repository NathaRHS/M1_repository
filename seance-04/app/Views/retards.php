<h2>Prêts en retard</h2>

<?php if (count($prets) === 0): ?>
    <p>Aucun prêt en retard.</p>
<?php else: ?>
    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th>Équipement</th>
                <th>Emprunteur</th>
                <th>E-mail</th>
                <th>Sortie</th>
                <th>Retour prévu</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($prets as $pret): ?>
                <tr>
                    <td><?= e($pret['reference']) ?> · <?= e($pret['designation']) ?></td>
                    <td><?= e($pret['emprunteur']) ?></td>
                    <td><?= e($pret['email']) ?></td>
                    <td><?= e($pret['date_sortie']) ?></td>
                    <td><?= e($pret['date_retour_prevue']) ?></td>
                    <td><a class="btn btn-sm btn-outline-primary" href="<?= url('/equipements/' . (int) $pret['equipement_id']) ?>">Voir</a></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
