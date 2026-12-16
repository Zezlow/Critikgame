<?php
require_once __DIR__ . '/../includes/fonctions.php';

post_requis();
$user = connexion_requise();
$id = entier($_POST, 'id');

$c = critique($id);
if (!$c) {
    redirect('404.php');
}
if (!modifier_autorise($c)) {
    interdit();
}

[$titre, $contenu, $note, $cats] = formulaire_critique(url('modifier-critique.php', ['id' => $id]));

$pdo = db();
$pdo->beginTransaction();
try {
    requete('UPDATE critique SET titre = ?, contenu = ?, note = ? WHERE id = ? AND id_user = ?', [$titre, $contenu, $note, $id, (int) $user['id']]);
    enregistrer_categories($id, $cats);
    $pdo->commit();
} catch (Throwable $e) {
    $pdo->rollBack();
    throw $e;
}

flash('Critique modifiée.');
redirect(url('critique.php', ['id' => $id]));
