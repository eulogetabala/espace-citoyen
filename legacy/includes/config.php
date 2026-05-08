<?php
/** URL du site principal CESE (navigation / logo) */
define('CESE_PORTAL_URL', 'https://cese.cg');

/** Référence plateforme participative (Maroc) — liens « À propos », CESE Talks, etc. */
define('OUCHARIKO_PORTAL_URL', 'https://ouchariko.ma');

/**
 * URLs du menu type [Ouchariko](https://ouchariko.ma/) : modifiez si le site marocain change ses chemins.
 * Les pages sans slug public fiable pointent vers l’accueil ; /contact est valide.
 */
define('OUCHARIKO_MENU_HOME', OUCHARIKO_PORTAL_URL . '/');
define('OUCHARIKO_MENU_CESE_TALKS', OUCHARIKO_PORTAL_URL . '/');
define('OUCHARIKO_MENU_QUI_SOMMES', OUCHARIKO_PORTAL_URL . '/');
define('OUCHARIKO_MENU_ON_PARLE', OUCHARIKO_PORTAL_URL . '/');
define('OUCHARIKO_MENU_CHARTE', OUCHARIKO_PORTAL_URL . '/');
define('OUCHARIKO_MENU_CONTACT', OUCHARIKO_PORTAL_URL . '/contact');

/** Cible de redirection après connexion (chemins internes uniquement) */
function cese_safe_redirect_target(string $raw): string
{
    $raw = trim($raw);
    if ($raw === '') {
        return 'index.php';
    }
    if (preg_match('#^consultation\.php\?id=\d+$#', $raw)) {
        return $raw;
    }
    if (preg_match('#^index\.php(#\w[\w\-]*)?$#', $raw)) {
        return $raw;
    }
    return 'index.php';
}

/**
 * Expression SQL pour le nom affiché d’un auteur (users), selon les colonnes réelles de la BDD.
 * Évite l’erreur 500 si la migration inscription (prenom/nom) n’a pas été exécutée.
 */
function cese_user_author_sql_expr(PDO $pdo): string
{
    static $cached = null;
    if ($cached !== null) {
        return $cached;
    }
    $fields = [];
    foreach ($pdo->query('SHOW COLUMNS FROM `users`')->fetchAll(PDO::FETCH_ASSOC) as $row) {
        $fields[] = $row['Field'];
    }
    if (in_array('prenom', $fields, true) && in_array('nom', $fields, true)) {
        $cached = "TRIM(CONCAT(COALESCE(u.prenom, ''), ' ', COALESCE(u.nom, '')))";
    } elseif (in_array('username', $fields, true)) {
        $cached = "COALESCE(NULLIF(TRIM(u.username), ''), u.email)";
    } else {
        $cached = 'COALESCE(u.email, \'\')';
    }
    return $cached;
}
