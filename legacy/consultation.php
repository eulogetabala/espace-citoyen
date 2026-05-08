<?php
require_once 'includes/db.php';
require_once 'includes/auth_logic.php';
require_once 'includes/config.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$sqlConsult = "SELECT c.*,
    (SELECT COUNT(*) FROM opinions o WHERE o.consultation_id = c.id) AS nb_responses,
    (SELECT COUNT(DISTINCT o.user_id) FROM opinions o WHERE o.consultation_id = c.id) AS nb_participants
    FROM consultations c WHERE c.id = ?";
$stmt = $pdo->prepare($sqlConsult);
$stmt->execute([$id]);
$consultation = $stmt->fetch();

if (!$consultation) {
    header('Location: index.php');
    exit;
}

$status = $consultation['status'] ?? 'open';
$isClosed = $status === 'closed';

$backUrl = 'consultation.php?id=' . $id;
$loginUrl = 'login.php?redirect=' . urlencode($backUrl);
$registerUrl = 'register.php?redirect=' . urlencode($backUrl);

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isLoggedIn() && !$isClosed) {
    $content = trim($_POST['content'] ?? '');
    $user_id = $_SESSION['user_id'];

    if ($content !== '') {
        $ins = $pdo->prepare("INSERT INTO opinions (consultation_id, user_id, content) VALUES (?, ?, ?)");
        if ($ins->execute([$id, $user_id, $content])) {
            $msg = 'Votre contribution a été publiée avec succès !';
            $stmt = $pdo->prepare($sqlConsult);
            $stmt->execute([$id]);
            $consultation = $stmt->fetch();
            $status = $consultation['status'] ?? 'open';
            $isClosed = $status === 'closed';
        } else {
            $msg = 'Une erreur est survenue lors de la publication.';
        }
    } else {
        $msg = 'Le contenu ne peut pas être vide.';
    }
}

$appreciations = (int) ($consultation['appreciations'] ?? 0);
$nbResponses = (int) ($consultation['nb_responses'] ?? 0);
$nbParticipants = (int) ($consultation['nb_participants'] ?? 0);

$authorExpr = cese_user_author_sql_expr($pdo);
$stmt = $pdo->prepare("
    SELECT o.*, ({$authorExpr}) AS author_name
    FROM opinions o
    JOIN users u ON o.user_id = u.id
    WHERE o.consultation_id = ?
    ORDER BY o.created_at DESC
");
$stmt->execute([$id]);
$comments = $stmt->fetchAll();

$coverUrl = $consultation['image_url'] ?? '';
$pageUrl = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . $_SERVER['REQUEST_URI'];
$breadcrumbTitle = function_exists('mb_strimwidth')
    ? mb_strimwidth($consultation['title'], 0, 64, '…', 'UTF-8')
    : (strlen($consultation['title']) > 64 ? substr($consultation['title'], 0, 61) . '…' : $consultation['title']);

$rawDescription = trim((string) ($consultation['description'] ?? ''));
if ($rawDescription === '') {
    $rawDescription = 'Cette consultation citoyenne du CESE porte sur « ' . $consultation['title'] . ' ». '
        . 'Vous trouverez ci-dessous le contexte et les enjeux ; vos contributions permettent d’éclairer les travaux du Conseil.';
} elseif (function_exists('mb_strlen') ? mb_strlen($rawDescription) < 380 : strlen($rawDescription) < 380) {
    $rawDescription .= "\n\n"
        . 'Objectif : recueillir les expériences, contraintes et propositions des citoyens afin d’éclairer la réflexion du Conseil économique, social et environnemental. '
        . 'Les avis publiés dans la rubrique « Contributions » participent à cette démarche participative.';
}

/**
 * @return string HTML échappé (paragraphes si doubles sauts de ligne)
 */
function cese_html_consultation_description(string $text): string
{
    $parts = preg_split('/\R{2,}/', $text, -1, PREG_SPLIT_NO_EMPTY);
    if ($parts === false || count($parts) <= 1) {
        return nl2br(htmlspecialchars($text));
    }
    $out = '';
    foreach ($parts as $part) {
        $out .= '<p>' . nl2br(htmlspecialchars(trim($part))) . '</p>';
    }
    return $out;
}

require_once 'includes/header.php';
?>

<nav class="cese-breadcrumb" aria-label="Fil d'Ariane">
    <a href="index.php">Accueil</a>
    <span aria-hidden="true"> · </span>
    <a href="index.php#consultations">Consultations</a>
    <span aria-hidden="true"> · </span>
    <span><?php echo htmlspecialchars($breadcrumbTitle); ?></span>
</nav>

<?php if ($coverUrl !== ''): ?>
<div class="cese-oucha-hero cese-container" style="padding:0 20px;">
    <img src="<?php echo htmlspecialchars($coverUrl); ?>" alt="" width="1200" height="420" loading="eager" decoding="async">
</div>
<?php endif; ?>

<div class="cese-single-wrap" style="padding-top:0;">
    <div class="cese-consult-layout">
        <aside class="cese-consult-menu" aria-label="Menu de la consultation">
            <h5>Menu de la consultation</h5>
            <a href="#presentation" class="is-active">Présentation</a>
            <?php if (!$isClosed): ?>
                <a href="<?php echo isLoggedIn() ? '#donner-avis' : htmlspecialchars($loginUrl); ?>">Donner mon avis</a>
            <?php else: ?>
                <span style="display:block;padding:12px 16px;color:#999;font-size:0.9rem;">Donner mon avis (terminée)</span>
            <?php endif; ?>
            <a href="#contributions">Les contributions</a>
        </aside>

        <div class="cese-consult-main">
            <h1 class="cese-single-title" style="margin-top:0;"><?php echo htmlspecialchars($consultation['title']); ?></h1>

            <section id="presentation" class="cese-presentation-block cese-presentation--lead" aria-labelledby="presentation-heading">
                <h2 id="presentation-heading" class="cese-presentation-title">Présentation</h2>
                <div class="cese-presentation-body">
                    <?php echo cese_html_consultation_description($rawDescription); ?>
                </div>
            </section>

            <div class="cese-consult-statsbar">
                <span><span class="dashicons dashicons-format-chat"></span><?php echo $nbResponses; ?> Réponse(s)</span>
                <span><span class="dashicons dashicons-thumbs-up"></span><?php echo $appreciations; ?> Appréciation(s)</span>
                <span><span class="dashicons dashicons-admin-users"></span><?php echo $nbParticipants; ?> Participant(s)</span>
                <span style="color:<?php echo $isClosed ? 'var(--cese-stat-red)' : 'var(--cese-stat-green)'; ?>;">
                    <span class="dashicons dashicons-clock"></span><?php echo $isClosed ? 'Terminée' : 'En cours'; ?>
                </span>
            </div>

            <div class="cese-consult-actions">
                <?php if (!$isClosed): ?>
                    <?php if (isLoggedIn()): ?>
                        <a class="cese-btn-cta" href="#donner-avis"><span class="dashicons dashicons-edit"></span> Répondre à la consultation</a>
                        <a class="cese-btn-cta cese-btn-cta--secondary" href="#contributions"><span class="dashicons dashicons-testimonial"></span> Voir les contributions</a>
                    <?php else: ?>
                        <a class="cese-btn-cta cese-btn-cta--locked" href="<?php echo htmlspecialchars($loginUrl); ?>"><span class="dashicons dashicons-lock"></span> Répondre à la consultation</a>
                        <a class="cese-btn-cta cese-btn-cta--secondary" href="#contributions"><span class="dashicons dashicons-testimonial"></span> Voir les contributions</a>
                        <p class="cese-login-hint">Vous devez être connecté pour réaliser cette action. <a href="<?php echo htmlspecialchars($loginUrl); ?>">Connexion</a> · <a href="<?php echo htmlspecialchars($registerUrl); ?>">Inscription</a></p>
                    <?php endif; ?>
                <?php else: ?>
                    <span class="cese-btn-cta cese-btn-cta--locked" style="pointer-events:none;"><span class="dashicons dashicons-dismiss"></span> Consultation terminée</span>
                    <a class="cese-btn-cta cese-btn-cta--secondary" href="#contributions"><span class="dashicons dashicons-testimonial"></span> Voir les contributions</a>
                <?php endif; ?>
            </div>

            <div class="cese-share-inline">
                <span>Partager :</span>
                <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode($pageUrl); ?>" target="_blank" rel="noopener">Facebook</a>
                <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode($pageUrl); ?>&text=<?php echo urlencode($consultation['title']); ?>" target="_blank" rel="noopener">X</a>
                <a href="https://wa.me/?text=<?php echo urlencode($consultation['title'] . ' ' . $pageUrl); ?>" target="_blank" rel="noopener">WhatsApp</a>
            </div>

            <div id="donner-avis" class="cese-comments-section" style="padding:0;max-width:none;">
                <h2 style="font-family:Poppins,sans-serif;color:var(--cese-green);margin-bottom:1rem;border-bottom:3px solid var(--cese-yellow);display:inline-block;padding-bottom:8px;">
                    Donner mon avis
                </h2>

                <?php if ($msg): ?>
                    <div class="cese-form-msg"><?php echo htmlspecialchars($msg); ?></div>
                <?php endif; ?>

                <?php if ($isClosed): ?>
                    <div class="cese-alert cese-alert-error">Cette consultation est terminée ; les nouvelles contributions ne sont plus acceptées.</div>
                <?php elseif (isLoggedIn()): ?>
                    <div class="cese-form-block" style="margin-bottom:2rem;">
                        <p class="desc" style="margin-top:0;">Exprimez-vous de façon constructive : propositions, expériences ou points de vue sur cette thématique.</p>
                        <form action="consultation.php?id=<?php echo $id; ?>#donner-avis" method="post">
                            <div class="cese-form-row">
                                <textarea name="content" placeholder="Votre avis…" required rows="8"></textarea>
                            </div>
                            <button type="submit" class="cese-btn-submit">Publier ma contribution</button>
                        </form>
                    </div>
                <?php else: ?>
                    <div class="cese-banner-login">
                        <p style="margin-bottom:15px;font-weight:600;">Vous devez être connecté pour réaliser cette action.</p>
                        <div style="display:flex;gap:15px;justify-content:center;flex-wrap:wrap;">
                            <a href="<?php echo htmlspecialchars($loginUrl); ?>" class="cese-btn-submit" style="display:inline-block;text-decoration:none;">Connexion</a>
                            <a href="<?php echo htmlspecialchars($registerUrl); ?>" class="cese-btn-submit" style="display:inline-block;text-decoration:none;background:var(--cese-green);color:#fff;">Inscription</a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <div id="contributions" style="margin-top:2.5rem;">
                <h2 style="font-family:Poppins,sans-serif;color:var(--cese-green);margin-bottom:1.5rem;border-bottom:3px solid var(--cese-yellow);display:inline-block;padding-bottom:8px;">
                    Contributions (<?php echo count($comments); ?>)
                </h2>

                <?php if (count($comments) > 0): ?>
                    <?php foreach ($comments as $comment): ?>
                        <div class="cese-comment-card">
                            <strong style="color:var(--cese-green);"><?php echo htmlspecialchars($comment['author_name'] !== '' ? $comment['author_name'] : 'Citoyen'); ?></strong>
                            <span style="color:var(--cese-muted);font-size:0.85rem;margin-left:8px;"><?php echo date('d/m/Y à H:i', strtotime($comment['created_at'])); ?></span>
                            <p style="margin:0.75rem 0 0;"><?php echo nl2br(htmlspecialchars($comment['content'])); ?></p>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p style="text-align:center;color:var(--cese-muted);padding:2rem;">Aucune contribution pour le moment. Soyez le premier à donner votre avis !</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
