<?php
require_once 'includes/db.php';
require_once 'includes/auth_logic.php';
require_once 'includes/config.php';

$redirect = cese_safe_redirect_target($_GET['redirect'] ?? '');

if (isLoggedIn()) {
    header('Location: ' . $redirect);
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $nationality = trim($_POST['nationality'] ?? '');
    $profession = trim($_POST['profession'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($nom === '' || $prenom === '' || $email === '' || $nationality === '' || $profession === '' || $password === '') {
        $error = 'Veuillez remplir tous les champs.';
    } else {
        $reg = registerUser($pdo, $nom, $prenom, $email, $nationality, $profession, $password);
        if ($reg === true) {
            $success = 'Compte créé avec succès ! Vous pouvez maintenant vous connecter.';
        } elseif ($reg === 'email_exists') {
            $error = 'Cette adresse e-mail est déjà utilisée. Connectez-vous ou utilisez une autre adresse.';
        } else {
            $error = "Erreur lors de l'inscription. Si le problème persiste, vérifiez que la base de données est à jour (voir sql/alter_users_inscription.sql).";
        }
    }
}

require_once 'includes/header.php';
?>

<div class="cese-auth-wrap">
    <div class="cese-auth-box">
        <h2>Inscription</h2>

        <?php if ($error): ?>
            <div class="cese-alert cese-alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="cese-alert cese-alert-success">
                <?php echo htmlspecialchars($success); ?>
                <p style="margin:0.75rem 0 0;"><a href="login.php<?php echo $redirect !== 'index.php' ? '?redirect=' . urlencode($redirect) : ''; ?>" style="color:var(--cese-green);text-decoration:underline;">Se connecter</a></p>
            </div>
        <?php endif; ?>

        <?php if ($success === ''): ?>
        <form action="register.php" method="post">
            <div class="cese-form-row">
                <label for="nom">Nom</label>
                <input type="text" id="nom" name="nom" autocomplete="family-name" required>
            </div>
            <div class="cese-form-row">
                <label for="prenom">Prénom</label>
                <input type="text" id="prenom" name="prenom" autocomplete="given-name" required>
            </div>
            <div class="cese-form-row">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" autocomplete="email" placeholder="votre@email.com" required>
            </div>
            <div class="cese-form-row">
                <label for="nationality">Nationalité</label>
                <input type="text" id="nationality" name="nationality" autocomplete="country-name" placeholder="Ex. Congolaise, Marocaine…" required>
            </div>
            <div class="cese-form-row">
                <label for="profession">Profession</label>
                <input type="text" id="profession" name="profession" autocomplete="organization-title" required>
            </div>
            <div class="cese-form-row">
                <label for="password">Mot de passe</label>
                <input type="password" id="password" name="password" autocomplete="new-password" minlength="6" required>
            </div>
            <button type="submit" class="cese-btn-submit" style="width:100%;">Créer mon compte</button>
        </form>
        <?php endif; ?>

        <p style="text-align:center;margin-top:1.25rem;font-size:0.9rem;color:var(--cese-muted);">
            Déjà un compte ? <a href="login.php<?php echo $redirect !== 'index.php' ? '?redirect=' . urlencode($redirect) : ''; ?>" style="color:var(--cese-green);font-weight:600;">Se connecter</a>
        </p>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
