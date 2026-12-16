<?php
require_once __DIR__ . '/includes/fonctions.php';

$q = texte($_GET, 'q');
$categorie = texte($_GET, 'categorie');
$tri = texte($_GET, 'tri');

$tris = [
    'recent' => 'c.date_creation DESC, c.id DESC',
    'note' => 'c.note DESC, c.date_creation DESC, c.id DESC',
    'likes' => 'likes DESC, c.date_creation DESC, c.id DESC',
];
if (!isset($tris[$tri])) {
    $tri = 'recent';
}

// Filtres de recherche
$conditions = [];
$params = [];
if ($q !== '') {
    $conditions[] = '(c.titre LIKE ? OR c.contenu LIKE ? OR u.pseudo LIKE ?)';
    $params = array_fill(0, 3, '%' . $q . '%');
}
if ($categorie !== '') {
    $conditions[] = 'EXISTS (SELECT 1 FROM critique_categorie cc JOIN categorie ca ON ca.id = cc.id_categorie WHERE cc.id_critique = c.id AND ca.nom = ?)';
    $params[] = $categorie;
}
$where = $conditions ? ' WHERE ' . implode(' AND ', $conditions) : '';

// Pagination
$total = (int) requete('SELECT COUNT(*) FROM critique c JOIN `user` u ON u.id = c.id_user' . $where, $params)->fetchColumn();
$limite = 8;
$nb_pages = max(1, (int) ceil($total / $limite));
$numero = min($nb_pages, max(1, entier($_GET, 'page')));

$critiques = requete(
    select_critiques() . $where . ' ORDER BY ' . $tris[$tri] . ' LIMIT ? OFFSET ?',
    array_merge($params, [$limite, ($numero - 1) * $limite])
)->fetchAll();
$categories = categories();
$filtres = ['q' => $q, 'categorie' => $categorie, 'tri' => $tri];

$page = 'critiques';
$titre_page = 'Critiques';
require __DIR__ . '/includes/header.php';
?>
<h1>Toutes les critiques</h1>

<form class="bar" action="critiques.php" method="get" data-server-filter>
  <div class="filter-search">
    <label for="barre_recherche">Jeu ou mot-clé</label>
    <input id="barre_recherche" type="search" name="q" value="<?= e($q) ?>">
  </div>
  <div class="filter-option">
    <label for="liste_categories">Catégorie</label>
    <select id="liste_categories" name="categorie">
      <option value="">Toutes</option>
      <?php foreach ($categories as $cat): ?>
        <option value="<?= e($cat['nom']) ?>"<?= $categorie === $cat['nom'] ? ' selected' : '' ?>><?= e($cat['nom']) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="filter-option">
    <label for="tri">Trier par</label>
    <select id="tri" name="tri">
      <?php foreach (['recent' => 'Plus récentes', 'note' => 'Meilleures notes', 'likes' => 'Plus likées'] as $val => $label): ?>
        <option value="<?= e($val) ?>"<?= $tri === $val ? ' selected' : '' ?>><?= e($label) ?></option>
      <?php endforeach; ?>
    </select>
  </div>
  <button class="btn" type="submit">Filtrer</button>
</form>

<div id="resultats" aria-live="polite">
  <p class="hint"><?= $total ?> critique(s)</p>
  <div class="grid">
    <?php affiche_cartes($critiques); ?>
  </div>
  <p class="tabs">
    <?php if ($numero > 1): ?>
      <a href="<?= e(url('critiques.php', $filtres + ['page' => $numero - 1])) ?>">Page précédente</a>
    <?php endif; ?>
    <?php for ($i = max(1, $numero - 3); $i <= min($nb_pages, $numero + 3); $i++): ?>
      <a href="<?= e(url('critiques.php', $filtres + ['page' => $i])) ?>"<?= $i === $numero ? ' aria-current="page"' : '' ?>><?= $i ?></a>
    <?php endfor; ?>
    <?php if ($numero < $nb_pages): ?>
      <a href="<?= e(url('critiques.php', $filtres + ['page' => $numero + 1])) ?>">Page suivante</a>
    <?php endif; ?>
  </p>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
