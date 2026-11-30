
<?php

require_once "database.php";

echo "<h2>SQLite Database Connected Successfully!</h2>";

echo "<p>Database connection is working.</p>";

// Check database tables
$tables = $pdo->query("
    SELECT name FROM sqlite_master
    WHERE type = 'table'
")->fetchAll(PDO::FETCH_COLUMN);

echo "<h3>Created Tables:</h3>";

foreach ($tables as $table) {
    echo $table . "<br>";
}

?>
