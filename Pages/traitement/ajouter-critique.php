<?php
require_once __DIR__ . '/../includes/fonctions.php';

post_requis();
$user = connexion_requise();

[$titre, $contenu, $note, $cats] = formulaire_critique('nouvelle-critique.php');

$pdo = db();
$pdo->beginTransaction();
try {
    requete('INSERT INTO critique (titre, contenu, note, date_creation, id_user) VALUES (?, ?, ?, CURDATE(), ?)', [$titre, $contenu, $note, (int) $user['id']]);
    $id = (int) $pdo->lastInsertId();
    enregistrer_categories($id, $cats);
    $pdo->commit();
} catch (Throwable $e) {
    $pdo->rollBack();
    throw $e;
}

flash('Critique publiée.');
redirect(url('critique.php', ['id' => $id]));
