<?php
require_once __DIR__ . '/../includes/fonctions.php';

post_requis();
$user = connexion_requise();
$id = entier($_POST, 'id');

if (!critique($id)) {
    redirect('404.php');
}

$action = texte($_POST, 'action');
if ($action === 'retirer') {
    requete('DELETE FROM `like` WHERE id_user = ? AND id_critique = ?', [(int) $user['id'], $id]);
} elseif ($action === 'ajouter') {
    requete('INSERT INTO `like` (id_user, id_critique) VALUES (?, ?) ON DUPLICATE KEY UPDATE id_user = id_user', [(int) $user['id'], $id]);
} else {
    interdit();
}

redirect(url('critique.php', ['id' => $id]));
