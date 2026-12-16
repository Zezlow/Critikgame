<?php
require_once __DIR__ . '/../includes/fonctions.php';

post_requis();

$_SESSION = [];
session_regenerate_id(true);

flash('Tu es déconnecté.');
redirect('connexion.php');
