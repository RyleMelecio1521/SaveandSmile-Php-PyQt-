<?php
$title = "Our Doctors";
ob_start();

require 'db.php';

$stmt = $pdo->query("SELECT name, specialty FROM doctors");

echo "<h2>Meet Our Doctors</h2>";
echo "<ul>";
while ($row = $stmt->fetch()) {
    echo "<li><strong>{$row['name']}</strong> - {$row['specialty']}</li>";
}
echo "</ul>";

$content = ob_get_clean();
include 'template.php';
