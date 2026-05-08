<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?php
$redirect = $this->data['redirect'] ?? 'index.php';
?>

<div class="cese-auth-wrap">
    <div class="cese-auth-box">
        <h2>Connexion</h2>

        <?php if (!empty($error)): ?>
            <div class="cese-alert cese-alert-error"><?= esc($error) ?></div>
        <?php endif; ?>

        <?php if (session()->has('success')): ?>
            <div class="cese-alert cese-alert-success"><?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>

        <form action="<?= base_url('login') ?>" method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="redirect" value="<?= esc($redirect) ?>">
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
            Pas encore de compte ? <a href="<?= base_url('register') . ($redirect !== 'index.php' ? '?redirect=' . urlencode($redirect) : '') ?>" style="color:var(--cese-green);font-weight:600;">S'inscrire</a>
        </p>
    </div>
</div>

<?= $this->endSection() ?>
