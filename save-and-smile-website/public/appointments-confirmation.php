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
    $medical_history = isset($_POST['medical_history']) ? $_POST['medical_history'] : [];
    $dental_history = isset($_POST['dental_history']) ? $_POST['dental_history'] : [];
    $lastDentalVisit = isset($_POST['last_dental_visit']) ? htmlspecialchars($_POST['last_dental_visit']) : null;
    $services_id = htmlspecialchars($_POST['services_id']);
    $appointmentDate = htmlspecialchars($_POST['appointment_date']);
    $appointmentTime = htmlspecialchars($_POST['appointment_time']);
    $appointment_type = 'online';

    try {
        // Logic for the checking of the appointment date and time
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM appointment WHERE appointment_date = ? AND appointment_time = ? AND status IN ('pending', 'approved')");
        $stmt->execute([$appointmentDate, $appointmentTime]);
        $count = $stmt->fetchColumn();

        if ($count > 0) {
            header('Location: appointments-new-form.php?error=booked');
            exit;
        }

        $pdo->beginTransaction();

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

        $stmt = $pdo->prepare("SELECT services_name FROM services WHERE services_id = ?");
        $stmt->execute([$services_id]);
        $serviceName = $stmt->fetchColumn();

    } catch (PDOException $e) {
        $pdo->rollBack();
        die("Error: " . $e->getMessage());
    }
} else {
    header('Location: appointments-index.php');
    exit;
}

function convertTo12Hour($time) {
    return date("g:i A", strtotime($time));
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
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    text-align: left;
    max-width: 500px;
    width: 100%;
    margin-top: 550px;
    margin-bottom: 50px;
}

.ticket-header {
    text-align: center;
    border-bottom: 2px solid #eee;
    padding-bottom: 20px;
    margin-bottom: 20px;
}

.ticket-header h2 {
    color: #157873;
    font-size: 24px;
    margin-bottom: 10px;
}

.confirmation-message {
    background: #f8f9fa;
    border-left: 4px solid #157873;
    padding: 15px;
    margin: 20px 0;
}

.email-notice {
    background: #e7f5ff;
    border-radius: 8px;
    padding: 15px;
    margin: 20px 0;
    font-size: 14px;
    line-height: 1.5;
}

.appointment-details {
    margin: 20px 0;
}

.appointment-details p {
    margin: 12px 0;
    line-height: 1.6;
}

.home-button {
    text-align: center;
    margin-top: 30px;
}

.home-button button {
    background-color: #157873;
    transition: all 0.3s ease;
}

.home-button button:hover {
    background-color: #0f5753;
    transform: translateY(-2px);
}

.success-icon {
    font-size: 48px;
    color: #157873;
    margin-bottom: 15px;
}

.ticket-header i {
    display: block;
}

.confirmation-message i {
    margin-right: 8px;
    color: #157873;
}

.appointment-details i,
.email-notice i {
    width: 20px;
    margin-right: 8px;
    color: #157873;
}

.home-button button i {
    margin-right: 8px;
}

.email-notice ul {
    list-style: none;
    padding-left: 0;
}

.email-notice li {
    margin-bottom: 10px;
}

</style>

<div class="ticket">
    <div class="ticket-header">
        <i class="fas fa-check-circle success-icon"></i>
        <h2>Appointment Request Received</h2>
        <p><i class="fas fa-hashtag"></i> Reference ID: <?php echo sprintf('SAS%06d', $appointmentId); ?></p>
    </div>

    <div class="confirmation-message">
        <i class="fas fa-info-circle"></i>
        <p>Your appointment request has been successfully submitted and is pending confirmation.</p>
    </div>

    <div class="appointment-details">
        <h3><i class="fas fa-calendar-check"></i> Appointment Details:</h3>
        <p> <strong>Patient Name:</strong> <?php echo htmlspecialchars($firstName . ' ' . $middleName . ' ' . $lastName); ?></p>
        <p> <strong>Service:</strong> <?php echo htmlspecialchars($serviceName); ?></p>
        <p> <strong>Date:</strong> <?php echo date('l, F j, Y', strtotime($appointmentDate)); ?></p>
        <p> <strong>Time:</strong> <?php echo convertTo12Hour($appointmentTime); ?></p>
        <p> <strong>Type:</strong> Online Booking</p>
    </div>

    <div class="email-notice">
        <p><i class="fas fa-envelope"></i> <strong>Important:</strong></p>
        <ul>
            <li><i class="fas fa-bell"></i> Please check your email (<?php echo htmlspecialchars($email); ?>) for your appointment confirmation.</li>
            <li><i class="fas fa-clock"></i> You will receive an email within 24 hours confirming your appointment status.</li>
            <li><i class="fas fa-exclamation-circle"></i> If you don't receive an email, please check your spam folder.</li>
            <li><i class="fas fa-phone-alt"></i> For any concerns, you can contact us at: (032) 123 4567</li>
        </ul>
    </div>

    <div class="home-button">
        <form action="home.php" method="get">
            <button type="submit"><i class="fas fa-home"></i> Return to Homepage</button>
        </form>
    </div>
</div>

<?php
$content = ob_get_clean();
include './assets/templates/template.php';
?>
