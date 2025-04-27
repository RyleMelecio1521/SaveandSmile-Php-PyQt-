<?php
$title = "Appointment Confirmation";
ob_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_form'])) {
    // Retrieve data from POST
    $firstName = htmlspecialchars($_POST['first_name'] ?? '');
    $lastName = htmlspecialchars($_POST['last_name'] ?? '');
    $middleName = htmlspecialchars($_POST['middle_name'] ?? '');
    $address = htmlspecialchars($_POST['address'] ?? '');
    $dob = htmlspecialchars($_POST['dob'] ?? '');
    $contact = htmlspecialchars($_POST['contact'] ?? '');
    $email = htmlspecialchars($_POST['email'] ?? '');
    $medicalHistory = htmlspecialchars($_POST['medical_history'] ?? '');
    $dentalHistory = htmlspecialchars($_POST['dental_history'] ?? '');
    $servicesAvailed = htmlspecialchars($_POST['services_availed'] ?? '');
    $appointmentDate = htmlspecialchars($_POST['appointment_date'] ?? '');
    $appointmentTime = htmlspecialchars($_POST['appointment_time'] ?? '');
    $remarks = htmlspecialchars($_POST['remarks'] ?? '');
    $appointmentDateTimeFormatted = date('Y-m-d H:i:s', strtotime("$appointmentDate $appointmentTime"));
    $appointment_type = 'online';

    // Debugging output
    echo "<pre>";
    echo "First Name: " . var_export($firstName, true) . "\n";
    echo "Last Name: " . var_export($lastName, true) . "\n";
    echo "Email: " . var_export($email, true) . "\n";
    echo "Contact: " . var_export($contact, true) . "\n";
    echo "Appointment Date: " . var_export($appointmentDateTimeFormatted, true) . "\n";
    echo "Services: " . var_export($servicesAvailed, true) . "\n";
    echo "Remarks: " . var_export($remarks, true) . "\n";
    echo "Appointment Type: " . var_export($appointment_type, true) . "\n";
    echo "DOB: " . var_export($dob, true) . "\n";
    echo "Medical History: " . var_export($medicalHistory, true) . "\n";
    echo "Dental History: " . var_export($dentalHistory, true) . "\n";
    echo "</pre>";
} else {
    // Redirect back to the form if accessed directly
    header('Location: appointments-index.php');
    exit;
}
?>

<style>
body {
  font-family: Arial, sans-serif;
  background-color: #f4f4f4;
  margin: 0;
  padding: 0;
  display: flex;
  justify-content: center;
  align-items: center;
  height: 100vh;
}
.ticket {
  background: white;
  padding: 20px;
  border-radius: 8px;
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
  text-align: center;
  max-width: 400px;
  width: 100%;
}
.ticket h2 {
  margin-bottom: 20px;
  color: #007BFF;
}
.ticket p {
  margin: 10px 0;
  font-size: 16px;
  color: #333;
}
.ticket button {
  margin-top: 20px;
  padding: 10px 20px;
  background-color: #007BFF;
  color: white;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  font-size: 16px;
}
.ticket button:hover {
  background-color: #0056b3;
}
</style>

<div class="ticket">
<h2>Appointment Confirmed</h2>
<p><strong>Name:</strong> <?php echo htmlspecialchars($firstName . ' ' . $lastName); ?></p>
<p><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></p>
<p><strong>Services:</strong> <?php echo htmlspecialchars($servicesAvailed); ?></p>
<p><strong>Medical History:</strong> <?php echo htmlspecialchars($medicalHistory); ?></p>
<p><strong>Dental History:</strong> <?php echo htmlspecialchars($dentalHistory); ?></p>
<p><strong>Date:</strong> <?php echo htmlspecialchars($appointmentDate); ?></p>
<p><strong>Time:</strong> <?php echo htmlspecialchars($appointmentTime); ?></p>
<p><strong>Remarks:</strong> <?php echo htmlspecialchars($remarks); ?></p>
<p><strong>Appointment Type:</strong> Online</p> <!-- Display "Online" as hardcoded -->
<p>Thank you for booking your appointment. We look forward to seeing you soon!</p>
<form action="home.php" method="get">
  <button type="submit">Go to Homepage</button>
</form>
</div>

<?php
$content = ob_get_clean();
include './assets/templates/template.php';
?>