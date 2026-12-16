<?php
require_once __DIR__ . '/../includes/fonctions.php';

post_requis();
admin_requis();

// Les administrateurs (role = 2) ne peuvent pas être supprimés.
$stmt = requete('DELETE FROM `user` WHERE id = ? AND role <> 2', [entier($_POST, 'id')]);
if (!$stmt->rowCount()) {
    erreur('Utilisateur introuvable ou protégé (administrateur).', 'admin.php');
}

flash('Utilisateur supprimé avec ses critiques et ses likes.');
redirect('admin.php');
