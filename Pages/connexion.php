<?php
require_once __DIR__ . '/includes/fonctions.php';

if (utilisateur()) {
    redirect('profil.php');
}

$page = 'connexion';
$titre_page = 'Connexion';
require __DIR__ . '/includes/header.php';
?>
<h1>Connexion</h1>
<form class="form" action="traitement/connexion.php" method="post">
  <?php champ_csrf(); ?>
  <div class="field">
    <label for="email">Email</label>
    <input id="email" type="email" name="email" autocomplete="email" required>
  </div>
  <div class="field">
    <label for="mdp">Mot de passe</label>
    <input id="mdp" type="password" name="password" autocomplete="current-password" required>
  </div>
  <button class="btn" type="submit">Se connecter</button>
  <p class="hint">Pas encore de compte ? <a href="inscription.php">Créer un compte</a></p>
</form>
<?php require __DIR__ . '/includes/footer.php'; ?>
