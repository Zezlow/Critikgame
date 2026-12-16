<form class="form wide" action="<?= $edition ? 'traitement/modifier-critique.php' : 'traitement/ajouter-critique.php' ?>" method="post">
  <?php champ_csrf(); ?>
  <?php if ($edition): ?>
    <input type="hidden" name="id" value="<?= e($c['id']) ?>">
  <?php endif; ?>

  <div class="field">
    <label for="titre">Titre (100 caractères max)</label>
    <input id="titre" name="titre" maxlength="100" required placeholder="Ex. : Hades, une boucle parfaite" value="<?= e($c['titre'] ?? '') ?>">
  </div>

  <div class="field">
    <label for="contenu">Ton avis</label>
    <textarea id="contenu" name="contenu" rows="8" required><?= e($c['contenu'] ?? '') ?></textarea>
  </div>

  <div class="field">
    <fieldset class="choices">
      <legend><strong>Note</strong></legend>
      <?php for ($i = 1; $i <= 5; $i++): ?>
        <label>
          <input type="radio" name="note" value="<?= $i ?>" required<?= (int) ($c['note'] ?? 0) === $i ? ' checked' : '' ?>> <?= $i ?>/5
        </label>
      <?php endfor; ?>
    </fieldset>
  </div>

  <div class="field">
    <fieldset class="choices">
      <legend><strong>Catégories</strong></legend>
      <?php foreach ($categories as $cat): ?>
        <label>
          <input type="checkbox" name="categories[]" value="<?= e($cat['id']) ?>"<?= in_array((int) $cat['id'], $selection, true) ? ' checked' : '' ?>> <?= e($cat['nom']) ?>
        </label>
      <?php endforeach; ?>
    </fieldset>
  </div>

  <button class="btn" type="submit"><?= $edition ? 'Enregistrer les modifications' : 'Publier la critique' ?></button>
  <?php if ($edition): ?>
    <a class="btn sec" href="critique.php?id=<?= e($c['id']) ?>">Annuler</a>
  <?php endif; ?>
</form>
