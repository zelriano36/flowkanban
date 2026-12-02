<?php
/**
 * FlowProject - gestionnaire de projets collaboratif.
 * Copyright (C) 2026 Zelriano36
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */
function site_name(): string
{
    return SiteSetting::get('site_name', 'FlowProject');
}

function branding_dir(): string
{
    return dirname(__DIR__) . '/storage/branding';
}

function branding_has(string $key): bool
{
    return is_file(branding_dir() . '/' . $key . '.png');
}

function branding_url(string $key): string
{
    return 'site_asset.php?f=' . $key . '&v=' . (int)@filemtime(branding_dir() . '/' . $key . '.png');
}

function branding_remove(string $key): void
{
    $f = branding_dir() . '/' . $key . '.png';
    if (is_file($f)) {
        @unlink($f);
    }
}

function branding_save(string $key, $img, int $max, bool $square): bool
{
    $w = imagesx($img);
    $h = imagesy($img);
    if ($square) {
        $s = min($w, $h);
        $sx = intdiv($w - $s, 2);
        $sy = intdiv($h - $s, 2);
        $sw = $sh = $s;
        $dw = $dh = $max;
    } else {
        $r = min(1, $max / max($w, $h));
        $sx = $sy = 0;
        $sw = $w;
        $sh = $h;
        $dw = max(1, (int)round($w * $r));
        $dh = max(1, (int)round($h * $r));
    }
    $out = imagecreatetruecolor($dw, $dh);
    imagealphablending($out, false);
    imagesavealpha($out, true);
    imagefill($out, 0, 0, imagecolorallocatealpha($out, 0, 0, 0, 127));
    imagecopyresampled($out, $img, 0, 0, $sx, $sy, $dw, $dh, $sw, $sh);

    $dir = branding_dir();
    if (!is_dir($dir) && !@mkdir($dir, 0775, true)) {
        imagedestroy($out);
        return false;
    }
    $tmp = $dir . '/' . $key . '.tmp';
    $ok = @imagepng($out, $tmp) && @rename($tmp, $dir . '/' . $key . '.png');
    imagedestroy($out);
    return $ok;
}

/** Renvoie un message d'erreur, ou null si tout s'est bien passé. */
function branding_handle_upload(string $key, array $file, int $max, bool $square): ?string
{
    [$img, $err] = image_from_upload($file, 2 * 1048576, 16000000);
    if ($err !== null) {
        return $err;
    }
    $ok = branding_save($key, $img, $max, $square);
    imagedestroy($img);
    return $ok ? null : "Enregistrement impossible (droits d'écriture sur storage/branding ?).";
}
function active_announcements(): array
{
    try {
        return Database::get()->query(
            "SELECT id, message, level FROM announcement WHERE is_active = 1 ORDER BY id DESC LIMIT 3"
        )->fetchAll();
    } catch (Throwable $e) {
        return [];
    }
}

function maintenance_guard(): void
{
    if (SiteSetting::get('maintenance', '0') !== '1') return;
    $script = basename($_SERVER['SCRIPT_NAME'] ?? '');
    if (in_array($script, ['login.php', 'logout.php', 'site_asset.php'], true)) return;
    $u = current_user();
    if ($u) {
        require_once __DIR__ . '/admin.php';
        if (is_admin($u->getId())) return;
    }
    http_response_code(503);
    header('Retry-After: 3600');
    $msg = SiteSetting::get('maintenance_message', 'Le site est en maintenance. Revenez bientôt.');
    echo '<!DOCTYPE html><html lang="fr"><head><meta charset="UTF-8">'
       . '<meta name="viewport" content="width=device-width, initial-scale=1">'
       . '<title>Maintenance · ' . e(site_name()) . '</title>'
       . '<link rel="stylesheet" href="assets/css/style.css"></head><body>'
       . '<main class="container"><div class="card form-card"><h2>🛠 Maintenance</h2><p>'
       . e($msg) . '</p><p><a href="login">Connexion administrateur</a></p></div></main></body></html>';
    exit;
}