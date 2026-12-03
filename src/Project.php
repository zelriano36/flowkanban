<?php
/**
 * FlowProject - gestionnaire de projets collaboratif.
 * Copyright (C) 2026 Zelriano36
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */
class Project
{
    public function __construct(
        private int $id,
        private string $name,
        private ?string $description,
        private int $ownerId,
        private string $status,
        private ?string $createdAt = null,
        private string $visibility = 'private'
    ) {}

    public function getId(): int { return $this->id; }
    public function getName(): string { return $this->name; }
    public function getDescription(): ?string { return $this->description; }
    public function getOwnerId(): int { return $this->ownerId; }
    public function getStatus(): string { return $this->status; }
    public function getVisibility(): string { return $this->visibility; }
    public function isPublic(): bool { return $this->visibility === 'public'; }

    private static function fromRow(array $r): Project
    {
return new Project($r['id'], Crypto::decrypt($r['name']), Crypto::decrypt($r['description']),
    $r['owner_id'], $r['status'], $r['created_at'], $r['visibility'] ?? 'private');  
    }

    // Crée le projet et ajoute le créateur comme manager (transaction)
    public static function create(string $name, string $description, int $ownerId, string $visibility = 'private'): Project
    {
        $visibility = $visibility === 'public' ? 'public' : 'private';
        $pdo = Database::get();
        $pdo->beginTransaction();
        try {
            $st = $pdo->prepare('INSERT INTO project (name, description, owner_id, visibility) VALUES (?, ?, ?, ?)');
            $st->execute([$name, $description, $ownerId, $visibility]);
            $id = (int)$pdo->lastInsertId();

            $manager = ProjectRole::findByName('manager');
            $st = $pdo->prepare('INSERT INTO project_member (user_id, project_id, project_role_id) VALUES (?, ?, ?)');
$st->execute([Crypto::encrypt($name), Crypto::encrypt($description), $ownerId, $visibility]);
            $pdo->commit();
            return self::findById($id);
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public static function findById(int $id): ?Project
    {
        $st = Database::get()->prepare('SELECT * FROM project WHERE id = ?');
        $st->execute([$id]);
        $r = $st->fetch();
        return $r ? self::fromRow($r) : null;
    }

    public static function findForUser(int $userId): array
    {
        $sql = "SELECT p.*, pr.name AS my_role,
                       (SELECT COUNT(*) FROM task t WHERE t.project_id = p.id) AS total,
                       (SELECT COUNT(*) FROM task t WHERE t.project_id = p.id AND t.status = 'terminee') AS done
                FROM project p
                JOIN project_member pm ON pm.project_id = p.id
                JOIN project_role pr ON pr.id = pm.project_role_id
                WHERE pm.user_id = ?
                ORDER BY p.created_at DESC";
        $st = Database::get()->prepare($sql);
        $st->execute([$userId]);
return Crypto::decryptRows($st->fetchAll(), ['name', 'description']);
    }

    // Projets publics dont l'utilisateur n'est pas membre
    public static function findPublic(int $exceptUserId): array
    {
        $sql = "SELECT p.*, u.name AS owner_name,
                       (SELECT COUNT(*) FROM task t WHERE t.project_id = p.id) AS total,
                       (SELECT COUNT(*) FROM task t WHERE t.project_id = p.id AND t.status = 'terminee') AS done
                FROM project p
                JOIN `user` u ON u.id = p.owner_id
                WHERE p.visibility = 'public' AND p.status <> 'archive'
                  AND NOT EXISTS (SELECT 1 FROM project_member pm WHERE pm.project_id = p.id AND pm.user_id = ?)
                ORDER BY p.created_at DESC
                LIMIT 24";
        $st = Database::get()->prepare($sql);
        $st->execute([$exceptUserId]);
        return $st->fetchAll();
    }

    public function update(string $name, string $description, string $status, ?string $visibility = null): bool
    {
        $visibility = $visibility === null ? $this->visibility : ($visibility === 'public' ? 'public' : 'private');
        $st = Database::get()->prepare('UPDATE project SET name = ?, description = ?, status = ?, visibility = ? WHERE id = ?');
$st->execute([Crypto::encrypt($name), Crypto::encrypt($description), $status, $visibility, $this->id]);
    }

    public function delete(): bool
    {
        $this->removeBanner();
        $st = Database::get()->prepare('DELETE FROM project WHERE id = ?');
        return $st->execute([$this->id]);
    }

    public function isMember(int $userId): bool
    {
        return ProjectMember::find($userId, $this->id) !== null;
    }

    public function isManager(int $userId): bool
    {
        $m = ProjectMember::find($userId, $this->id);
        return $m !== null && $m['role'] === 'manager';
    }

    public function addMember(int $userId, string $roleName = 'membre'): bool
    {
        return ProjectMember::add($userId, $this->id, $roleName);
    }
    public function isOwner(int $userId): bool
    {
        return $userId === $this->ownerId;
    }
    public function removeMember(int $userId): bool
    {
        // Le créateur ne peut jamais être retiré
        if ($userId === $this->ownerId) {
            return false;
        }
        return ProjectMember::remove($userId, $this->id);
    }

    public function getMembers(): array { return ProjectMember::listByProject($this->id); }
    public function getTasks(): array { return Task::listByProject($this->id); }

    /* ---------- Bannière ---------- */
    public static function bannerFile(int $id): string
    {
        return dirname(__DIR__) . '/storage/banners/' . $id . '.jpg';
    }

    public static function bannerUrlFor(int $id): ?string
    {
        $f = self::bannerFile($id);
        return is_file($f) ? 'project_banner.php?id=' . $id . '&v=' . (int)@filemtime($f) : null;
    }

    public function hasBanner(): bool { return is_file(self::bannerFile($this->id)); }
    public function bannerUrl(): ?string { return self::bannerUrlFor($this->id); }

    public function removeBanner(): void
    {
        $f = self::bannerFile($this->id);
        if (is_file($f)) @unlink($f);
    }

    /** Renvoie un message d'erreur, ou null si tout s'est bien passé. */
    public function saveBanner(array $file): ?string
    {
        [$img, $err] = image_from_upload($file, 5 * 1048576, 16000000);
        if ($err !== null) return $err;

        $w = imagesx($img);
        $h = imagesy($img);
        $dw = 1200;
        $dh = 300;
        $ratio = $dw / $dh;
        if ($w / $h > $ratio) {
            $sh = $h; $sw = (int)round($h * $ratio); $sx = intdiv($w - $sw, 2); $sy = 0;
        } else {
            $sw = $w; $sh = (int)round($w / $ratio); $sx = 0; $sy = intdiv($h - $sh, 2);
        }
        $out = imagecreatetruecolor($dw, $dh);
        imagefill($out, 0, 0, imagecolorallocate($out, 255, 255, 255));
        imagecopyresampled($out, $img, 0, 0, $sx, $sy, $dw, $dh, $sw, $sh);
        imagedestroy($img);

        $dir = dirname(self::bannerFile($this->id));
        if (!is_dir($dir) && !@mkdir($dir, 0775, true)) {
            imagedestroy($out);
            return "Dossier storage/banners non inscriptible.";
        }
        $tmp = $dir . '/' . $this->id . '.tmp';
        $ok = @imagejpeg($out, $tmp, 82) && @rename($tmp, self::bannerFile($this->id));
        imagedestroy($out);
        return $ok ? null : "Enregistrement impossible (droits d'écriture sur storage/banners ?).";
    }
}