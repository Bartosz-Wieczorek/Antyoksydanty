<?php
// Initialize SQLite Database using PHP PDO
$config = require __DIR__ . '/config/db.php';

try {
    if (isset($config['driver']) && $config['driver'] === 'sqlite') {
        $dsn = "sqlite:{$config['dbname']}";
    } else {
        die("Error: Config is not set to SQLite driver.\n");
    }

    $pdo = new PDO($dsn, null, null, $config['options']);
    $pdo->exec("PRAGMA foreign_keys = ON;");
    
    echo "Connected to SQLite database at: {$config['dbname']}\n";

    // Read Schema
    $schemaFile = __DIR__ . '/sql/schema.sql';
    if (!file_exists($schemaFile)) {
        die("Error: Schema file not found at $schemaFile\n");
    }

    $sql = file_get_contents($schemaFile);
    
    // Execute Schema
    // Splitting by ; might be safer if PDO doesn't handle multiple statements well in all drivers, 
    // but SQLite typically handles exec() with multiple statements.
    $pdo->exec($sql);
    
    echo "Database initialized successfully.\n";
    
    // Verify
    $stmt = $pdo->query("SELECT name FROM sqlite_master WHERE type='table';");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    echo "Tables created: " . implode(", ", $tables) . "\n";

} catch (PDOException $e) {
    die("DB Error: " . $e->getMessage() . "\n");
}
