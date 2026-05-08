<?php
/**
 * auth_logic.php
 * Handles user authentication (register, login, logout)
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/db.php';

/** @return list<string> */
function cese_users_column_list(PDO $pdo): array
{
    static $cached = null;
    if ($cached !== null) {
        return $cached;
    }
    $cached = [];
    foreach ($pdo->query('SHOW COLUMNS FROM `users`')->fetchAll(PDO::FETCH_ASSOC) as $row) {
        $cached[] = $row['Field'];
    }
    return $cached;
}

/**
 * Inscription : schéma complet (nom, prénom, …) ou ancien schéma (username, email, password).
 * @return true|false|'email_exists'
 */
function registerUser($pdo, $nom, $prenom, $email, $nationality, $profession, $password)
{
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $cols = cese_users_column_list($pdo);
    $has = array_flip($cols);

    try {
        if (isset($has['nom']) && isset($has['prenom'])) {
            $fields = ['nom', 'prenom', 'email', 'password'];
            $params = [$nom, $prenom, $email, $hashedPassword];
            if (isset($has['nationality'])) {
                $fields[] = 'nationality';
                $params[] = $nationality;
            }
            if (isset($has['profession'])) {
                $fields[] = 'profession';
                $params[] = $profession;
            }
            $placeholders = implode(', ', array_fill(0, count($fields), '?'));
            $sql = 'INSERT INTO users (' . implode(', ', $fields) . ') VALUES (' . $placeholders . ')';
            $stmt = $pdo->prepare($sql);
            return $stmt->execute($params) ? true : false;
        }

        if (isset($has['username'])) {
            $local = strstr($email, '@', true);
            $base = strtolower(preg_replace('/[^a-z0-9._-]/', '', (string) $local));
            if ($base === '') {
                $base = 'citoyen';
            }
            $tryUser = $base;
            $n = 0;
            while (true) {
                $chk = $pdo->prepare('SELECT 1 FROM users WHERE username = ? LIMIT 1');
                $chk->execute([$tryUser]);
                if (!$chk->fetch()) {
                    break;
                }
                $n++;
                $tryUser = $base . $n;
            }
            $stmt = $pdo->prepare('INSERT INTO users (username, email, password) VALUES (?, ?, ?)');
            return $stmt->execute([$tryUser, $email, $hashedPassword]) ? true : false;
        }

        return false;
    } catch (PDOException $e) {
        $msg = $e->getMessage();
        $dup = (isset($e->errorInfo[1]) && (int) $e->errorInfo[1] === 1062)
            || (string) $e->getCode() === '23000'
            || stripos($msg, 'Duplicate') !== false;
        if ($dup) {
            return 'email_exists';
        }
        return false;
    }
}

function loginUser($pdo, $email, $password) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $prenom = $user['prenom'] ?? '';
        $nom = $user['nom'] ?? '';
        $display = trim($prenom . ' ' . $nom);
        if ($display === '' && !empty($user['username'])) {
            $display = $user['username'];
        }
        $_SESSION['username'] = $display ?: ($user['email'] ?? '');
        return true;
    }
    return false;
}

function logoutUser() {
    session_unset();
    session_destroy();
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}
?>
