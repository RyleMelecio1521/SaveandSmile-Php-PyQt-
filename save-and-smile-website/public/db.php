<?php
// db.php
$host = "aws-0-ap-southeast-1.pooler.supabase.com";
$port = "6543";
$dbname = "postgres";
$user = "postgres.ejuajxhkwzgugkihkvhi";
$password = "saveandsmile";

try {
    $dsn = "pgsql:host=$host;port=$port;dbname=$dbname";
    $pdo = new PDO($dsn, $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    echo "Connected to the database successfully!<br>";
    // $sql = "SELECT appointment_date FROM appointment WHERE status IN ('pending', 'approved')";
    // $stmt = $pdo->prepare($sql); // ✅ fixed here
    // $stmt->execute();
    // $appointments = $stmt->fetchAll();

    // $booked = [];
    // foreach ($appointments as $appt) {
    //     $date = date('Y-m-d', strtotime($appt['appointment_date']));
    //     $time = date('H:i:00', strtotime($appt['appointment_date']));

    //     if (!isset($booked[$date])) {
    //         $booked[$date] = [];
    //     }

    //     $booked[$date][] = $time;
    // }

    // echo "<pre>";
    // foreach ($booked as $date => $times) {
    //     echo "Date: $date\n";
    //     foreach ($times as $time) {
    //         echo "  - Time: $time\n";
    //     }
    // }
    // echo "</pre>";

} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
