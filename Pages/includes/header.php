<?php
$liens = [
    'index' => 'Accueil',
    'critiques' => 'Critiques',
    'nouvelle-critique' => 'Écrire une critique',
    'profil' => 'Mon profil',
];
if (admin()) {
    $liens['admin'] = 'Administration';
}
if (!utilisateur()) {
    $liens['connexion'] = 'Connexion';
}
?>
<!DOCTYPE html>
<html lang="fr" class="page-<?= e($page) ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titre_page) ?> - Critikgame</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <header class="top">
    <div class="wrap">
      <a class="logo" href="index.php">Critikgame</a>
      <nav aria-label="Navigation principale">
        <?php foreach ($liens as $fichier => $label): ?>
          <a href="<?= e($fichier) ?>.php"<?= $page === $fichier ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
        <?php endforeach; ?>
      </nav>
    </div>
  </header>
  <main>
    <div class="wrap">
      <?php if (isset($_SESSION['flash'])): ?>
        <?php $flash = $_SESSION['flash']; unset($_SESSION['flash']); ?>
        <p class="notice<?= $flash['error'] ? ' err' : '' ?>" role="status"><?= e($flash['message']) ?></p>
      <?php endif; ?>
