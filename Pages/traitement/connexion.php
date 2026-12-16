<?php
require_once __DIR__ . '/../includes/fonctions.php';

post_requis();
if (utilisateur()) {
    redirect('profil.php');
}

$email = texte($_POST, 'email');
$password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';

$user = requete('SELECT id, password FROM `user` WHERE email = ?', [$email])->fetch();
if (!$user || strlen($password) > 72 || str_contains($password, "\0") || !password_verify($password, $user['password'])) {
    erreur('Email ou mot de passe incorrect. Vérifie tes identifiants et réessaie.', 'connexion.php');
}

if (password_needs_rehash($user['password'], PASSWORD_DEFAULT)) {
    requete('UPDATE `user` SET password = ? WHERE id = ?', [password_hash($password, PASSWORD_DEFAULT), (int) $user['id']]);
}

session_regenerate_id(true);
unset($_SESSION['csrf']);
$_SESSION['id_user'] = (int) $user['id'];

flash('Connexion réussie.');
redirect('profil.php');
