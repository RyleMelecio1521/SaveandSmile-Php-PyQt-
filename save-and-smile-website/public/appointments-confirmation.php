<?php
$title = "Appointment Confirmation";
ob_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_form'])) {
    
    $first_name = htmlspecialchars($_POST['first_name']);
    $last_name = htmlspecialchars($_POST['last_name']);
    $email = htmlspecialchars($_POST['email']);
    $services = isset($_POST['services']) ? implode(', ', $_POST['services']) : 'None';
    $appointmentDate = htmlspecialchars($_POST['appointment_date']);
    $appointmentTime = htmlspecialchars($_POST['appointment_time']);
} else {
    die('<h1>Error: Invalid Access</h1><p>You cannot access this page directly. Please submit the form properly.</p>');
}
?>
<link rel="stylesheet" href="./assets/styles/appointments.css">
<div class="ticket">
  <h2>Appointment Confirmed</h2>
  <p><strong>Name:</strong> <?php echo $name; ?></p>
  <p><strong>Email:</strong> <?php echo $email; ?></p>
  <p><strong>Services:</strong> <?php echo $services; ?></p>
  <p><strong>Date:</strong> <?php echo $appointmentDate; ?></p>
  <p><strong>Time:</strong> <?php echo $appointmentTime; ?></p>
  <p>Thank you for booking your appointment. We look forward to seeing you soon!</p>
  <form action="index.php" method="get">
    <button type="submit">Go to Homepage</button>
  </form>
</div>
<?php
$content = ob_get_clean();
include './assets/templates/template.php';
?>
