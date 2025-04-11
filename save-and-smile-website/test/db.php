<?php
$host = 'localhost';
$db   = 'clinic_db';
$user = 'postgres';
$pass = 'ermitanyo'; // Change to your PostgreSQL password
$port = '5432'; // Default PostgreSQL port

$dsn = "pgsql:host=$host;port=$port;dbname=$db;";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    die("PostgreSQL connection failed: " . $e->getMessage());
}
?>
