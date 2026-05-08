<?php
require_once 'includes/db.php';

$formMessage = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['cese_suggestion_form'])) {
        $formMessage = 'suggestion';
    } elseif (!empty($_POST['cese_consultation_form'])) {
        $formMessage = 'consultation';
    }
}

function cese_consultation_attrs(array $row): array {
    $status = $row['status'] ?? 'open';
    $theme = $row['theme_slug'] ?? '';
    $app = isset($row['appreciations']) ? (int) $row['appreciations'] : 0;
    return [$status, $theme, $app];
}

$sql = "SELECT c.*,
    (SELECT COUNT(*) FROM opinions o WHERE o.consultation_id = c.id) AS nb_responses,
    (SELECT COUNT(DISTINCT o.user_id) FROM opinions o WHERE o.consultation_id = c.id) AS nb_participants
    FROM consultations c
    ORDER BY c.created_at DESC";
$consultations = $pdo->query($sql)->fetchAll();

require_once 'includes/header.php';
?>

<section class="cese-page-hero">
    <h1>Espace citoyen</h1>
</section>

<div id="consultations" class="cese-consultations-wrapper">
    <div class="cese-list-header">
        <div class="cese-search-bar">
            <input type="text" id="cese-search-input" placeholder="Que cherchez-vous?" autocomplete="off">
            <button type="button" class="cese-search-btn" aria-label="Rechercher">
                <span class="dashicons dashicons-search"></span>
            </button>
        </div>
        <div class="cese-filter-bar">
            <select id="cese-theme-filter">
                <option value="">Sélectionnez un critère (Thème)</option>
                <option value="economie">Diversification Économique</option>
                <option value="emploi">Emploi &amp; Formation Jeunesse</option>
                <option value="entrepreneuriat">Entrepreneuriat &amp; Autonomisation</option>
                <option value="environnement">Environnement &amp; Bassin du Congo</option>
                <option value="infrastructures">Infrastructures &amp; Services de Base</option>
                <option value="sante">Santé de Proximité</option>
            </select>
            <select id="cese-status-filter">
                <option value="">Tous les statuts</option>
                <option value="open">En cours</option>
                <option value="closed">Terminée</option>
            </select>
        </div>
    </div>

    <div class="cese-grid" id="cese-consultations-grid">
        <?php foreach ($consultations as $item):
            [$st, $th, $app] = cese_consultation_attrs($item);
            $dataTitle = strtolower(html_entity_decode($item['title'], ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            $responses = (int) ($item['nb_responses'] ?? 0);
            $participants = (int) ($item['nb_participants'] ?? 0);
            $statusColor = $st === 'closed' ? 'var(--cese-stat-red)' : 'var(--cese-stat-green)';
            $statusLabel = $st === 'closed' ? 'Terminée' : 'En cours';
        ?>
        <div class="cese-card cese-grid-item cese-card--clickable"
             data-href="consultation.php?id=<?php echo (int) $item['id']; ?>"
             data-title="<?php echo htmlspecialchars($dataTitle); ?>"
             data-status="<?php echo htmlspecialchars($st); ?>"
             data-themes="<?php echo htmlspecialchars($th); ?>">
            <div class="cese-card-image" style="background-image: url('<?php echo htmlspecialchars($item['image_url']); ?>');"></div>
            <div class="cese-card-content">
                <h3 class="cese-card-title">
                    <a href="consultation.php?id=<?php echo (int) $item['id']; ?>"><?php echo htmlspecialchars($item['title']); ?></a>
                </h3>
                <div class="cese-card-stats">
                    <div class="cese-stat-line">
                        <span class="dashicons dashicons-format-chat" style="color:#28a745;"></span>
                        <span><?php echo $responses; ?> Réponse(s)</span>
                    </div>
                    <div class="cese-stat-line">
                        <span class="dashicons dashicons-thumbs-up" style="color:#28a745;"></span>
                        <span><?php echo $app; ?> Appréciation(s)</span>
                    </div>
                    <div class="cese-stat-line">
                        <span class="dashicons dashicons-admin-users" style="color:#28a745;"></span>
                        <span><?php echo $participants; ?> Participant(s)</span>
                    </div>
                </div>
            </div>
            <div class="cese-card-footer">
                <span class="cese-status-indicator" style="color: <?php echo $statusColor; ?>;">
                    <span class="dashicons dashicons-clock"></span>
                    <?php echo htmlspecialchars($statusLabel); ?>
                </span>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<div class="cese-espace-bottom">
    <div class="cese-espace-intro">
        <h2>Espace Citoyen</h2>
        <p class="cese-sub">Participez aux débats publics</p>
    </div>

    <section id="syntheses-actualites" class="cese-syntheses-block" aria-labelledby="syntheses-actualites-title">
        <h2 id="syntheses-actualites-title" class="cese-syntheses-title">Synthèse et actualités</h2>
        <p class="cese-syntheses-lead">Résultats des consultations, synthèses et informations liées à la participation citoyenne — contenu à enrichir comme sur la page d’accueil d’<a href="<?php echo htmlspecialchars(OUCHARIKO_PORTAL_URL); ?>/" target="_blank" rel="noopener noreferrer">Ouchariko</a>.</p>
    </section>

    <?php if ($formMessage === 'suggestion'): ?>
        <div class="cese-form-msg">Merci : votre suggestion a bien été enregistrée (démonstration locale).</div>
    <?php endif; ?>
    <div id="je-propose" class="cese-form-block">
        <h2>Formulaire de dépôt de suggestions</h2>
        <p class="desc">Vous avez des suggestions pour améliorer les politiques publiques ? Faites-nous part de vos idées.</p>
        <form method="post" action="index.php#je-propose">
            <input type="hidden" name="cese_suggestion_form" value="1">
            <div class="cese-form-row">
                <label for="sugg_nom">Nom complet</label>
                <input type="text" id="sugg_nom" name="nom" required>
            </div>
            <div class="cese-form-row">
                <label for="sugg_email">Email</label>
                <input type="email" id="sugg_email" name="email" required>
            </div>
            <div class="cese-form-row">
                <label for="sugg_text">Votre suggestion</label>
                <textarea id="sugg_text" name="suggestion" required></textarea>
            </div>
            <div class="cese-form-row">
                <label for="sugg_domaine">Domaine concerné</label>
                <select id="sugg_domaine" name="domaine">
                    <option>Économique</option>
                    <option>Social</option>
                    <option>Environnemental</option>
                    <option>Éducatif</option>
                </select>
            </div>
            <button type="submit" class="cese-btn-submit">Envoyer ma suggestion</button>
        </form>
    </div>

    <?php if ($formMessage === 'consultation'): ?>
        <div class="cese-form-msg">Merci : votre contribution a bien été transmise (démonstration locale).</div>
    <?php endif; ?>
    <div id="formulaires" class="cese-form-block">
        <h2>Formulaire de participation à des consultations publiques</h2>
        <p class="desc">Participez aux consultations publiques organisées par le CESE.</p>
        <form method="post" action="index.php#formulaires">
            <input type="hidden" name="cese_consultation_form" value="1">
            <div class="cese-form-row">
                <label for="part_nom">Nom complet</label>
                <input type="text" id="part_nom" name="nom" required>
            </div>
            <div class="cese-form-row">
                <label for="part_email">Email</label>
                <input type="email" id="part_email" name="email" required>
            </div>
            <div class="cese-form-row">
                <label for="part_prof">Profession</label>
                <input type="text" id="part_prof" name="profession">
            </div>
            <div class="cese-form-row">
                <label for="part_contrib">Votre contribution</label>
                <textarea id="part_contrib" name="contribution" required></textarea>
            </div>
            <div class="cese-form-row">
                <label for="part_domaine">Domaine concerné</label>
                <select id="part_domaine" name="domaine">
                    <option>Économique</option>
                    <option>Social</option>
                    <option>Environnemental</option>
                    <option>Éducatif</option>
                </select>
            </div>
            <button type="submit" class="cese-btn-submit">Envoyer ma suggestion</button>
        </form>
    </div>

    <h2 class="cese-resources-title">Ressources pour mieux comprendre les missions du CESE</h2>
    <div class="cese-resources-grid">
        <div class="cese-resource-card">
            <h3>Guide du citoyen</h3>
            <p>Comprendre le rôle et les missions du CESE</p>
            <a class="cese-btn-outline" href="<?php echo htmlspecialchars(CESE_PORTAL_URL); ?>/">Télécharger</a>
        </div>
        <div class="cese-resource-card">
            <h3>Vidéos explicatives</h3>
            <p>Découvrez le CESE en vidéo</p>
            <a class="cese-btn-outline" href="<?php echo htmlspecialchars(CESE_PORTAL_URL); ?>/">Regarder</a>
        </div>
        <div class="cese-resource-card">
            <h3>FAQ</h3>
            <p>Questions fréquemment posées</p>
            <a class="cese-btn-outline" href="<?php echo htmlspecialchars(CESE_PORTAL_URL); ?>/contact/">Consulter</a>
        </div>
        <div class="cese-resource-card">
            <h3>Documents explicatifs</h3>
            <p>Brochures et documents informatifs</p>
            <a class="cese-btn-outline" href="<?php echo htmlspecialchars(CESE_PORTAL_URL); ?>/publications/">Télécharger</a>
        </div>
    </div>
</div>

<script src="js/cese-filters.js" defer></script>
<?php include 'includes/footer.php'; ?>
