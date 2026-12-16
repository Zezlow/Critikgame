<?php
require_once __DIR__ . '/includes/fonctions.php';

http_response_code(404);

$page = '404';
$titre_page = 'Page introuvable';
require __DIR__ . '/includes/header.php';
?>
<h1>Cette page n'existe pas</h1>
<p>Le lien est peut-être incorrect, ou la critique a été supprimée.</p>
<p><a class="btn" href="index.php">Retour à l'accueil</a></p>
<?php require __DIR__ . '/includes/footer.php'; ?>
