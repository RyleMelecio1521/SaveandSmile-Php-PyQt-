<?php
$title = "Appointment Confirmation";
ob_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_form'])) {
    $firstName = htmlspecialchars($_POST['first_name']);
    $lastName = htmlspecialchars($_POST['last_name']);
    $middleName = htmlspecialchars($_POST['middle_name']);
    $address = htmlspecialchars($_POST['address']);
    $dob = !empty($_POST['dob']) ? htmlspecialchars($_POST['dob']) : null;
    $contact = htmlspecialchars($_POST['contact']);
    $email = htmlspecialchars($_POST['email']);
    
    $medicalHistory = isset($_POST['medical_history']) ? $_POST['medical_history'] : [];
    $dentalHistory = isset($_POST['dental_history']) ? $_POST['dental_history'] : [];
    $lastDentalVisit = isset($_POST['last_dental_visit']) ? $_POST['last_dental_visit'] : null;

    $servicesAvailed = $_POST['services_availed'] ?? '';
    
    $appointmentDate = htmlspecialchars($_POST['appointment_date']);
    $appointmentTime = htmlspecialchars($_POST['appointment_time']);
    $remarks = htmlspecialchars($_POST['remarks']);
    $appointmentDateTimeFormatted = date('Y-m-d H:i:s', strtotime("$appointmentDate $appointmentTime"));
    $appointment_type = 'online';

    // Check for existing appointment at the same datetime
    $checkStmt = $pdo->prepare("SELECT COUNT(*) FROM appointment WHERE appointment_date = ?");
    $checkStmt->execute([$appointmentDateTimeFormatted]);
    $existingCount = $checkStmt->fetchColumn();

    if ($existingCount > 0) {
      // Redirect to step 5 with error and pass the appointment time
      $currentStep = 5; // Set this to the current step
      header("Location: appointments-new-form.php?error=booked&step=$currentStep&appointment_time=" . urlencode($appointmentTime));
      exit;
  }
    // echo "<pre>";
    // echo "First Name: " . var_export($firstName, true) . "\n";
    // echo "Last Name: " . var_export($lastName, true) . "\n";
    // echo "Email: " . var_export($email, true) . "\n";
    // echo "DOB: " . var_export($dob, true) . "\n";
    // echo "Contact: " . var_export($contact, true) . "\n";
    // echo "Appointment Date: " . var_export($appointmentDateTimeFormatted, true) . "\n";
    // echo "Services: " . var_export($servicesAvailed, true) . "\n";
    // echo "Remarks: " . var_export($remarks, true) . "\n";
    // echo "Appointment Type: " . var_export($appointment_type, true) . "\n";
    // echo "last_dental_visit: " . var_export($lastDentalVisit, true) . "\n";
    // echo "Dental History: ";
    // if (!empty($dentalHistory)) {
    //     echo implode(", ", $dentalHistory); // Join the dental history items with commas
    // } else {
    //     echo "No dental history selected."; // If empty, show a message
    // }
    // echo "</pre>";

    try {
      // Insert the appointment into the appointment table
      $sql = "INSERT INTO appointment (first_name, last_name, middle_name, email, contact, appointment_date, services_availed, remarks, status, appointment_type, DOB) 
              VALUES (:first_name, :last_name, :middle_name, :email, :contact, :appointment_date, :services, :remarks, 'pending', :appointment_type, :dob)";
      $stmt = $pdo->prepare($sql);
  
      // Bind the parameters
      $stmt->bindParam(':first_name', $firstName);
      $stmt->bindParam(':last_name', $lastName);
      $stmt->bindParam(':middle_name', $middleName);
      $stmt->bindParam(':email', $email);
      $stmt->bindParam(':contact', $contact);
      $stmt->bindParam(':appointment_date', $appointmentDateTimeFormatted);
      $stmt->bindParam(':services', $servicesAvailed);
      $stmt->bindParam(':remarks', $remarks);
      $stmt->bindParam(':appointment_type', $appointment_type);
      $stmt->bindValue(':dob', $dob, is_null($dob) ? PDO::PARAM_NULL : PDO::PARAM_STR);
      
      $stmt->execute();
  
      // Get the last inserted appointment ID
      $appointmentId = $pdo->lastInsertId();
  
      // Insert medical history
      $medicalSql = "INSERT INTO temp_medical_history (appointment_id, condition_name) VALUES (:appointment_id, :condition_name)";
      $medicalStmt = $pdo->prepare($medicalSql);
  
      foreach ($_POST['medical_history'] as $condition) {
          $medicalStmt->bindParam(':appointment_id', $appointmentId);
          $medicalStmt->bindParam(':condition_name', $condition);
          $medicalStmt->execute();
      }
  
      // Handle dental history
      if (!empty($_POST['dental_history'])) {
          // If dental history is provided, insert each record with the current date for visit_date
          $dentalSql = "INSERT INTO temp_dental_history (appointment_id, visit_date, procedure_done) 
                        VALUES (:appointment_id, :visit_date, :procedure_done)";
          $dentalStmt = $pdo->prepare($dentalSql);
  
          foreach ($_POST['dental_history'] as $procedure) {
              $visitDate = date('Y-m-d');  // Current date for visit date
  
              $dentalStmt->bindParam(':appointment_id', $appointmentId);
              $dentalStmt->bindParam(':visit_date', $visitDate);  // Set the visit_date to today's date
              $dentalStmt->bindParam(':procedure_done', $procedure);
              $dentalStmt->execute();
          }
      } else {
        $visitDate = null;  
        $dentalHistory = null; // Placeholder
    
        $dentalStmt = $pdo->prepare("
            INSERT INTO temp_dental_history (appointment_id, visit_date, procedure_done) 
            VALUES (:appointment_id, :visit_date, :procedure_done)
        ");
        $dentalStmt->bindValue(':appointment_id', $appointmentId, PDO::PARAM_INT);
        $dentalStmt->bindValue(':visit_date', null, PDO::PARAM_NULL);  // <-- bind NULL properly
        $dentalStmt->bindValue(':procedure_done', $dentalHistory, PDO::PARAM_STR);
        $dentalStmt->execute();
    }
  
  } catch (PDOException $e) {
      die("Error: " . $e->getMessage());
  }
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
