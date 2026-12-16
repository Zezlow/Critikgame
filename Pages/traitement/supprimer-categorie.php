<?php
require_once __DIR__ . '/../includes/fonctions.php';

post_requis();
admin_requis();

$stmt = requete('DELETE FROM categorie WHERE id = ?', [entier($_POST, 'id')]);
if (!$stmt->rowCount()) {
    erreur('Catégorie introuvable.', 'admin.php');
}

flash('Catégorie supprimée.');
redirect('admin.php');
