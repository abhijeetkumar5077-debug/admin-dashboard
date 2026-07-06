<?php
// db.php
// One shared PDO connection, included by every page that talks to the database.

$host = '127.0.0.1';
$dbname = 'admin_dashboard';
$user = 'root';      // change to your MySQL user
$pass = '';           // change to your MySQL password

$dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // throw on SQL errors instead of failing silently
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,        // rows come back as ['title' => ..., 'status' => ...]
    PDO::ATTR_EMULATE_PREPARES   => false,                   // use real prepared statements
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    // In a real app you wouldn't echo the raw error to users, but this is fine for local dev.
    die('Database connection failed: ' . $e->getMessage());
}