<?php
// userModel.php — data access logic using prepared statements
include_once __DIR__ . '/db_connect.php';

/**
 * Fetch all users from the `users` table.
 * Returns an array of rows with keys: id, name, email.
 */
function getAllUsers(PDO $pdo): array {
    $sql = "SELECT id, name, email FROM users ORDER BY id ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll();
}

