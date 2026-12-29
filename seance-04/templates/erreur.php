<div class="alert alert-danger">
    <h2 class="h4">Erreur <?= $code ?></h2>
    <p><?= e($message) ?></p>
</div>
<a href="<?= url('/equipements') ?>">← Retour à la liste</a>