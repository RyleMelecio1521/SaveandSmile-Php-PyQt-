<?php
session_start();
$title = "Appointment Confirmation";
ob_start();

if (isset($_SESSION['appointment'])) {
    // Retrieve data from the session
    $firstName = $_SESSION['appointment']['first_name'] ?? '';
    $lastName = $_SESSION['appointment']['last_name'] ?? '';
    $middleName = $_SESSION['appointment']['middle_name'] ?? '';
    $address = $_SESSION['appointment']['address'] ?? '';
    $dob = $_SESSION['appointment']['dob'] ?? null;
    $contact = $_SESSION['appointment']['contact'] ?? '';
    $email = $_SESSION['appointment']['email'] ?? '';
    $medicalHistory = $_SESSION['appointment']['medical_history'] ?? [];
    $dentalHistory = $_SESSION['appointment']['dental_history'] ?? [];
    $servicesAvailed = $_SESSION['appointment']['services_availed'] ?? [];
    $appointmentDate = $_SESSION['appointment']['appointment_date'] ?? '';
    $appointmentTime = $_SESSION['appointment']['appointment_time'] ?? '';
    $remarks = $_SESSION['appointment']['remarks'] ?? '';
    $appointmentDateTimeFormatted = date('Y-m-d H:i:s', strtotime("$appointmentDate $appointmentTime"));
    $appointment_type = 'online';

    // Debugging output (optional)
    echo "<pre>";
    echo "First Name: " . var_export($firstName, true) . "\n";
    echo "Last Name: " . var_export($lastName, true) . "\n";
    echo "Middle Name: " . var_export($middleName, true) . "\n";
    echo "Address: " . var_export($address, true) . "\n";
    echo "Email: " . var_export($email, true) . "\n";
    echo "Contact: " . var_export($contact, true) . "\n";
    echo "Med History: " . var_export($medicalHistory, true) . "\n";
    echo "Dent History: " . var_export($dentalHistory, true) . "\n";
    echo "Services: " . var_export($servicesAvailed, true) . "\n";
    echo "Appointment Date: " . var_export($appointmentDateTimeFormatted, true) . "\n";
    echo "Remarks: " . var_export($remarks, true) . "\n";
    echo "Appointment Type: " . var_export($appointment_type, true) . "\n";
    echo "DOB: " . var_export($dob, true) . "\n";
    echo "</pre>";

    // Clear session data after confirmation
    unset($_SESSION['appointment']);
} else {
    // Redirect back to the form if accessed directly
    header('Location: appointments-index.php');
    exit;
}
?>

<div class="ticket">
    <h2>Appointment Confirmed</h2>
    <p><strong>Name:</strong> <?php echo htmlspecialchars($firstName . ' ' . $lastName); ?></p>
    <p><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></p>
    <p><strong>Services:</strong> <?php echo htmlspecialchars(implode(', ', $servicesAvailed)); ?></p>
    <p><strong>Medical History:</strong> <?php echo htmlspecialchars(implode(', ', $medicalHistory)); ?></p>
    <p><strong>Dental History:</strong> <?php echo htmlspecialchars(implode(', ', $dentalHistory)); ?></p>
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
