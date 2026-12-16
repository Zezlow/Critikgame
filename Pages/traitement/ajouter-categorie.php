<?php
require_once __DIR__ . '/../includes/fonctions.php';

post_requis();
admin_requis();

$nom = texte($_POST, 'nom');
if ($nom === '' || longueur($nom) > 50) {
    erreur('Nom de catégorie invalide.', 'admin.php');
}

try {
    requete('INSERT INTO categorie (nom) VALUES (?)', [$nom]);
} catch (PDOException $e) {
    if ($e->getCode() === '23000') {
        erreur('Cette catégorie existe déjà.', 'admin.php');
    }
    throw $e;
}

flash('Catégorie ajoutée.');
redirect('admin.php');
