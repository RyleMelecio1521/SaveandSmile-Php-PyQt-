<?php
$title = "Appointment Confirmation";
ob_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_form'])) {
    // Sanitize and validate inputs
    $firstName = strtolower(htmlspecialchars($_POST['first_name']));
    $lastName = strtolower(htmlspecialchars($_POST['last_name']));
    $middleName = strtolower(htmlspecialchars($_POST['middle_name']));
    $address = strtolower(htmlspecialchars($_POST['address']));
    $dob = !empty($_POST['dob']) ? htmlspecialchars($_POST['dob']) : null;
    $contact = htmlspecialchars($_POST['contact']);
    $email = strtolower(htmlspecialchars($_POST['email']));
    $medical_history = isset($_POST['medical_history']) ? $_POST['medical_history'] : [];
    $dental_history = isset($_POST['dental_history']) ? $_POST['dental_history'] : [];
    $lastDentalVisit = isset($_POST['last_dental_visit']) ? htmlspecialchars($_POST['last_dental_visit']) : null;
    $servicesAvailed = htmlspecialchars($_POST['services_availed']);
    $remarks = strtolower(htmlspecialchars($_POST['remarks']));
    $appointmentDate = htmlspecialchars($_POST['appointment_date']);
    $appointmentTime = htmlspecialchars($_POST['appointment_time']);
    $appointment_type = 'online'; 
    
    // echo "<pre>";
    // echo "First Name: " . var_export($firstName, true) . "\n";
    // echo "Last Name: " . var_export($lastName, true) . "\n";
    // echo "Middle Name: " . var_export($middleName, true) . "\n";
    // echo "Email: " . var_export($email, true) . "\n";
    // echo "DOB: " . var_export($dob, true) . "\n";
    // echo "Contact: " . var_export($contact, true) . "\n";
    // echo "Address: " . var_export($address, true) . "\n";
    // echo "Appointment Date: " . var_export($appointmentDate, true) . "\n";
    // echo "Appointment Time: " . var_export($appointmentTime, true) . "\n";
    // echo "Services: " . var_export($servicesAvailed, true) . "\n";
    // echo "Remarks: " . var_export($remarks, true) . "\n";
    // echo "Appointment Type: " . var_export($appointment_type, true) . "\n";
    // echo "Last Dental Visit: " . var_export($lastDentalVisit, true) . "\n";

    // echo 'Medical History: ';
    // if (!empty($medical_history)) {
    //     echo implode(', ', $medical_history);
    // } else {
    //     echo 'None';
    // }

    // echo '<br>Dental History: ';
    // if (!empty($dental_history)) {
    //     echo implode(', ', $dental_history);
    // } else {
    //     echo 'None';
    // }
    // echo "</pre>";


    try {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM appointment WHERE appointment_date = ? AND appointment_time = ?");
        $stmt->execute([$appointmentDate, $appointmentTime]);
        $count = $stmt->fetchColumn();

        if ($count > 0) {
            die("This timeslot is already booked. Please choose a different time.");
        }

        // Insert the appointment into the database
        $sql = "INSERT INTO appointment (first_name, last_name, middle_name, email, contact, appointment_date, appointment_time, services_availed, remarks, status, appointment_type, DOB, address) 
                VALUES (:first_name, :last_name, :middle_name, :email, :contact, :appointment_date, :appointment_time, :services, :remarks, 'pending', :appointment_type, :dob, :address)";
        $stmt = $pdo->prepare($sql);

        // Bind parameters
        $stmt->bindParam(':first_name', $firstName);
        $stmt->bindParam(':last_name', $lastName);
        $stmt->bindParam(':middle_name', $middleName);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':contact', $contact);
        $stmt->bindParam(':appointment_date', $appointmentDate);
        $stmt->bindParam(':appointment_time', $appointmentTime);
        $stmt->bindParam(':services', $servicesAvailed);
        $stmt->bindParam(':remarks', $remarks);
        $stmt->bindParam(':appointment_type', $appointment_type);
        $stmt->bindValue(':dob', $dob, is_null($dob) ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $stmt->bindParam(':address', $address);

        $stmt->execute();

        // Get the last inserted appointment ID
        $appointmentId = $pdo->lastInsertId();

        // Insert medical history
        if (!empty($medical_history)) {
            $medicalSql = "INSERT INTO temp_medical_history (appointment_id, condition_name) VALUES (:appointment_id, :condition_name)";
            $medicalStmt = $pdo->prepare($medicalSql);

            foreach ($medical_history as $condition) {
                $medicalStmt->bindParam(':appointment_id', $appointmentId);
                $medicalStmt->bindParam(':condition_name', $condition);
                $medicalStmt->execute();
            }
        }

        // Insert dental history
        if (!empty($dental_history)) {
            $dentalSql = "INSERT INTO temp_dental_history (appointment_id, visit_date, procedure_done) 
                          VALUES (:appointment_id, :visit_date, :procedure_done)";
            $dentalStmt = $pdo->prepare($dentalSql);

            foreach ($dental_history as $procedure) {
                $visitDate = $lastDentalVisit ?: date('Y-m-d'); // Use last dental visit date or today's date
                $dentalStmt->bindParam(':appointment_id', $appointmentId);
                $dentalStmt->bindParam(':visit_date', $visitDate);
                $dentalStmt->bindParam(':procedure_done', $procedure);
                $dentalStmt->execute();
            }
        }else{
          $dentalSql = "INSERT INTO temp_dental_history (appointment_id, visit_date, procedure_done) 
                  VALUES (:appointment_id, :visit_date, :procedure_done)";
          $dentalStmt = $pdo->prepare($dentalSql);
          
          $visitDate = NULL; 
          $defaultProcedure = "none";
          
          $dentalStmt->bindParam(':appointment_id', $appointmentId);
          $dentalStmt->bindParam(':visit_date', $visitDate);
          $dentalStmt->bindParam(':procedure_done', $defaultProcedure);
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
<p><strong>Appointment Type:</strong> Online</p>
<p>Thank you for booking your appointment. We look forward to seeing you soon!</p>
<form action="home.php" method="get">
  <button type="submit">Go to Homepage</button>
</form>
</div>

<?php
$content = ob_get_clean();
include './assets/templates/template.php';
?>
