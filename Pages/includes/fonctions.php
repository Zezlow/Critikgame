<?php
require_once __DIR__ . '/db.php';

ini_set('session.use_strict_mode', '1');
session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
]);
session_start();

// Les erreurs techniques ne doivent pas être visibles par les visiteurs.
set_exception_handler(function (Throwable $e): void {
    error_log((string) $e);
    http_response_code(500);
    echo '<!DOCTYPE html><html lang="fr"><meta charset="utf-8"><title>Erreur</title><p>Une erreur interne est survenue. Vérifie la configuration MySQL ou réessaie plus tard.</p></html>';
});

/* ---------- Outils ---------- */

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function texte(array $data, string $key): string
{
    return isset($data[$key]) && is_string($data[$key]) ? trim($data[$key]) : '';
}

function entier(array $data, string $key): int
{
    return isset($data[$key]) && is_scalar($data[$key]) ? (int) filter_var($data[$key], FILTER_VALIDATE_INT) : 0;
}

function longueur(string $value): int
{
    return iconv_strlen($value, 'UTF-8') ?: 0;
}

function url(string $page, array $params = []): string
{
    return $page . ($params ? '?' . http_build_query($params) : '');
}

function date_fr(string $date): string
{
    return date('d/m/Y', strtotime($date));
}

/* ---------- Redirections et messages ---------- */

function redirect(string $page): never
{
    // Les traitements se trouvent dans le sous-dossier traitement/.
    $prefix = basename(dirname($_SERVER['SCRIPT_NAME'] ?? '')) === 'traitement' ? '../' : '';
    header('Location: ' . $prefix . $page, true, 303);
    exit;
}

function flash(string $message, bool $error = false): void
{
    $_SESSION['flash'] = ['message' => $message, 'error' => $error];
}

function erreur(string $message, string $page): never
{
    flash($message, true);
    redirect($page);
}

function interdit(): never
{
    http_response_code(403);
    echo '<!DOCTYPE html><html lang="fr"><meta charset="utf-8"><title>Accès interdit</title><h1>Accès interdit</h1></html>';
    exit;
}

function introuvable(): never
{
    require __DIR__ . '/../404.php';
    exit;
}

/* ---------- Utilisateur connecté ---------- */

function utilisateur(): ?array
{
    static $loaded = false, $user = null;
    if (!$loaded) {
        $loaded = true;
        if (isset($_SESSION['id_user'])) {
            $user = requete('SELECT id, pseudo, email, role FROM `user` WHERE id = ?', [(int) $_SESSION['id_user']])->fetch() ?: null;
            if (!$user) {
                unset($_SESSION['id_user']);
            }
        }
    }
    return $user;
}

function admin(): bool
{
    return (int) (utilisateur()['role'] ?? 0) === 2;
}

function connexion_requise(): array
{
    $user = utilisateur();
    if (!$user) {
        erreur('Tu dois être connecté pour continuer.', 'connexion.php');
    }
    return $user;
}

function admin_requis(): void
{
    connexion_requise();
    if (!admin()) {
        interdit();
    }
}

function modifier_autorise(array $critique): bool
{
    return (int) (utilisateur()['id'] ?? 0) === (int) $critique['id_user'];
}

/* ---------- Protection des formulaires (CSRF) ---------- */

function csrf(): string
{
    if (!isset($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function champ_csrf(): void
{
    echo '<input type="hidden" name="csrf" value="' . e(csrf()) . '">';
}

function post_requis(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Allow: POST');
        http_response_code(405);
        exit('Méthode non autorisée.');
    }
    if (!hash_equals(csrf(), texte($_POST, 'csrf'))) {
        interdit();
    }
}

/* ---------- Requêtes ---------- */

function categories(): array
{
    return requete('SELECT id, nom FROM categorie ORDER BY nom')->fetchAll();
}

function select_critiques(): string
{
    return 'SELECT c.*, u.pseudo, (SELECT COUNT(*) FROM `like` l WHERE l.id_critique = c.id) AS likes FROM critique c JOIN `user` u ON u.id = c.id_user';
}

function categories_critique(int $id): array
{
    return requete(
        'SELECT ca.id, ca.nom FROM categorie ca JOIN critique_categorie cc ON cc.id_categorie = ca.id WHERE cc.id_critique = ? ORDER BY ca.nom',
        [$id]
    )->fetchAll();
}

function critique(int $id): ?array
{
    return requete(select_critiques() . ' WHERE c.id = ?', [$id])->fetch() ?: null;
}

function enregistrer_categories(int $id, array $categories): void
{
    requete('DELETE FROM critique_categorie WHERE id_critique = ?', [$id]);
    foreach ($categories as $cat) {
        requete('INSERT INTO critique_categorie (id_critique, id_categorie) VALUES (?, ?)', [$id, $cat]);
    }
}

/* ---------- Affichage et formulaires ---------- */

function affiche_cartes(array $critiques): void
{
    if (!$critiques) {
        echo '<p class="notice">Aucune critique trouvée.</p>';
        return;
    }
    foreach ($critiques as $critique) {
        require __DIR__ . '/carte-critique.php';
    }
}

function formulaire_critique(string $retour): array
{
    $titre = texte($_POST, 'titre');
    $contenu = texte($_POST, 'contenu');
    $note = entier($_POST, 'note');
    if (!$titre || longueur($titre) > 100 || !$contenu || strlen($contenu) > 65535 || $note < 1 || $note > 5) {
        erreur('Vérifie le titre, le contenu et la note (1 à 5).', $retour);
    }

    $ids = $_POST['categories'] ?? [];
    if (!is_array($ids)) {
        erreur('Catégories invalides.', $retour);
    }
    $valides = array_map('intval', array_column(categories(), 'id'));
    $choix = [];
    foreach ($ids as $id) {
        if (!is_scalar($id) || !filter_var($id, FILTER_VALIDATE_INT) || !in_array((int) $id, $valides, true)) {
            erreur('Catégorie invalide.', $retour);
        }
        $choix[] = (int) $id;
    }
    return [$titre, $contenu, $note, array_unique($choix)];
}
