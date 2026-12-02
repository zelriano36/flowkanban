<?php
/**
 * FlowProject - gestionnaire de projets collaboratif.
 * Copyright (C) 2026 Zelriano36
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */
function site_themes(): array
{
    return [
        ''          => ['label' => 'Aucun'],
        'noel'      => ['label' => 'Noël (cheminée)',
                        'video' => 'assets/themes/noel/fireplace.mp4',
                        'poster' => 'assets/themes/noel/fireplace.jpg'],
        'halloween' => ['label' => 'Halloween'],
        'paques'    => ['label' => 'Pâques'],
    ];
}

/** Renvoie [clé du thème, définition, vidéo utilisable ou null]. */
function active_theme(): array
{
    $key = SiteSetting::get('season', '');
    $themes = site_themes();
    if ($key === '' || !isset($themes[$key])) {
        return ['', [], null];
    }
    $def = $themes[$key];
    $video = null;
    if (!empty($def['video'])) {
        $file = dirname(__DIR__) . '/public/' . $def['video'];
        if (is_file($file)) {
            $video = [
                'src'    => $def['video'] . '?v=' . (int)@filemtime($file),
                'poster' => $def['poster'] ?? null,
            ];
        }
    }
    return [$key, $def, $video];
}