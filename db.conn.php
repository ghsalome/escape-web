<?php

$host = '127.0.0.1';
$db   = 'escape_room';
$user = 'bit_academy';
$pass = 'bit_academy';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];
try {
    $pdo = new PDO($dsn, $user, $pass, $options);


    $stmt = $pdo->query("SELECT @@version");
    $version = $stmt->fetchColumn();

} catch (PDOException $err) {
    error_log("Database connection problem: " . $err->getMessage());
    echo "Database connection problem. Please try again later.";
    exit();
}