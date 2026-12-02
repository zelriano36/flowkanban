<?php
/**
 * FlowProject - gestionnaire de projets collaboratif.
 * Copyright (C) 2026 Zelriano36
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */
require __DIR__ . '/../includes/bootstrap.php';
$user = require_login();

$errors = [];
$name = $description = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if ($name === '' || mb_strlen($name) > 150) $errors[] = 'Nom invalide (1 à 150 caractères).';
    if (mb_strlen($description) > 5000) $errors[] = 'Description trop longue.';

    if (!$errors) {
        $visibility = ($_POST['visibility'] ?? '') === 'public' ? 'public' : 'private';
        $project = Project::create($name, $description, $user->getId());
        flash('Projet créé.');
        header('Location: project?id=' . $project->getId());
        exit;
    }
}

$pageTitle = 'Nouveau projet';
include __DIR__ . '/../includes/header.php';
?>
<div class="card form-card">
    <h2>Nouveau projet</h2>
    <?php foreach ($errors as $err): ?><div class="error"><?= e($err) ?></div><?php endforeach; ?>
    <form method="post">
        <?= csrf_field() ?>
        <label for="name">Nom</label>
        <input type="text" id="name" name="name" value="<?= e($name) ?>" required>
        <label for="description">Description</label>
        <textarea id="description" name="description" rows="4"><?= e($description) ?></textarea>
        <label for="visibility">Visibilité</label>
<select id="visibility" name="visibility">
    <option value="private">Privé (membres uniquement)</option>
    <option value="public">Public (lecture seule pour les connectés)</option>
</select>
        <p><button type="submit">Créer le projet</button></p>
    </form>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>