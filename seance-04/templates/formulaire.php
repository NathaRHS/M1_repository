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

<form action="<?= url('/prets/nouveau') ?>" method="post">

    <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
    <input type="text" id="emprunteur" class="form-control"
        name="emprunteur" value="<?= e($valeurs['emprunteur']) ?>" required>

    <label for="email" class="form-label">E-mail</label>
    <input type="email" id="email" class="form-control" name="email"
        value="<?= e($valeurs['email']) ?>" required>

    <label for="equipement" class="form-label">Équipement</label>
    <select id="equipement" class="form-select" name="equipement">
        <?php foreach ($equipements as $eq): ?>
            <option value="<?= (int) $eq['id'] ?>" <?= (int) $eq['id'] === $valeurs['equipement'] ? 'selected' : '' ?>><?= e($eq['designation']) ?></option>
        <?php endforeach; ?>
    </select>

    <div class="row">
        <div class="col-md-6">
            <label for="date_sortie" class="form-label">Date de sortie</label>
            <input type="date" id="date_sortie" class="form-control"
                name="date_sortie" value="<?= e($valeurs['date_sortie']) ?>" required>
        </div>
        <div class="col-md-6">
            <label for="date_retour" class="form-label">Retour prévu</label>
            <input type="date" id="date_retour" class="form-control"
                name="date_retour" value="<?= e($valeurs['date_retour']) ?>" required>
        </div>
    </div>

    <label for="remarques" class="form-label">Remarques</label>
    <textarea id="remarques" class="form-control" name="remarques"
        rows="3"><?= e($valeurs['remarques']) ?></textarea>

    <button class="btn btn-primary my-4" type="submit">Enregistrer le prêt</button>
</form>
