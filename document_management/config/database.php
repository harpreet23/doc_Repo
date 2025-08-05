<?php
// config/database.php

require_once __DIR__ . '/constants.php';

/**
 * Establishes a PDO database connection.
 * @return PDO The PDO database connection object.
 * @throws PDOException If the connection fails.
 */
function getDbConnection() {
    try {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        return $pdo;
    } catch (PDOException $e) {
        // In a production environment, log the error and show a generic message.
        // For development, you can display the error.
        error_log('Database connection failed: ' . $e->getMessage());
        die('Database connection failed. Please try again later.');
    }
}
?>
