<?php
/**
 * FlowProject - gestionnaire de projets collaboratif.
 * Copyright (C) 2026 Zelriano36
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */
final class Crypto
{
    private const PREFIX = 'enc:v1:';
    private static bool $loaded = false;
    private static ?string $key = null;

    private static function key(): ?string
    {
        if (self::$loaded) return self::$key;
        self::$loaded = true;

        $hex = (string)getenv('FLOWPROJECT_KEY');
        if ($hex === '') {
            $c = require __DIR__ . '/../config/config.php';
            $file = $c['crypto_key_file'] ?? '';
            if ($file === '') return self::$key = null; // chiffrement désactivé
            $hex = is_readable($file) ? trim((string)file_get_contents($file)) : '';
        }
        if (strlen($hex) !== 64 || !ctype_xdigit($hex)) {
            throw new RuntimeException('Clé de chiffrement introuvable ou invalide.');
        }
        return self::$key = hex2bin($hex);
    }

    public static function enabled(): bool
    {
        return self::key() !== null;
    }

    public static function encrypt(?string $plain): ?string
    {
        if ($plain === null || $plain === '') return $plain;
        $key = self::key();
        if ($key === null) return $plain;
        $nonce = random_bytes(SODIUM_CRYPTO_SECRETBOX_NONCEBYTES);
        return self::PREFIX . base64_encode($nonce . sodium_crypto_secretbox($plain, $nonce, $key));
    }

    public static function decrypt(?string $value): ?string
    {
        if ($value === null || $value === '' || strncmp($value, self::PREFIX, strlen(self::PREFIX)) !== 0) {
            return $value; // donnée en clair (ancienne ou chiffrement désactivé)
        }
        $key = self::key();
        if ($key === null) throw new RuntimeException('Données chiffrées mais aucune clé configurée.');
        $raw = base64_decode(substr($value, strlen(self::PREFIX)), true);
        $n = SODIUM_CRYPTO_SECRETBOX_NONCEBYTES;
        if ($raw === false || strlen($raw) < $n + SODIUM_CRYPTO_SECRETBOX_MACBYTES) return '[illisible]';
        $plain = sodium_crypto_secretbox_open(substr($raw, $n), substr($raw, 0, $n), $key);
        return $plain === false ? '[illisible]' : $plain;
    }

    public static function decryptRow(array $row, array $fields): array
    {
        foreach ($fields as $f) {
            if (array_key_exists($f, $row)) $row[$f] = self::decrypt($row[$f]);
        }
        return $row;
    }

    public static function decryptRows(array $rows, array $fields): array
    {
        return array_map(fn($r) => self::decryptRow($r, $fields), $rows);
    }
}