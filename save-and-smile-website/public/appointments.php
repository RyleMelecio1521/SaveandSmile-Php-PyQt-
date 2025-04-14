<?php 
$title = "Appointment";
ob_start();
include '../config/database.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $name = $_POST['name'] ?? '';
  $date = $_POST['date'] ?? '';

  if ($name && $date) {
    try {
      $stmt = $pdo->prepare("INSERT INTO appointments (patient_name, appointment_date) VALUES (?, ?)");
      $stmt->execute([$name, $date]);
      echo "<p class='success'>Appointment booked! Please wait for the confirmation email.</p>";
    } catch (PDOException $e) {
      echo "<p class='error'>Something went wrong. Please try again later.</p>";
    }
  }
}
?>

<h2>Book Appointment</h2>
<form method="POST">
  <label>Name: <input type="text" name="name" required></label><br>
  <label>Date: <input type="date" name="date" required></label><br>
  <button type="submit">Book</button>
</form>

<?php
$content = ob_get_clean();
include '../templates/template.php';
?>
