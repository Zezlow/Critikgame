<?php
require_once __DIR__ . '/includes/fonctions.php';

$c = critique(entier($_GET, 'id'));
if (!$c) {
    introuvable();
}

$cats = categories_critique((int) $c['id']);
$user = utilisateur();
$liked = $user && requete('SELECT 1 FROM `like` WHERE id_user = ? AND id_critique = ?', [(int) $user['id'], (int) $c['id']])->fetchColumn();

$page = 'critique';
$titre_page = $c['titre'];
require __DIR__ . '/includes/header.php';
?>
<article class="article">
  <div class="head">
    <div class="score big" aria-label="Note : <?= e($c['note']) ?> sur 5"><?= e($c['note']) ?><small>/5</small></div>
    <div>
      <h1><?= e($c['titre']) ?></h1>
      <ul class="categorie_jeu">
        <?php foreach ($cats as $cat): ?>
          <li><a href="<?= e(url('critiques.php', ['categorie' => $cat['nom']])) ?>"><?= e($cat['nom']) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>

  <p class="meta">
    Par <a href="profil.php?id=<?= e($c['id_user']) ?>"><?= e($c['pseudo']) ?></a>
    · <?= e(date_fr($c['date_creation'])) ?>
    · <?= e($c['likes']) ?> likes
  </p>

  <div class="body">
    <p><?= nl2br(e($c['contenu'])) ?></p>
  </div>

  <div class="actions">
    <?php if ($user): ?>
      <form class="inline" action="traitement/like.php" method="post">
        <?php champ_csrf(); ?>
        <input type="hidden" name="id" value="<?= e($c['id']) ?>">
        <input type="hidden" name="action" value="<?= $liked ? 'retirer' : 'ajouter' ?>">
        <button class="btn" type="submit"><?= $liked ? 'Retirer mon like' : 'Liker' ?></button>
      </form>
    <?php else: ?>
      <a class="btn" href="connexion.php">Se connecter pour liker</a>
    <?php endif; ?>

    <?php if (modifier_autorise($c)): ?>
      <a class="btn sec" href="modifier-critique.php?id=<?= e($c['id']) ?>">Modifier</a>
    <?php endif; ?>

    <?php if (modifier_autorise($c) || admin()): ?>
      <form class="inline" action="traitement/supprimer-critique.php" method="post" onsubmit="return confirm('Supprimer définitivement cette critique ?')">
        <?php champ_csrf(); ?>
        <input type="hidden" name="id" value="<?= e($c['id']) ?>">
        <button class="btn danger" type="submit">Supprimer</button>
      </form>
    <?php endif; ?>

    <a class="btn sec" href="critiques.php">Retour aux critiques</a>
  </div>
</article>
<?php require __DIR__ . '/includes/footer.php'; ?>
