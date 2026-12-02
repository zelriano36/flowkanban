<?php
/**
 * FlowProject - gestionnaire de projets collaboratif.
 * Copyright (C) 2026 Zelriano36
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */
require __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/admin.php';
$admin = require_admin();
$pdo = Database::get();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = $_POST['action'] ?? '';
    $id = (int)($_POST['id'] ?? 0);
    if ($action === 'add') {
        $msg = trim($_POST['message'] ?? '');
        $level = in_array($_POST['level'] ?? '', ['info', 'success', 'warning'], true) ? $_POST['level'] : 'info';
        if ($msg === '' || mb_strlen($msg) > 300) {
            flash('Message invalide (1 à 300 caractères).');
        } else {
            $pdo->prepare('INSERT INTO announcement (message, level) VALUES (?, ?)')->execute([$msg, $level]);
            flash('Annonce publiée.');
        }
    } elseif ($action === 'toggle') {
        $pdo->prepare('UPDATE announcement SET is_active = 1 - is_active WHERE id = ?')->execute([$id]);
    } elseif ($action === 'delete') {
        $pdo->prepare('DELETE FROM announcement WHERE id = ?')->execute([$id]);
        flash('Annonce supprimée.');
    }
    header('Location: admin_announcements');
    exit;
}

$rows = $pdo->query('SELECT * FROM announcement ORDER BY id DESC')->fetchAll();
$pageTitle = 'Annonces';
include __DIR__ . '/../includes/header.php';
?>
<h2>Administration</h2>
<?php admin_tabs('admin_announcements'); ?>

<div class="card">
    <h3>Nouvelle annonce</h3>
    <form method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="add">
        <label for="message">Message (300 caractères maximum)</label>
        <input type="text" id="message" name="message" maxlength="300" required>
        <label for="level">Type</label>
        <select id="level" name="level">
            <option value="info">Information</option>
            <option value="success">Bonne nouvelle</option>
            <option value="warning">Avertissement</option>
        </select>
        <p><button type="submit">Publier</button></p>
        <p class="hint">Les 3 dernières annonces actives s'affichent en haut de toutes les pages.</p>
    </form>
</div>

<div class="card table-wrap">
<table class="table">
    <thead><tr><th>Message</th><th>Type</th><th>État</th><th>Date</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
        <tr>
            <td><?= e($r['message']) ?></td>
            <td><?= e($r['level']) ?></td>
            <td><?= $r['is_active'] ? 'Active' : 'Masquée' ?></td>
            <td><?= e(substr($r['created_at'], 0, 10)) ?></td>
            <td class="actions">
                <form method="post" class="inline">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="toggle">
                    <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                    <button type="submit" class="secondary small"><?= $r['is_active'] ? 'Masquer' : 'Afficher' ?></button>
                </form>
                <form method="post" class="inline" data-confirm="Supprimer cette annonce ?">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                    <button type="submit" class="danger small">Supprimer</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php if (!$rows): ?><p class="hint">Aucune annonce.</p><?php endif; ?>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>