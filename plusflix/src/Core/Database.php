<?php

namespace Core;

use PDO;

class Database {
    private static $instance = null;
    private $pdo;

    private function __construct() {
        $config = require __DIR__ . '/../../config/db.php';
        
        if (isset($config['driver']) && $config['driver'] === 'sqlite') {
            $dsn = "sqlite:{$config['dbname']}";
        } else {
            // Fallback/Default to MySQL
            $host = $config['host'] ?? '127.0.0.1';
            $dbname = $config['dbname'] ?? 'plusflix';
            $dsn = "mysql:host={$host};dbname={$dbname};charset=utf8mb4";
        }

        $username = $config['username'] ?? null;
        $password = $config['password'] ?? null;
        
        try {
            $this->pdo = new PDO($dsn, $username, $password, $config['options']);
            // Enable foreign keys for SQLite
            if (isset($config['driver']) && $config['driver'] === 'sqlite') {
                $this->pdo->exec("PRAGMA foreign_keys = ON;");
            }
        } catch (\PDOException $e) {
            die("Database connection failed: " . $e->getMessage());
        }
    }

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getConnection() {
        return $this->pdo;
    }
    
    private function __clone() {}
    
    public function __wakeup() {
        throw new \Exception("Cannot unserialize a singleton.");
    }
}
