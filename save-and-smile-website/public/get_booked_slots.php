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

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['appointment_date'])) {
    try {
        include 'db.php';
        $stmt = $pdo->prepare("
            SELECT appointment_time
            FROM appointment
            WHERE appointment_date = :date
            AND status = 'approved';
        ");
        $stmt->execute(['date' => $_POST['appointment_date']]);
        $bookedTimes = $stmt->fetchAll(PDO::FETCH_COLUMN);
        echo json_encode(['booked_times' => $bookedTimes]);
    } catch (PDOException $e) {
        error_log("Database error: " . $e->getMessage());
        echo json_encode(['booked_times' => []]);
    }
}
?>
