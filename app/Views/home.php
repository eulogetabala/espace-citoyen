<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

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
            $st = $item['status'] ?? 'open';
            $th = $item['theme_slug'] ?? '';
            $app = (int) ($item['appreciations'] ?? 0);
            $dataTitle = strtolower(html_entity_decode($item['title'] ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            $responses = (int) ($item['nb_responses'] ?? 0);
            $participants = (int) ($item['nb_participants'] ?? 0);
            $statusColor = $st === 'closed' ? 'var(--cese-stat-red)' : 'var(--cese-stat-green)';
            $statusLabel = $st === 'closed' ? 'Terminée' : 'En cours';
        ?>
        <div class="cese-card cese-grid-item cese-card--clickable"
             data-href="<?= base_url('consultation/' . $item['id']) ?>"
             data-title="<?= esc($dataTitle) ?>"
             data-status="<?= esc($st) ?>"
             data-themes="<?= esc($th) ?>">
            <div class="cese-card-image" style="background-image: url('<?= esc($item['image_url']) ?>');"></div>
            <div class="cese-card-content">
                <h3 class="cese-card-title">
                    <a href="<?= base_url('consultation/' . $item['id']) ?>"><?= esc($item['title']) ?></a>
                </h3>
                <div class="cese-card-stats">
                    <div class="cese-stat-line">
                        <span class="dashicons dashicons-format-chat" style="color:#28a745;"></span>
                        <span><?= $responses ?> Réponse(s)</span>
                    </div>
                    <div class="cese-stat-line">
                        <span class="dashicons dashicons-thumbs-up" style="color:#28a745;"></span>
                        <span><?= $app ?> Appréciation(s)</span>
                    </div>
                    <div class="cese-stat-line">
                        <span class="dashicons dashicons-admin-users" style="color:#28a745;"></span>
                        <span><?= $participants ?> Participant(s)</span>
                    </div>
                </div>
            </div>
            <div class="cese-card-footer">
                <span class="cese-status-indicator" style="color: <?= $statusColor ?>;">
                    <span class="dashicons dashicons-clock"></span>
                    <?= esc($statusLabel) ?>
                </span>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <?php if ($pager): ?>
        <div class="cese-pagination-wrapper">
            <?= $pager->links('default', 'cese_pagination') ?>
        </div>
    <?php endif; ?>
</div>

<div class="cese-espace-bottom">
    <div class="cese-espace-intro">
        <h2>Espace Citoyen</h2>
        <p class="cese-sub">Participez aux débats publics</p>
    </div>

    <section id="syntheses-actualites" class="cese-syntheses-block" aria-labelledby="syntheses-actualites-title">
        <h2 id="syntheses-actualites-title" class="cese-syntheses-title">Synthèse et actualités</h2>
        <p class="cese-syntheses-lead">Retrouvez toutes les actualités, synthèses et rapports du Conseil Économique Social et Environnemental sur notre site officiel : <a href="https://cese.cg/" target="_blank" rel="noopener noreferrer">cese.cg</a>.</p>
    </section>
</div>

<?= $this->endSection() ?>
