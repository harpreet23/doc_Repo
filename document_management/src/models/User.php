<?php
// src/models/User.php

require_once __DIR__ . '/../../config/database.php';

class User {
    private $conn;
    private $table_name = "users";

    public function __construct() {
        $this->conn = getDbConnection();
    }

    /**
     * Finds a user by username.
     * @param string $username The username to search for.
     * @return array|false User data if found, false otherwise.
     */
    public function findByUsername($username) {
        $query = "SELECT id, username, password FROM " . $this->table_name . " WHERE username = :username LIMIT 0,1";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row;
    }

    /**
     * Creates a new user. (For initial setup/admin, not exposed via public form)
     * @param string $username The username.
     * @param string $password The plain text password to be hashed.
     * @return bool True on success, false on failure.
     */
    public function createUser($username, $password) {
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);

        $query = "INSERT INTO " . $this->table_name . " (username, password) VALUES (:username, :password)";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':password', $hashed_password);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>
