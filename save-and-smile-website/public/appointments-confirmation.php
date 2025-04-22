<?php
$title = "Appointment";
ob_start();
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_form'])) {
    
    $first_name = htmlspecialchars($_POST['first_name']);
    $last_name = htmlspecialchars($_POST['last_name']);
    $email = htmlspecialchars($_POST['email']);
    $contact = htmlspecialchars($_POST['contact']);
    $appointment_date = htmlspecialchars($_POST['appointment_date']) . ' ' . htmlspecialchars($_POST['appointment_time']);
    $remarks = htmlspecialchars($_POST['remarks'] ?? '');
    $name = $first_name . ' ' . $last_name;
    $services_availed = isset($_POST['services_availed']) ? implode(", ", $_POST['services_availed']) : '';

    try {
        $pdo->beginTransaction();

        
        $stmt = $pdo->prepare("INSERT INTO appointment (first_name, last_name, email, contact, appointment_date, services_availed, status) VALUES (?, ?, ?, ?, ?, ?, 'pending')");
        $stmt->execute([$first_name, $last_name, $email, $contact, $appointment_date, $services_availed]);
        $appointment_id = $pdo->lastInsertId();

        
        $medical_conditions = [
          'hospitalization', 'cns_disorder', 'cvs_order', 'lung_disorder', 'thyroid_disorder',
          'gi_disorder', 'gut_disorder', 'hepatitis', 'heart_disease', 'blood_dyscrasias',
          'hypertension', 'pregnancy', 'syncope', 'diabetes', 'others'
        ];

        
        $stmt_med = $pdo->prepare("INSERT INTO medical_history (appointment_id, condition_name) VALUES (?, ?)");

        
        if (isset($_POST['none'])) {
          $stmt_med->execute([$appointment_id, 'none']);
        } else {
          foreach ($medical_conditions as $condition) {
              if (isset($_POST[$condition])) {
                  $stmt_med->execute([$appointment_id, $condition]);
              }
          }
        }


        $last_visit = $_POST['last_dental_visit'] ?? null;
        $dental_issues = [
            'extraction', 'arxn_to_anes', 'complication', 'swelling',
            'stain', 'plaque', 'calculus', 'gingivitis', 'periodontal_disease'
        ];

        $selected_issues = array_filter($dental_issues, fn($item) => isset($_POST[$item]));

        if (!empty($last_visit) || !empty($selected_issues) || !empty($remarks)) {
            
            $visit_date = $last_visit ?: null;
            
            $stmt_dent = $pdo->prepare("INSERT INTO dentist_history (appointment_id, visit_date, procedure_done) VALUES (?, ?, ?)");
            $stmt_dent->execute([
                $appointment_id,
                $visit_date,  
                implode(", ", $selected_issues) 
            ]);
        }

        $pdo->commit();
    } catch (PDOException $e) {
        $pdo->rollBack();
        die("Failed to save appointment data: " . $e->getMessage());
    }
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
    <p><strong>Name:</strong> <?php echo $name; ?></p>
    <p><strong>Email:</strong> <?php echo $email; ?></p>
    <p><strong>Contact:</strong> <?php echo $contact; ?></p>
    <p>Thank you for booking your appointment. We look forward to seeing you soon!</p>
    <form action="index.php" method="get">
        <button type="submit">Go to Homepage</button>
    </form>
</div>

<?php
$content = ob_get_clean();
include './assets/templates/template.php';
?>
