<?php
require_once __DIR__ . '/includes/fonctions.php';

$me = utilisateur();
// Sans id dans l'URL, on affiche le profil de l'utilisateur connecté.
$id = array_key_exists('id', $_GET) ? entier($_GET, 'id') : (int) connexion_requise()['id'];

$profil = requete('SELECT id, pseudo, email FROM `user` WHERE id = ?', [$id])->fetch();
if (!$profil) {
    introuvable();
}

$perso = $me && (int) $me['id'] === $id;
$critiques = requete(select_critiques() . ' WHERE c.id_user = ? ORDER BY c.date_creation DESC, c.id DESC', [$id])->fetchAll();
$likes = array_sum(array_column($critiques, 'likes'));
$aimees = $perso
    ? requete(select_critiques() . ' WHERE EXISTS (SELECT 1 FROM `like` l WHERE l.id_critique = c.id AND l.id_user = ?) ORDER BY c.date_creation DESC, c.id DESC', [$id])->fetchAll()
    : [];

$page = 'profil';
$titre_page = $perso ? 'Mon profil' : $profil['pseudo'];
require __DIR__ . '/includes/header.php';
?>
<h1><?= e($profil['pseudo']) ?></h1>
<p class="meta">
  <?php if ($perso): ?>
    <span><?= e($profil['email']) ?></span>
  <?php endif; ?>
  <span><?= count($critiques) ?> critiques</span>
  <span><?= e($likes) ?> likes reçus</span>
</p>

<section>
  <h2><?= $perso ? 'Mes critiques' : 'Ses critiques' ?></h2>
  <div class="grid">
    <?php affiche_cartes($critiques); ?>
  </div>
</section>

<?php if ($perso): ?>
  <section>
    <h2>Critiques que j'ai likées</h2>
    <div class="grid">
      <?php affiche_cartes($aimees); ?>
    </div>
  </section>
  <form class="inline" action="traitement/deconnexion.php" method="post">
    <?php champ_csrf(); ?>
    <button class="btn danger" type="submit">Se déconnecter</button>
  </form>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
