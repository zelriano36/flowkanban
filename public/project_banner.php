<?php
/**
 * FlowProject - gestionnaire de projets collaboratif.
 * Copyright (C) 2026 Zelriano36
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */
require __DIR__ . '/../includes/bootstrap.php';
$user = require_login();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$project = $id ? Project::findById($id) : null;
if (!$project || !($project->isPublic() || $project->isMember($user->getId()))) {
    http_response_code(404);
    exit;
}
$file = Project::bannerFile($project->getId());
if (!is_file($file)) {
    http_response_code(404);
    exit;
}
session_write_close();

$size = filesize($file);
$etag = '"b' . $project->getId() . '-' . filemtime($file) . '-' . $size . '"';
header('Content-Type: image/jpeg');
header('Cache-Control: private, max-age=604800');
header('ETag: ' . $etag);
if (($_SERVER['HTTP_IF_NONE_MATCH'] ?? '') === $etag) {
    http_response_code(304);
    exit;
}
header('Content-Length: ' . $size);
readfile($file);