<?php
// filepath: c:\Users\Lenov\Desktop\Codes\git branch\save-and-smile-website\ver 1.3\src\utils\test-connection.php
require 'database.php';

try {
    $stmt = $pdo->query("SELECT 'Connection successful!' AS message");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo $result['message'];
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>