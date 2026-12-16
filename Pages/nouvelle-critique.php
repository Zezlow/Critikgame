<?php
require_once __DIR__ . '/includes/fonctions.php';

connexion_requise();

$edition = false;
$c = [];
$selection = [];
$categories = categories();

$page = 'nouvelle-critique';
$titre_page = 'Écrire une critique';
require __DIR__ . '/includes/header.php';
?>
<h1>Écrire une critique</h1>
<?php require __DIR__ . '/includes/formulaire-critique.php'; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
