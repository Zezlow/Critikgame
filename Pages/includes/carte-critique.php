<article class="card carte_critique">
  <div class="head">
    <div class="score" aria-label="Note : <?= e($critique['note']) ?> sur 5"><?= e($critique['note']) ?><small>/5</small></div>
    <div>
      <h3><a href="critique.php?id=<?= e($critique['id']) ?>"><?= e($critique['titre']) ?></a></h3>
      <ul class="categorie_jeu">
        <?php foreach (categories_critique((int) $critique['id']) as $cat): ?>
          <li><a href="<?= e(url('critiques.php', ['categorie' => $cat['nom']])) ?>"><?= e($cat['nom']) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
  <p><?= e($critique['contenu']) ?></p>
  <div class="meta">
    <span>Par <a href="profil.php?id=<?= e($critique['id_user']) ?>"><?= e($critique['pseudo']) ?></a></span>
    <span><?= e(date_fr($critique['date_creation'])) ?></span>
    <span><?= e($critique['likes']) ?> likes</span>
  </div>
  <?php if (modifier_autorise($critique)): ?>
    <p><a class="btn sec sm" href="modifier-critique.php?id=<?= e($critique['id']) ?>">Modifier</a></p>
  <?php endif; ?>
</article>
