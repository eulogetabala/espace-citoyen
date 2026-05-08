<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?php
$redirect = $this->data['redirect'] ?? 'index.php';
?>

<div class="cese-auth-wrap">
    <div class="cese-auth-box">
        <h2>Inscription</h2>

        <?php if (isset($validation)): ?>
            <div class="cese-alert cese-alert-error">
                <?= $validation->listErrors() ?>
            </div>
        <?php endif; ?>

        <?php if (session()->has('success')): ?>
            <div class="cese-alert cese-alert-success">
                <?= session()->getFlashdata('success') ?>
                <p style="margin:0.75rem 0 0;"><a href="<?= base_url('login') . ($redirect !== 'index.php' ? '?redirect=' . urlencode($redirect) : '') ?>" style="color:var(--cese-green);text-decoration:underline;">Se connecter</a></p>
            </div>
        <?php endif; ?>

        <?php if (!session()->has('success')): ?>
        <form action="<?= base_url('register') ?>" method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="redirect" value="<?= esc($redirect) ?>">
            <div class="cese-form-row">
                <label for="nom">Nom</label>
                <input type="text" id="nom" name="nom" autocomplete="family-name" value="<?= set_value('nom') ?>" required>
            </div>
            <div class="cese-form-row">
                <label for="prenom">Prénom</label>
                <input type="text" id="prenom" name="prenom" autocomplete="given-name" value="<?= set_value('prenom') ?>" required>
            </div>
            <div class="cese-form-row">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" autocomplete="email" placeholder="votre@email.com" value="<?= set_value('email') ?>" required>
            </div>
            <div class="cese-form-row">
                <label for="nationality">Nationalité</label>
                <input type="text" id="nationality" name="nationality" autocomplete="country-name" placeholder="Ex. Congolaise, Marocaine…" value="<?= set_value('nationality') ?>" required>
            </div>
            <div class="cese-form-row">
                <label for="profession">Profession</label>
                <input type="text" id="profession" name="profession" autocomplete="organization-title" value="<?= set_value('profession') ?>" required>
            </div>
            <div class="cese-form-row">
                <label for="password">Mot de passe</label>
                <input type="password" id="password" name="password" autocomplete="new-password" minlength="6" required>
            </div>
            <button type="submit" class="cese-btn-submit" style="width:100%;">Créer mon compte</button>
        </form>
        <?php endif; ?>

        <p style="text-align:center;margin-top:1.25rem;font-size:0.9rem;color:var(--cese-muted);">
            Déjà un compte ? <a href="<?= base_url('login') . ($redirect !== 'index.php' ? '?redirect=' . urlencode($redirect) : '') ?>" style="color:var(--cese-green);font-weight:600;">Se connecter</a>
        </p>
    </div>
</div>

<?= $this->endSection() ?>
