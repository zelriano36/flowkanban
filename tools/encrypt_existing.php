<?php
if (PHP_SAPI !== 'cli') { exit("Ligne de commande uniquement.\n"); }
spl_autoload_register(function (string $c) {
    $f = __DIR__ . '/../src/' . $c . '.php';
    if (is_file($f)) require $f;
});
if (!Crypto::enabled()) { exit("Aucune clé configurée (crypto_key_file).\n"); }

$pdo = Database::get();
$targets = [
    'project'         => ['id', ['name', 'description']],
    'task'            => ['id', ['name', 'description']],
    'subtask'         => ['id', ['title']],
    'project_link'    => ['id', ['title', 'url']],
    'project_message' => ['id', ['body']],
];

$pdo->beginTransaction();
foreach ($targets as $table => [$pk, $cols]) {
    $rows = $pdo->query("SELECT `$pk`, `" . implode('`, `', $cols) . "` FROM `$table`")->fetchAll();
    $n = 0;
    foreach ($rows as $r) {
        $set = [];
        $vals = [];
        foreach ($cols as $c) {
            $v = $r[$c];
            if ($v !== null && $v !== '' && strncmp($v, 'enc:v1:', 7) !== 0) {
                $set[] = "`$c` = ?";
                $vals[] = Crypto::encrypt($v);
            }
        }
        if ($set) {
            $vals[] = $r[$pk];
            $pdo->prepare("UPDATE `$table` SET " . implode(', ', $set) . " WHERE `$pk` = ?")->execute($vals);
            $n++;
        }
    }
    echo "$table : $n ligne(s) chiffrée(s)\n";
}
$pdo->commit();
echo "Terminé.\n";