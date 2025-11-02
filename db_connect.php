<?php
// db_connect.php — reusable PDO connection
// NOTE: These credentials were provided by the student for the class server.
$host = 'localhost';
$db   = 'sherd_Lykos45';
$user = 'sherd_Lykos45';
$pass = 'fxti2;%zgN4Z';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    exit('Database connection failed: ' . htmlspecialchars($e->getMessage()));
}

