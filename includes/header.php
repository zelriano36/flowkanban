<?php
/**
 * FlowProject - gestionnaire de projets collaboratif.
 * Copyright (C) 2026 Zelriano36
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */
$user = current_user();
require_once __DIR__ . '/admin.php';
$assets     = dirname(__DIR__) . '/public/assets';
$siteName   = site_name();
[$season, $themeDef, $bgVideo] = active_theme();
$themeColor = SiteSetting::get('theme_color', '#4f46e5');
$ogDesc     = SiteSetting::get('site_description', 'Gérez vos projets, vos tâches et vos équipes avec un tableau kanban, un chat de projet et des liens partagés.');
$scheme  = ((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
         || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https') ? 'https' : 'http';
$baseUrl = $scheme . '://' . $_SERVER['HTTP_HOST'] . rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
$announcements = active_announcements();
?>
<!DOCTYPE html>
<html lang="fr"<?= $season ? ' data-season="' . e($season) . '"' : '' ?>>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e(isset($pageTitle) ? $pageTitle . ' · ' . $siteName : $siteName) ?></title>
    <meta name="description" content="<?= e($ogDesc) ?>">
    <meta name="theme-color" content="<?= e($themeColor) ?>">
    <?php if (branding_has('favicon')): ?>
    <link rel="icon" type="image/png" href="<?= e(branding_url('favicon')) ?>">
    <?php endif; ?>
    <link rel="stylesheet" href="assets/css/style.css?v=<?= (int)@filemtime($assets . '/css/style.css') ?>">
    <script src="assets/js/theme.js?v=<?= (int)@filemtime($assets . '/js/theme.js') ?>"></script>
    <script src="assets/js/app.js?v=<?= (int)@filemtime($assets . '/js/app.js') ?>" defer></script>
    <?php if ($bgVideo): ?>
<script src="assets/js/theme-video.js?v=<?= (int)@filemtime($assets . '/js/theme-video.js') ?>" defer></script>
<?php endif; ?>
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?= e($siteName) ?>">
    <meta property="og:title" content="<?= e($siteName) ?>">
    <meta property="og:description" content="<?= e($ogDesc) ?>">
    <meta property="og:url" content="<?= e($scheme . '://' . $_SERVER['HTTP_HOST'] . strtok($_SERVER['REQUEST_URI'], '?')) ?>">
    <?php if (branding_has('logo')): ?>
    <meta property="og:image" content="<?= e($baseUrl . '/' . branding_url('logo')) ?>">
    <?php endif; ?>
</head>
<body>
    <?php if ($bgVideo): ?>
<div class="bg-video" id="bg-video" data-video="<?= e($bgVideo['src']) ?>" aria-hidden="true">
    <?php if ($bgVideo['poster']): ?><img src="<?= e($bgVideo['poster']) ?>" alt=""><?php endif; ?>
</div>
<?php endif; ?>
<?php foreach ($announcements as $a): ?>
<div class="announce <?= e($a['level']) ?>"><?= e($a['message']) ?></div>
<?php endforeach; ?>
<header class="topbar">
    <a class="brand" href="index">
        <?php if (branding_has('logo')): ?>
            <img class="brand-logo" src="<?= e(branding_url('logo')) ?>" alt="">
        <?php else: ?>◆<?php endif; ?>
        <span><?= e($siteName) ?></span>
    </a>
    <nav>
        <?php if ($user && is_admin($user->getId())): ?>
            <a href="admin">Admin</a>
        <?php endif; ?>
        <?php if ($bgVideo): ?>
<button type="button" id="bg-toggle" class="ghost-btn small" hidden>⏸ Vidéo</button>
<?php endif; ?>
        <select id="theme-select" class="theme-select" aria-label="Thème">
            <option value="auto">🖥️ Système</option>
            <option value="light">☀️ Clair</option>
            <option value="dark">🌙 Sombre</option>
        </select>
        <?php if ($user): ?>
            <?php $myProjects = Project::findForUser($user->getId()); ?>
            <details class="dropdown">
                <summary>Mes projets<?= $myProjects ? ' (' . count($myProjects) . ')' : '' ?></summary>
                <div class="dropdown-menu">
                    <?php foreach ($myProjects as $mp): ?>
                    <a href="project?id=<?= (int)$mp['id'] ?>"><?= e($mp['name']) ?></a>
                    <?php endforeach; ?>
                    <?php if (!$myProjects): ?><span class="hint">Aucun projet</span><?php endif; ?>
                </div>
            </details>
            <a class="btn small" href="project_new">+ Projet</a>
            <a class="me" href="profile" title="Voir le profil">
                <?= avatar($user->getName(), $user->getAvatarColor(), '', $user->getId()) ?>
                <span class="me-label">Voir le profil</span>
            </a>
            <form method="post" action="logout" class="inline">
                <?= csrf_field() ?>
                <button type="submit" class="ghost-btn small">Déconnexion</button>
            </form>
        <?php else: ?>
            <a href="login">Connexion</a>
            <a class="btn small" href="register">Inscription</a>
        <?php endif; ?>
    </nav>
</header>
<main class="container">
<?php if ($m = flash()): ?>
    <div class="alert"><?= e($m) ?></div>
<?php endif; ?>