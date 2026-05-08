<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?php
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

$backUrl = current_url();
$loginUrl = base_url('login') . '?redirect=' . urlencode($backUrl);
$registerUrl = base_url('register') . '?redirect=' . urlencode($backUrl);
?>

<nav class="cese-breadcrumb" aria-label="Fil d'Ariane">
    <a href="<?= base_url('/') ?>">Accueil</a>
    <span aria-hidden="true"> · </span>
    <a href="<?= base_url('/#consultations') ?>">Consultations</a>
    <span aria-hidden="true"> · </span>
    <span><?= esc($breadcrumbTitle) ?></span>
</nav>

<?php if (!empty($consultation['image_url'])): ?>
<div class="cese-oucha-hero cese-container" style="padding:0 20px;">
    <img src="<?= esc($consultation['image_url']) ?>" alt="" width="1200" height="420" loading="eager" decoding="async">
</div>
<?php endif; ?>

<div class="cese-single-wrap" style="padding-top:0;">
    <div class="cese-consult-layout">
        <aside class="cese-consult-menu" aria-label="Menu de la consultation">
            <h5>Menu de la consultation</h5>
            <a href="#presentation" class="is-active">Présentation</a>
            <?php if (!$isClosed): ?>
                <a href="<?= session()->has('user_id') ? '#donner-avis' : $loginUrl ?>">Donner mon avis</a>
            <?php else: ?>
                <span style="display:block;padding:12px 16px;color:#999;font-size:0.9rem;">Donner mon avis (terminée)</span>
            <?php endif; ?>
            <a href="#contributions">Les contributions</a>
        </aside>

        <div class="cese-consult-main">
            <h1 class="cese-single-title" style="margin-top:0;"><?= esc($consultation['title']) ?></h1>

            <section id="presentation" class="cese-presentation-block cese-presentation--lead" aria-labelledby="presentation-heading">
                <h2 id="presentation-heading" class="cese-presentation-title">Présentation</h2>
                <div class="cese-presentation-body">
                    <?= cese_html_consultation_description($rawDescription) ?>
                </div>
            </section>

            <div class="cese-consult-statsbar">
                <span><span class="dashicons dashicons-format-chat"></span><?= (int)$consultation['nb_responses'] ?> Réponse(s)</span>
                <span><span class="dashicons dashicons-thumbs-up"></span><?= (int)$consultation['appreciations'] ?> Appréciation(s)</span>
                <span><span class="dashicons dashicons-admin-users"></span><?= (int)$consultation['nb_participants'] ?> Participant(s)</span>
                <span style="color:<?= $isClosed ? 'var(--cese-stat-red)' : 'var(--cese-stat-green)' ?>;">
                    <span class="dashicons dashicons-clock"></span><?= $isClosed ? 'Terminée' : 'En cours' ?>
                </span>
            </div>

            <div class="cese-consult-actions">
                <?php if (!$isClosed): ?>
                    <?php if (session()->has('user_id')): ?>
                        <a class="cese-btn-cta" href="#donner-avis"><span class="dashicons dashicons-edit"></span> Répondre à la consultation</a>
                        <a class="cese-btn-cta cese-btn-cta--secondary" href="#contributions"><span class="dashicons dashicons-testimonial"></span> Voir les contributions</a>
                    <?php else: ?>
                        <a class="cese-btn-cta cese-btn-cta--locked" href="<?= $loginUrl ?>"><span class="dashicons dashicons-lock"></span> Répondre à la consultation</a>
                        <a class="cese-btn-cta cese-btn-cta--secondary" href="#contributions"><span class="dashicons dashicons-testimonial"></span> Voir les contributions</a>
                        <p class="cese-login-hint">Vous devez être connecté pour réaliser cette action. <a href="<?= $loginUrl ?>">Connexion</a> · <a href="<?= $registerUrl ?>">Inscription</a></p>
                    <?php endif; ?>
                <?php else: ?>
                    <span class="cese-btn-cta cese-btn-cta--locked" style="pointer-events:none;"><span class="dashicons dashicons-dismiss"></span> Consultation terminée</span>
                    <a class="cese-btn-cta cese-btn-cta--secondary" href="#contributions"><span class="dashicons dashicons-testimonial"></span> Voir les contributions</a>
                <?php endif; ?>
            </div>

            <div class="cese-share-inline">
                <span>Partager :</span>
                <a href="https://www.facebook.com/sharer/sharer.php?u=<?= urlencode(current_url()) ?>" target="_blank" rel="noopener">Facebook</a>
                <a href="https://twitter.com/intent/tweet?url=<?= urlencode(current_url()) ?>&text=<?= urlencode($consultation['title']) ?>" target="_blank" rel="noopener">X</a>
                <a href="https://wa.me/?text=<?= urlencode($consultation['title'] . ' ' . current_url()) ?>" target="_blank" rel="noopener">WhatsApp</a>
            </div>

            <div id="donner-avis" class="cese-comments-section" style="padding:0;max-width:none;">
                <h2 style="font-family:Poppins,sans-serif;color:var(--cese-green);margin-bottom:1rem;border-bottom:3px solid var(--cese-yellow);display:inline-block;padding-bottom:8px;">
                    Donner mon avis
                </h2>

                <?php if (session()->has('success')): ?>
                    <div class="cese-form-msg"><?= session()->getFlashdata('success') ?></div>
                <?php endif; ?>
                <?php if (!empty($msg)): ?>
                    <div class="cese-form-msg"><?= esc($msg) ?></div>
                <?php endif; ?>

                <?php if ($isClosed): ?>
                    <div class="cese-alert cese-alert-error">Cette consultation est terminée ; les nouvelles contributions ne sont plus acceptées.</div>
                <?php elseif (session()->has('user_id')): ?>
                    <div class="cese-form-block" style="margin-bottom:2rem;">
                        <p class="desc" style="margin-top:0;">Exprimez-vous de façon constructive : propositions, expériences ou points de vue sur cette thématique.</p>
                        <form action="<?= current_url() ?>#donner-avis" method="post">
                            <?= csrf_field() ?>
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
                            <a href="<?= $loginUrl ?>" class="cese-btn-submit" style="display:inline-block;text-decoration:none;">Connexion</a>
                            <a href="<?= $registerUrl ?>" class="cese-btn-submit" style="display:inline-block;text-decoration:none;background:var(--cese-green);color:#fff;">Inscription</a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <div id="contributions" style="margin-top:2.5rem;">
                <h2 style="font-family:Poppins,sans-serif;color:var(--cese-green);margin-bottom:1.5rem;border-bottom:3px solid var(--cese-yellow);display:inline-block;padding-bottom:8px;">
                    Contributions (<?= count($comments) ?>)
                </h2>

                <?php if (count($comments) > 0): ?>
                    <?php foreach ($comments as $comment): ?>
                        <div class="cese-comment-card">
                            <strong style="color:var(--cese-green);"><?= esc($comment['author_name'] !== '' ? $comment['author_name'] : 'Citoyen') ?></strong>
                            <span style="color:var(--cese-muted);font-size:0.85rem;margin-left:8px;"><?= date('d/m/Y à H:i', strtotime($comment['created_at'])) ?></span>
                            <p style="margin:0.75rem 0 0;"><?= nl2br(esc($comment['content'])) ?></p>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p style="text-align:center;color:var(--cese-muted);padding:2rem;">Aucune contribution pour le moment. Soyez le premier à donner votre avis !</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
