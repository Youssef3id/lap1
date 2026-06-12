<?php
require_once __DIR__ . '/config.php';

function db(): SQLite3 {
    static $db = null;
    if ($db !== null) return $db;

    $db = new SQLite3(DB_PATH);
    $db->exec("PRAGMA journal_mode=WAL;");

    $db->exec("CREATE TABLE IF NOT EXISTS users (
        id       INTEGER PRIMARY KEY AUTOINCREMENT,
        email    TEXT    UNIQUE NOT NULL,
        name     TEXT    NOT NULL,
        password TEXT    NOT NULL,
        role     TEXT    NOT NULL DEFAULT 'user'
    )");

    $db->exec("CREATE TABLE IF NOT EXISTS rate_limits (
        ip           TEXT    PRIMARY KEY,
        attempts     INTEGER NOT NULL DEFAULT 0,
        window_start INTEGER NOT NULL
    )");

    $exists = $db->querySingle("SELECT id FROM users WHERE email='j.martinez@vaultshare.local'");
    if (!$exists) {
        $hash = password_hash('letmein', PASSWORD_BCRYPT);
        $stmt = $db->prepare("INSERT INTO users (email, name, password, role) VALUES (?, ?, ?, 'user')");
        $stmt->bindValue(1, 'j.martinez@vaultshare.local');
        $stmt->bindValue(2, 'Jorge Martinez');
        $stmt->bindValue(3, $hash);
        $stmt->execute();
    }

    return $db;
}

function get_client_ip(): string {
    if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $parts = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
        return trim($parts[0]);
    }
    return $_SERVER['REMOTE_ADDR'];
}

function check_rate_limit(string $ip): bool {
    $db  = db();
    $now = time();
    $ip  = SQLite3::escapeString($ip);

    $row = $db->querySingle(
        "SELECT attempts, window_start FROM rate_limits WHERE ip='$ip'",
        true
    );

    if (!$row || ($now - (int)$row['window_start']) > RATE_LIMIT_WINDOW) {
        $db->exec("INSERT OR REPLACE INTO rate_limits (ip, attempts, window_start)
                   VALUES ('$ip', 1, $now)");
        return true;
    }

    if ((int)$row['attempts'] >= RATE_LIMIT_MAX) {
        return false;
    }

    $db->exec("UPDATE rate_limits SET attempts = attempts + 1 WHERE ip='$ip'");
    return true;
}
