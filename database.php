
<?php

$databaseFolder = __DIR__ . "/database";

if (!is_dir($databaseFolder)) {
    mkdir($databaseFolder, 0775, true);
}

$databasePath = $databaseFolder . "/visitor_slideshow.db";

try {

    $pdo = new PDO("sqlite:" . $databasePath);

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    $pdo->exec("PRAGMA foreign_keys = ON");
    $pdo->exec("PRAGMA journal_mode = WAL");

    // Visitors table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS visitors (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            email TEXT NOT NULL UNIQUE,
            visitor_token TEXT,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )
    ");

    // Add visitor_token to an existing database if missing
    $columns = $pdo->query("PRAGMA table_info(visitors)")
                   ->fetchAll(PDO::FETCH_COLUMN, 1);

    if (!in_array('visitor_token', $columns)) {
        $pdo->exec("ALTER TABLE visitors ADD COLUMN visitor_token TEXT");
    }

    // Give existing visitors a unique token
    $visitors = $pdo->query("
        SELECT id FROM visitors
        WHERE visitor_token IS NULL OR visitor_token = ''
    ")->fetchAll();

    foreach ($visitors as $visitor) {

        $token = bin2hex(random_bytes(32));

        $stmt = $pdo->prepare("
            UPDATE visitors
            SET visitor_token = ?
            WHERE id = ?
        ");

        $stmt->execute([$token, $visitor['id']]);
    }

    $pdo->exec("
        CREATE UNIQUE INDEX IF NOT EXISTS idx_visitor_token
        ON visitors(visitor_token)
    ");

    // Photos table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS photos (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            visitor_id INTEGER NOT NULL,
            filename TEXT NOT NULL,
            uploaded_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (visitor_id)
                REFERENCES visitors(id)
                ON DELETE CASCADE
        )
    ");

    // Consent table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS consents (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            visitor_id INTEGER NOT NULL,
            permission INTEGER NOT NULL DEFAULT 0,
            consent_date DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (visitor_id)
                REFERENCES visitors(id)
                ON DELETE CASCADE
        )
    ");

} catch (PDOException $e) {

    die("Database connection failed: " . $e->getMessage());

}

?>
