<?php
require_once __DIR__ . '/includes/fonctions.php';

if (utilisateur()) {
    redirect('profil.php');
}

$page = 'inscription';
$titre_page = 'Inscription';
require __DIR__ . '/includes/header.php';
?>
<h1>Créer un compte</h1>
<form class="form" action="traitement/inscription.php" method="post">
  <?php champ_csrf(); ?>
  <div class="field">
    <label for="pseudo">Pseudo</label>
    <input id="pseudo" name="pseudo" maxlength="50" required>
    <p class="hint">50 caractères max. Il doit être unique.</p>
  </div>
  <div class="field">
    <label for="email">Email</label>
    <input id="email" type="email" name="email" maxlength="255" autocomplete="email" required>
  </div>
  <div class="field">
    <label for="mdp">Mot de passe</label>
    <input id="mdp" type="password" name="password" minlength="8" autocomplete="new-password" required>
    <p class="hint">8 caractères minimum.</p>
  </div>
  <button class="btn" type="submit">Créer mon compte</button>
  <p class="hint">Déjà inscrit ? <a href="connexion.php">Se connecter</a></p>
</form>
<?php require __DIR__ . '/includes/footer.php'; ?>
