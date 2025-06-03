<?php

$host = 'aws-0-ap-southeast-1.pooler.supabase.com'; // Supabase host
$port = '6543'; // Supabase port
$db   = 'postgres'; // Supabase database name
$user = 'postgres.mlwsqopgxpkqcisbpbhx'; // Supabase username
$pass = 'Tirolpanot'; // Supabase password

// Create the DSN (Data Source Name)
$dsn = "pgsql:host=$host;port=$port;dbname=$db;sslmode=require";

try {
    // Create a new PDO instance
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
    echo "✅ Connected to Supabase DB!";
} catch (PDOException $e) {
    die("❌ Connection failed: " . $e->getMessage());
}

?>