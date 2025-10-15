<?php
require_once 'config.php'; // Database configuration

class Database {
    private $pdo;

    public function __construct() {
        global $dsn, $pdoOptions; // Ensure DSN and options are available
        try {
            $this->pdo = new PDO($dsn, PARAMS['USER'], PARAMS['PASS'], $pdoOptions);
        } catch (PDOException $e) {
            die("Database connection failed: " . $e->getMessage());
        }
    }

    public function query($sql, $params = []) {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    public function fetchAll($sql, $params = []) {
        return $this->query($sql, $params)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function fetch($sql, $params = []) {
        return $this->query($sql, $params)->fetch(PDO::FETCH_ASSOC);
    }

    public function execute($sql, $params = []) {
        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt->rowCount(); // Return the number of affected rows
        } catch (PDOException $e) {
            // Handle error
            echo "Database error: " . $e->getMessage();
            return false; // Indicate failure
        }
    }
}
?>
