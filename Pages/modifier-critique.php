<?php
require_once __DIR__ . '/includes/fonctions.php';

connexion_requise();

$c = critique(entier($_GET, 'id'));
if (!$c) {
    introuvable();
}
if (!modifier_autorise($c)) {
    interdit();
}

$edition = true;
$categories = categories();
$selection = array_map('intval', array_column(categories_critique((int) $c['id']), 'id'));

$page = 'modifier-critique';
$titre_page = 'Modifier une critique';
require __DIR__ . '/includes/header.php';
?>
<h1>Modifier ma critique</h1>
<?php require __DIR__ . '/includes/formulaire-critique.php'; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
