<?php
require_once __DIR__ . '/../includes/fonctions.php';

post_requis();
connexion_requise();
$id = entier($_POST, 'id');

$c = critique($id);
if (!$c) {
    redirect('404.php');
}
if (!modifier_autorise($c) && !admin()) {
    interdit();
}

requete('DELETE FROM critique WHERE id = ?', [$id]);

flash('Critique supprimée.');
redirect(admin() ? 'admin.php' : 'profil.php');
