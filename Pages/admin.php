<?php
require_once __DIR__ . '/includes/fonctions.php';

admin_requis();

$categories = categories();
$users = requete('SELECT id, pseudo, email, role FROM `user` ORDER BY id')->fetchAll();
$critiques = requete(select_critiques() . ' ORDER BY c.id DESC')->fetchAll();

function bouton_supprimer(string $type, int $id): void
{
    ?>
    <form class="inline" action="traitement/supprimer-<?= e($type) ?>.php" method="post" onsubmit="return confirm('Confirmer la suppression définitive ?')">
      <?php champ_csrf(); ?>
      <input type="hidden" name="id" value="<?= $id ?>">
      <button class="btn danger sm" type="submit">Supprimer</button>
    </form>
    <?php
}

$page = 'admin';
$titre_page = 'Administration';
require __DIR__ . '/includes/header.php';
?>
<h1>Administration</h1>

<section>
  <h2>Catégories</h2>
  <form class="bar" action="traitement/ajouter-categorie.php" method="post">
    <?php champ_csrf(); ?>
    <div class="admin-category-field">
      <label for="nom">Nouvelle catégorie</label>
      <input id="nom" name="nom" maxlength="50" required>
    </div>
    <button class="btn" type="submit">Ajouter</button>
  </form>
  <div class="tablewrap">
    <table>
      <thead>
        <tr><th>ID</th><th>Nom</th><th>Actions</th></tr>
      </thead>
      <tbody>
        <?php foreach ($categories as $cat): ?>
          <tr>
            <td><?= e($cat['id']) ?></td>
            <td><?= e($cat['nom']) ?></td>
            <td><?php bouton_supprimer('categorie', (int) $cat['id']); ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>

<section>
  <h2>Utilisateurs</h2>
  <div class="tablewrap">
    <table>
      <thead>
        <tr><th>ID</th><th>Pseudo</th><th>Email</th><th>Rôle</th><th>Actions</th></tr>
      </thead>
      <tbody>
        <?php foreach ($users as $u): ?>
          <tr>
            <td><?= e($u['id']) ?></td>
            <td><a href="profil.php?id=<?= e($u['id']) ?>"><?= e($u['pseudo']) ?></a></td>
            <td><?= e($u['email']) ?></td>
            <td><?= (int) $u['role'] === 2 ? 'Admin' : 'Membre' ?></td>
            <td>
              <?php if ((int) $u['role'] !== 2): ?>
                <?php bouton_supprimer('user', (int) $u['id']); ?>
              <?php else: ?>
                –
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>

<section>
  <h2>Critiques</h2>
  <div class="tablewrap">
    <table>
      <thead>
        <tr><th>ID</th><th>Titre</th><th>Auteur</th><th>Note</th><th>Actions</th></tr>
      </thead>
      <tbody>
        <?php foreach ($critiques as $c): ?>
          <tr>
            <td><?= e($c['id']) ?></td>
            <td><a href="critique.php?id=<?= e($c['id']) ?>"><?= e($c['titre']) ?></a></td>
            <td><?= e($c['pseudo']) ?></td>
            <td><?= e($c['note']) ?>/5</td>
            <td><?php bouton_supprimer('critique', (int) $c['id']); ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
