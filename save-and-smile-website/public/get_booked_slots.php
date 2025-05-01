<?php
include 'db.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

$sql = "SELECT appointment_date FROM appointment WHERE status IN ('pending', 'approved')";
$stmt = $pdo->prepare($sql);
$stmt->execute();
$appointments = $stmt->fetchAll();

$booked = [];
foreach ($appointments as $appt) {
    $date = date('Y-m-d', strtotime($appt['appointment_date']));
    $time = date('H:i:00', strtotime($appt['appointment_date']));

    if (!isset($booked[$date])) {
        $booked[$date] = [];
    }

    if (!in_array($time, $booked[$date])) {
        $booked[$date][] = $time;
    }
}

// Return JSON to frontend
header('Content-Type: application/json');
echo json_encode($booked);
?>
