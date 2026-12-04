<?php
function db(): PDO {
    $pdo = new PDO('sqlite:' . dirname(__DIR__) . '/guestbook.sqlite', null, null,
                   [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $pdo->exec('CREATE TABLE IF NOT EXISTS messages (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        author VARCHAR(50) NOT NULL,
        text VARCHAR(500) NOT NULL,
        created_at DATETIME NOT NULL DEFAULT (datetime(\'now\', \'localtime\')))');
    return $pdo;
}
