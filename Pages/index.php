<?php
require_once __DIR__ . '/includes/fonctions.php';

$critiques = requete(select_critiques() . ' ORDER BY c.date_creation DESC, c.id DESC LIMIT 4')->fetchAll();
$moyenne = requete('SELECT AVG(note) FROM critique')->fetchColumn();
$categories = categories();

$page = 'index';
$titre_page = 'Accueil';
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
  <div>
    <h1>Dis ce que tu as vraiment pensé du jeu.</h1>
    <p>Lis les critiques de la communauté, note les jeux auxquels tu as joué et soutiens les avis qui t'ont aidé.</p>
    <form class="search" action="critiques.php" method="get" role="search">
      <input type="search" name="q" placeholder="Rechercher un jeu" aria-label="Rechercher un jeu">
      <button class="btn" type="submit">Rechercher</button>
    </form>
  </div>
  <div class="score" aria-label="Note moyenne">
    <?= $moyenne === null ? '—' : e(number_format((float) $moyenne, 1, ',', ' ')) ?><small>/5</small>
  </div>
</section>

<section>
  <h2>Dernières critiques</h2>
  <div class="grid">
    <?php affiche_cartes($critiques); ?>
  </div>
  <p><a class="btn sec" href="critiques.php">Voir toutes les critiques</a></p>
</section>

<section>
  <h2>Parcourir par catégorie</h2>
  <ul class="categorie_jeu">
    <?php foreach ($categories as $cat): ?>
      <li><a href="<?= e(url('critiques.php', ['categorie' => $cat['nom']])) ?>"><?= e($cat['nom']) ?></a></li>
    <?php endforeach; ?>
  </ul>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
