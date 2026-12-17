<?php
// Private application data must remain outside the web document root.
function data_dir() {
    $dir = getenv('ALKARAMA_DATA_DIR') ?: sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'alkarama-local-requests';
    if (!is_dir($dir) && !mkdir($dir, 0700, true)) throw new RuntimeException('Stockage indisponible.');
    $resolved = realpath($dir);
    $root = realpath(__DIR__ . '/..');
    $prefix = strtolower($root . DIRECTORY_SEPARATOR);
    if (!$resolved || strtolower($resolved) === strtolower($root) || strpos(strtolower($resolved . DIRECTORY_SEPARATOR), $prefix) === 0) {
        throw new RuntimeException('Le stockage doit être placé hors du dossier public.');
    }
    return $resolved;
}
function db() {
    static $pdo;
    if ($pdo) return $pdo;
    $pdo = new PDO('sqlite:' . data_dir() . DIRECTORY_SEPARATOR . 'requests.sqlite');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec('PRAGMA busy_timeout=5000');
    $pdo->exec("CREATE TABLE IF NOT EXISTS requests (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        reference TEXT NOT NULL UNIQUE,
        kind TEXT NOT NULL CHECK(kind IN ('contact','registration')),
        received_at TEXT NOT NULL,
        status TEXT NOT NULL DEFAULT 'received' CHECK(status IN ('received','contact','processed')),
        search_text TEXT NOT NULL,
        payload TEXT NOT NULL,
        updated_at TEXT NOT NULL
    )");
    $pdo->exec('CREATE INDEX IF NOT EXISTS requests_status_date ON requests(status, received_at)');
    return $pdo;
}
function save_request(array $record) {
    $search = implode(' ', array_filter([$record['reference'], $record['nomComplet'] ?? '', $record['parentNom'] ?? '', $record['name'] ?? '', $record['email'] ?? '']));
    $stmt = db()->prepare('INSERT INTO requests(reference,kind,received_at,search_text,payload,updated_at) VALUES (?,?,?,?,?,?)');
    $stmt->execute([$record['reference'],$record['kind'],$record['received_at'],$search,json_encode($record,JSON_UNESCAPED_UNICODE),$record['received_at']]);
}
