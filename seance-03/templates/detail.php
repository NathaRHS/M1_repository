<a href="<?= url('/equipements') ?>">← Retour à la liste</a>

<div class="card my-3">
    <div class="card-body">
        <h2 class="card-title h4">
            <?= e($equipement['reference']) ?> · <?= e($equipement['designation']) ?>
            <span class="badge text-bg-<?= classe_etat($equipement['etat']) ?>"><?= e($equipement['etat']) ?></span>
        </h2>
        <?php if ($equipement['etat'] === 'Disponible'): ?>
            <a href="<?= url('/prets/nouveau') ?>?equipement=<?= (int) $equipement['id'] ?>"
                class="btn btn-primary">Emprunter</a>
        <?php endif; ?>
    </div>
</div>

<h2 class="h4">Historique des prêts</h2>
<?php if (count($prets) === 0): ?>
    <p class="text-body-secondary">Aucun prêt enregistré pour cet équipement.</p>
<?php else: ?>
    <ul class="list-group">
        <?php foreach ($prets as $pret): ?>
            <li class="list-group-item">
                <?= e($pret['emprunteur']) ?> ·
                <?= date('d/m/Y', strtotime($pret['date_sortie'])) ?>
                → <?= date('d/m/Y', strtotime($pret['date_retour_prevue'])) ?>
                <?php if ($pret['date_retour_effective'] !== null): ?>
                    <span class="badge text-bg-success">Retourné le <?= date('d/m/Y', strtotime($pret['date_retour_effective'])) ?></span>
                <?php else: ?>
                    <span class="badge text-bg-warning">En cours</span>
                    <form action="<?= url('/prets/' . (int) $pret['id'] . '/retour') ?>" method="post" class="d-inline">
                        <button type="submit" class="btn btn-sm btn-outline-success">Enregistrer le retour</button>
                    </form>
                <?php endif; ?>
                <?php if ($pret['remarques'] !== null): ?>
                    <div class="small text-body-secondary"><?= e($pret['remarques']) ?></div>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
