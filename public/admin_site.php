<?php
/**
 * FlowProject - gestionnaire de projets collaboratif.
 * Copyright (C) 2026 Zelriano36
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */
require __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/admin.php';
$admin = require_admin();

$seasons = array_map(fn($t) => $t['label'], site_themes());
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $msgs = [];

    if (($_POST['section'] ?? '') === 'settings') {
        $desc = trim($_POST['site_description'] ?? '');
        if (mb_strlen($desc) > 200) $msgs[] = 'Description trop longue (200 caractères maximum).';
        else SiteSetting::set('site_description', $desc);

        $color = trim($_POST['theme_color'] ?? '');
        if (preg_match('/^#[0-9a-fA-F]{6}$/', $color)) SiteSetting::set('theme_color', strtolower($color));
        else $msgs[] = 'Couleur invalide (format #rrggbb).';

        $gh = trim($_POST['github_url'] ?? '');
        if ($gh === '' || preg_match('#^https://github\.com/[\w.\-]+(/[\w.\-]+)?/?$#i', $gh)) SiteSetting::set('github_url', $gh);
        else $msgs[] = 'Lien GitHub invalide (https://github.com/...).';

        $season = $_POST['season'] ?? '';
        if (array_key_exists($season, $seasons)) SiteSetting::set('season', $season);

        SiteSetting::set('maintenance', isset($_POST['maintenance']) ? '1' : '0');
        $mm = trim($_POST['maintenance_message'] ?? '');
        if (mb_strlen($mm) <= 300) SiteSetting::set('maintenance_message', $mm);
SiteSetting::set('legal_name', mb_substr(trim($_POST['legal_name'] ?? ''), 0, 120));
$le = trim($_POST['legal_email'] ?? '');
if ($le === '' || filter_var($le, FILTER_VALIDATE_EMAIL)) SiteSetting::set('legal_email', $le);
else $msgs[] = 'Email de contact invalide.';
        flash($msgs ? implode(' ', $msgs) : 'Réglages enregistrés.');
        header('Location: admin_site');
        exit;
    }

    $name = trim($_POST['site_name'] ?? '');
    if ($name === '' || mb_strlen($name) > 40) {
        $msgs[] = 'Nom invalide (1 à 40 caractères).';
    } else {
        SiteSetting::set('site_name', $name);
        $msgs[] = 'Nom enregistré.';
    }

    $specs = ['logo' => [512, false, 'Logo'], 'favicon' => [128, true, 'Icône']];
    foreach ($specs as $key => [$max, $square, $label]) {
        if (($_POST['remove_' . $key] ?? '') === '1') {
            branding_remove($key);
            $msgs[] = $label . ' réinitialisé.';
            continue;
        }
        $f = $_FILES[$key] ?? null;
        if ($f && ($f['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            $err = branding_handle_upload($key, $f, $max, $square);
            $msgs[] = $err ? $label . ' : ' . $err : $label . ' mis à jour.';
        }
    }
    flash(implode(' ', $msgs));
    header('Location: admin_site');
    exit;
}

$pageTitle = 'Apparence du site';
include __DIR__ . '/../includes/header.php';
?>
<h2>Administration</h2>
<?php admin_tabs('admin_site'); ?>

<div class="card">
    <h3>Apparence du site</h3>
    <form method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>

        <label for="site_name">Nom du site</label>
        <input type="text" id="site_name" name="site_name" maxlength="40" required value="<?= e(site_name()) ?>">

        <label for="logo">Logo (PNG, JPG ou WebP, 2 Mo maximum)</label>
        <?php if (branding_has('logo')): ?>
            <p><img src="<?= e(branding_url('logo')) ?>" alt="Logo actuel" class="preview-logo"></p>
            <label><input type="checkbox" name="remove_logo" value="1"> Revenir au logo par défaut</label>
        <?php endif; ?>
        <input type="file" id="logo" name="logo" accept="image/png,image/jpeg,image/webp">

        <label for="favicon">Icône de l'onglet (image carrée de préférence)</label>
        <?php if (branding_has('favicon')): ?>
            <p><img src="<?= e(branding_url('favicon')) ?>" alt="Icône actuelle" class="preview-icon"></p>
            <label><input type="checkbox" name="remove_favicon" value="1"> Revenir à l'icône par défaut</label>
        <?php endif; ?>
        <input type="file" id="favicon" name="favicon" accept="image/png,image/jpeg,image/webp">

        <p class="hint">Le logo est réduit à 512 px maximum. L'icône est recadrée en carré (128 px). La transparence des PNG est conservée.</p>
        <p><button type="submit">Enregistrer</button></p>
    </form>
</div>

<div class="card">
    <h3>Réglages du site</h3>
    <form method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="section" value="settings">

        <label for="site_description">Description (aperçu Discord et moteurs de recherche, 200 caractères)</label>
        <textarea id="site_description" name="site_description" rows="2" maxlength="200"><?= e(SiteSetting::get('site_description')) ?></textarea>

        <label for="theme_color">Couleur de la barre du navigateur (theme-color)</label>
        <input type="text" id="theme_color" name="theme_color" maxlength="7" value="<?= e(SiteSetting::get('theme_color', '#4f46e5')) ?>" placeholder="#4f46e5">

        <label for="github_url">Lien GitHub (facultatif)</label>
        <input type="url" id="github_url" name="github_url" maxlength="200" value="<?= e(SiteSetting::get('github_url')) ?>" placeholder="https://github.com/utilisateur/depot">

        <label for="season">Thème saisonnier</label>
        <select id="season" name="season">
            <?php foreach ($seasons as $k => $l): ?>
            <option value="<?= e($k) ?>" <?= SiteSetting::get('season') === $k ? 'selected' : '' ?>><?= e($l) ?></option>
            <?php endforeach; ?>
        </select>

        <label><input type="checkbox" name="maintenance" value="1" <?= SiteSetting::get('maintenance', '0') === '1' ? 'checked' : '' ?>> Activer le mode maintenance (les admins gardent l'accès)</label>
        <label for="maintenance_message">Message de maintenance</label>
        <input type="text" id="maintenance_message" name="maintenance_message" maxlength="300" value="<?= e(SiteSetting::get('maintenance_message')) ?>" placeholder="Le site est en maintenance. Revenez bientôt.">
<label for="legal_name">Éditeur du site (nom ou pseudo)</label>
<input type="text" id="legal_name" name="legal_name" maxlength="120" value="<?= e(SiteSetting::get('legal_name')) ?>">
<label for="legal_email">Email de contact (CGU, droits RGPD)</label>
<input type="email" id="legal_email" name="legal_email" maxlength="150" value="<?= e(SiteSetting::get('legal_email')) ?>">
        <p><button type="submit">Enregistrer les réglages</button></p>
    </form>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>