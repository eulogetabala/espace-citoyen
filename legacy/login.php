<?php
require_once 'includes/db.php';
require_once 'includes/auth_logic.php';
require_once 'includes/config.php';

$redirect = cese_safe_redirect_target($_POST['redirect'] ?? $_GET['redirect'] ?? '');

if (isLoggedIn()) {
    header('Location: ' . $redirect);
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $redirect = cese_safe_redirect_target($_POST['redirect'] ?? '');

    if ($email === '' || $password === '') {
        $error = 'Veuillez remplir tous les champs.';
    } elseif (loginUser($pdo, $email, $password)) {
        header('Location: ' . $redirect);
        exit;
    } else {
        $error = 'Identifiants invalides.';
    }
}

require_once 'includes/header.php';
?>

<div class="cese-auth-wrap">
    <div class="cese-auth-box">
        <h2>Connexion</h2>

        <?php if ($error): ?>
            <div class="cese-alert cese-alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form action="login.php" method="post">
            <input type="hidden" name="redirect" value="<?php echo htmlspecialchars($redirect); ?>">
            <div class="cese-form-row">
                <label for="email">Adresse email</label>
                <input type="email" id="email" name="email" placeholder="votre@email.com" required>
            </div>
            <div class="cese-form-row">
                <label for="password">Mot de passe</label>
                <input type="password" id="password" name="password" placeholder="••••••••" required>
            </div>
            <button type="submit" class="cese-btn-submit" style="width:100%;">Se connecter</button>
        </form>

        <p style="text-align:center;margin-top:1.25rem;font-size:0.9rem;color:var(--cese-muted);">
            Pas encore de compte ? <a href="register.php<?php echo $redirect !== 'index.php' ? '?redirect=' . urlencode($redirect) : ''; ?>" style="color:var(--cese-green);font-weight:600;">S'inscrire</a>
        </p>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
