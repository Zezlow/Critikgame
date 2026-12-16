<?php
require_once __DIR__ . '/../includes/fonctions.php';

post_requis();
if (utilisateur()) {
    redirect('profil.php');
}

$pseudo = texte($_POST, 'pseudo');
$email = texte($_POST, 'email');
$password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';

// bcrypt ignore tout ce qui dépasse 72 octets, d'où la limite.
if (
    $pseudo === '' || longueur($pseudo) > 50
    || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 255
    || longueur($password) < 8 || strlen($password) > 72 || str_contains($password, "\0")
) {
    erreur('Pseudo (50 caractères max.), email ou mot de passe invalide (8 caractères minimum, 72 octets maximum).', 'inscription.php');
}

try {
    requete('INSERT INTO `user` (pseudo, email, password, role) VALUES (?, ?, ?, 1)', [$pseudo, $email, password_hash($password, PASSWORD_DEFAULT)]);
} catch (PDOException $e) {
    if ($e->getCode() === '23000') {
        erreur('Ce pseudo ou cet email est déjà utilisé.', 'inscription.php');
    }
    throw $e;
}

session_regenerate_id(true);
unset($_SESSION['csrf']);
$_SESSION['id_user'] = (int) db()->lastInsertId();

flash('Ton compte a été créé. Bienvenue !');
redirect('profil.php');
