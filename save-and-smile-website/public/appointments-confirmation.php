<?php
$title = "Appointment Confirmation";
ob_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_form'])) {
    // Sanitize and validate inputs
    $firstName = htmlspecialchars($_POST['first_name']);
    $lastName = htmlspecialchars($_POST['last_name']);
    $middleName = htmlspecialchars($_POST['middle_name']);
    $address = htmlspecialchars($_POST['address']);
    $dob = !empty($_POST['dob']) ? htmlspecialchars($_POST['dob']) : null;
    $contact = htmlspecialchars($_POST['contact']);
    $email = htmlspecialchars($_POST['email']);
    $medical_history = isset($_POST['medical_history']) ? $_POST['medical_history'] : [];
    $dental_history = isset($_POST['dental_history']) ? $_POST['dental_history'] : [];
    $lastDentalVisit = isset($_POST['last_dental_visit']) ? htmlspecialchars($_POST['last_dental_visit']) : null;
    $services_id = htmlspecialchars($_POST['services_id']); // Changed from servicesAvailed
    $appointmentDate = htmlspecialchars($_POST['appointment_date']);
    $appointmentTime = htmlspecialchars($_POST['appointment_time']);
    $appointment_type = 'online';

    try {
        // Check if the selected date and time are already booked
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM appointment WHERE appointment_date = ? AND appointment_time = ? AND status IN ('pending', 'approved')");
        $stmt->execute([$appointmentDate, $appointmentTime]);
        $count = $stmt->fetchColumn();

        if ($count > 0) {
            header('Location: appointments-new-form.php?error=booked');
            exit;
        }

        // Begin transaction
        $pdo->beginTransaction();

        // Insert the appointment
        $sql = "INSERT INTO appointment (
            first_name, last_name, middle_name, email, contact, 
            appointment_date, appointment_time, services_id, 
            status, appointment_type, dob, address
        ) VALUES (
            :first_name, :last_name, :middle_name, :email, :contact,
            :appointment_date, :appointment_time, :services_id,
            'pending', :appointment_type, :dob, :address
        )";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            'first_name' => $firstName,
            'last_name' => $lastName,
            'middle_name' => $middleName,
            'email' => $email,
            'contact' => $contact,
            'appointment_date' => $appointmentDate,
            'appointment_time' => $appointmentTime,
            'services_id' => $services_id,
            'appointment_type' => $appointment_type,
            'dob' => $dob,
            'address' => $address
        ]);

        $appointmentId = $pdo->lastInsertId();

        // Insert medical history
        if (!empty($medical_history) && $medical_history[0] !== 'none') {
            $medicalSql = "INSERT INTO appointment_medical_history (
                appointment_id, condition_id, recorded_at
            ) VALUES (
                :appointment_id, :condition_id, CURRENT_TIMESTAMP
            )";
            $medicalStmt = $pdo->prepare($medicalSql);

            foreach ($medical_history as $condition_id) {
                $medicalStmt->execute([
                    'appointment_id' => $appointmentId,
                    'condition_id' => $condition_id
                ]);
            }
        }

        // Insert dental history
        if (!empty($dental_history)) {
            $dentalSql = "INSERT INTO appointment_dental_history (
                appointment_id, procedure_id, visit_date, recorded_at
            ) VALUES (
                :appointment_id, :procedure_id, :visit_date, CURRENT_TIMESTAMP
            )";
            $dentalStmt = $pdo->prepare($dentalSql);

            foreach ($dental_history as $procedure_id) {
                $dentalStmt->execute([
                    'appointment_id' => $appointmentId,
                    'procedure_id' => $procedure_id,
                    'visit_date' => $lastDentalVisit
                ]);
            }
        }

        // After inserting all data and before displaying the ticket
        // echo "<pre>";
        // echo "Debug Information:\n";
        // echo "----------------\n";
        // echo "Appointment ID: " . $appointmentId . "\n";
        // echo "Patient: " . $firstName . " " . $middleName . " " . $lastName . "\n";
        // echo "Email: " . $email . "\n";
        // echo "Contact: " . $contact . "\n";
        // echo "DOB: " . $dob . "\n";
        // echo "Address: " . $address . "\n";
        // echo "Service ID: " . $services_id . "\n";
        // echo "Service Name: " . $serviceName . "\n";
        // echo "Appointment Date: " . $appointmentDate . "\n";
        // echo "Appointment Time: " . $appointmentTime . "\n";
        // echo "Status: pending\n";
        // echo "Type: " . $appointment_type . "\n";

        // if (!empty($medical_history) && $medical_history[0] !== 'none') {
        //     echo "\nMedical History:\n";
        //     foreach ($medical_history as $condition_id) {
        //         $stmt = $pdo->prepare("SELECT condition_name FROM condition WHERE condition_id = ?");
        //         $stmt->execute([$condition_id]);
        //         echo "- " . $stmt->fetchColumn() . "\n";
        //     }
        // }

        // if (!empty($dental_history)) {
        //     echo "\nDental History:\n";
        //     echo "Last Visit: " . $lastDentalVisit . "\n";
        //     foreach ($dental_history as $procedure_id) {
        //         $stmt = $pdo->prepare("SELECT procedure_name FROM procedure WHERE procedure_id = ?");
        //         $stmt->execute([$procedure_id]);
        //         echo "- " . $stmt->fetchColumn() . "\n";
        //     }
        // }
        // echo "</pre>";

        // Commit transaction
        $pdo->commit();

        // Fetch service name for display
        $stmt = $pdo->prepare("SELECT services_name FROM services WHERE services_id = ?");
        $stmt->execute([$services_id]);
        $serviceName = $stmt->fetchColumn();

    } catch (PDOException $e) {
        // Rollback transaction on error
        $pdo->rollBack();
        die("Error: " . $e->getMessage());
    }
} else {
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
    <p><strong>Service:</strong> <?php echo htmlspecialchars($serviceName); ?></p>
    <p><strong>Date:</strong> <?php echo htmlspecialchars($appointmentDate); ?></p>
    <p><strong>Time:</strong> <?php echo htmlspecialchars($appointmentTime); ?></p>
    <p><strong>Type:</strong> Online</p>
    <p>Thank you for booking your appointment. We look forward to seeing you soon!</p>
    <form action="home.php" method="get">
        <button type="submit">Go to Homepage</button>
    </form>
</div>

<?php
$content = ob_get_clean();
include './assets/templates/template.php';
?>
