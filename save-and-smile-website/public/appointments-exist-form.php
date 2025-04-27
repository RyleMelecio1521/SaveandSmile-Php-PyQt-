<?php
session_start();
$title = "Existing Appointment";

// Clear session data for a new form
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    unset($_SESSION['appointment']);
}

$step = isset($_POST['step']) ? $_POST['step'] : 1;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['back'])) {
        $step = max(1, $step - 1); // Go back one step, but not below step 1
    } elseif ($step == 1) {
        $_SESSION['appointment']['last_name'] = htmlspecialchars($_POST['last_name']);
        $_SESSION['appointment']['first_name'] = htmlspecialchars($_POST['first_name']);
        $_SESSION['appointment']['email'] = htmlspecialchars($_POST['email']);
        $step = 2;
    } elseif ($step == 2) {
        $_SESSION['appointment']['visited_last_time'] = isset($_POST['visited_last_time']) ? $_POST['visited_last_time'] : 'no';
        if ($_SESSION['appointment']['visited_last_time'] === 'yes') {
            $step = 3; // Proceed to dental history
        } else {
            $step = 4; // Skip to medical history
        }
    } elseif ($step == 3) {
        $_SESSION['appointment']['dental_history'] = $_POST['dental_history'] ?? [];
        $_SESSION['appointment']['last_dental_visit'] = htmlspecialchars($_POST['last_dental_visit']);
        $step = 4;
    } elseif ($step == 4) {
        $_SESSION['appointment']['medical_history'] = $_POST['medical_history'] ?? [];
        $step = 5;
    } elseif ($step == 5) {
        $_SESSION['appointment']['services_availed'] = $_POST['services_availed'] ?? [];
        $step = 6;
    } elseif ($step == 6) {
        if (isset($_POST['submit_form'])) {
            // Save the data into the session
            $_SESSION['appointment']['appointment_date'] = htmlspecialchars($_POST['appointment_date']);
            $_SESSION['appointment']['appointment_time'] = htmlspecialchars($_POST['appointment_time']);
            $_SESSION['appointment']['remarks'] = htmlspecialchars($_POST['remarks']);
            $_SESSION['appointment']['appointment_type'] = htmlspecialchars($_POST['appointment_type']);

            // Redirect to the confirmation page
            header('Location: appointments-confirmation.php');
            exit();
        }
    }
}
ob_start();
?>
<link rel="stylesheet" href="./assets/styles/appointments.css">

<div class="container">
  <?php if ($step == 1): ?>
    <h1>Existing Patient Form</h1>
    <form method="POST">
        <input type="hidden" name="step" value="1">
        <label for="last_name">Last Name:</label>
        <input type="text" id="last_name" name="last_name" value="<?php echo $_SESSION['appointment']['last_name'] ?? ''; ?>" required><br>
        <label for="first_name">First Name:</label>
        <input type="text" id="first_name" name="first_name" value="<?php echo $_SESSION['appointment']['first_name'] ?? ''; ?>" required><br>
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" value="<?php echo $_SESSION['appointment']['email'] ?? ''; ?>" required><br>
        <button type="submit">Next</button>
    </form>
  <?php elseif ($step == 2): ?>
    <h1>Have you availed any of our services before?</h1>
    <form method="POST">
        <input type="hidden" name="step" value="2">
        <div class="button-group">
            <button type="submit" name="visited_last_time" value="yes">Yes</button>
            <button type="submit" name="visited_last_time" value="no">No</button>
        </div>
    </form>
  <?php elseif ($step == 3): ?>
    <h1>Dental History</h1>
    <form method="POST">
        <input type="hidden" name="step" value="3">
        <label for="last_dental_visit">Last Dental Visit:</label>
        <input type="date" id="last_dental_visit" name="last_dental_visit" value="<?php echo $_SESSION['appointment']['last_dental_visit'] ?? ''; ?>"><br>
        <label><input type="checkbox" name="dental_history[]" value="extraction" <?php echo in_array('extraction', $_SESSION['appointment']['dental_history'] ?? []) ? 'checked' : ''; ?>> Extraction</label>
        <label><input type="checkbox" name="dental_history[]" value="arxn_to_anes" <?php echo in_array('arxn_to_anes', $_SESSION['appointment']['dental_history'] ?? []) ? 'checked' : ''; ?>> ARXN to Anesthesia</label>
        <div class="button-group">
            <button type="submit" name="back">Back</button>
            <button type="submit">Next</button>
        </div>
    </form>
  <?php elseif ($step == 4): ?>
    <h1>Medical History</h1>
    <form method="POST">
        <input type="hidden" name="step" value="4">
        <label><input type="checkbox" name="medical_history[]" value="diabetes" <?php echo in_array('diabetes', $_SESSION['appointment']['medical_history'] ?? []) ? 'checked' : ''; ?>> Diabetes</label>
        <label><input type="checkbox" name="medical_history[]" value="hypertension" <?php echo in_array('hypertension', $_SESSION['appointment']['medical_history'] ?? []) ? 'checked' : ''; ?>> Hypertension</label>
        <label><input type="checkbox" name="medical_history[]" value="heart_disease" <?php echo in_array('heart_disease', $_SESSION['appointment']['medical_history'] ?? []) ? 'checked' : ''; ?>> Heart Disease</label>
        <label><input type="checkbox" name="medical_history[]" value="allergies" <?php echo in_array('allergies', $_SESSION['appointment']['medical_history'] ?? []) ? 'checked' : ''; ?>> Allergies</label>
        <label><input type="checkbox" name="medical_history[]" value="asthma" <?php echo in_array('asthma', $_SESSION['appointment']['medical_history'] ?? []) ? 'checked' : ''; ?>> Asthma</label><br>
        <div class="button-group">
            <button type="submit" name="back">Back</button>
            <button type="submit">Next</button>
        </div>
    </form>
  <?php elseif ($step == 5): ?>
    <h1>Services to Avail</h1>
    <form method="POST">
        <input type="hidden" name="step" value="5">
        <label><input type="checkbox" name="services_availed[]" value="diagnostic_services" <?php echo in_array('diagnostic_services', $_SESSION['appointment']['services_availed'] ?? []) ? 'checked' : ''; ?>> Diagnostic Services</label>
        <label><input type="checkbox" name="services_availed[]" value="preventive_care" <?php echo in_array('preventive_care', $_SESSION['appointment']['services_availed'] ?? []) ? 'checked' : ''; ?>> Preventive Care</label>
        <label><input type="checkbox" name="services_availed[]" value="restorative_care" <?php echo in_array('restorative_care', $_SESSION['appointment']['services_availed'] ?? []) ? 'checked' : ''; ?>> Restorative Care</label>
        <label><input type="checkbox" name="services_availed[]" value="cosmetic_dentistry" <?php echo in_array('cosmetic_dentistry', $_SESSION['appointment']['services_availed'] ?? []) ? 'checked' : ''; ?>> Cosmetic Dentistry</label>
        <div class="button-group">
            <button type="submit" name="back">Back</button>
            <button type="submit">Next</button>
        </div>
    </form>
  <?php elseif ($step == 6): ?>
    <h1>Appointment Schedule</h1>
    <form method="POST" action="appointments-confirmation.php">
        <input type="hidden" name="step" value="6">
        <input type="hidden" name="last_name" value="<?php echo htmlspecialchars($_SESSION['appointment']['last_name'] ?? ''); ?>">
        <input type="hidden" name="first_name" value="<?php echo htmlspecialchars($_SESSION['appointment']['first_name'] ?? ''); ?>">
        <input type="hidden" name="email" value="<?php echo htmlspecialchars($_SESSION['appointment']['email'] ?? ''); ?>">
        <input type="hidden" name="dental_history" value="<?php echo htmlspecialchars(implode(', ', $_SESSION['appointment']['dental_history'] ?? [])); ?>">
        <input type="hidden" name="medical_history" value="<?php echo htmlspecialchars(implode(', ', $_SESSION['appointment']['medical_history'] ?? [])); ?>">
        <input type="hidden" name="services_availed" value="<?php echo htmlspecialchars(implode(', ', $_SESSION['appointment']['services_availed'] ?? [])); ?>">
        <label for="appointment_date">Pick a Date:</label>
        <input type="date" id="appointment_date" name="appointment_date" value="<?php echo htmlspecialchars($_SESSION['appointment']['appointment_date'] ?? ''); ?>" required><br>
        <label for="appointment_time">Pick a Time:</label>
        <select id="appointment_time" name="appointment_time" required>
            <option value="9:30" <?php echo (($_SESSION['appointment']['appointment_time'] ?? '') == '9:30') ? 'selected' : ''; ?>>9:30 AM</option>
            <option value="10:30" <?php echo (($_SESSION['appointment']['appointment_time'] ?? '') == '10:30') ? 'selected' : ''; ?>>10:30 AM</option>
        </select><br>
        <label for="remarks">Additional Concerns:</label>
        <input type="text" id="remarks" name="remarks" value="<?php echo htmlspecialchars($_SESSION['appointment']['remarks'] ?? ''); ?>" placeholder="Remarks"><br>
        <label for="appointment_type">Appointment Type:</label>
        <select id="appointment_type" name="appointment_type" required>
            <option value="online" <?php echo (($_SESSION['appointment']['appointment_type'] ?? '') == 'online') ? 'selected' : ''; ?>>Online</option>
            <option value="in_person" <?php echo (($_SESSION['appointment']['appointment_type'] ?? '') == 'in_person') ? 'selected' : ''; ?>>In-Person</option>
        </select><br>
        <div class="button-group">
            <button type="submit" name="back">Back</button>
            <button type="submit" name="submit_form">Submit</button>
        </div>
    </form>
  <?php endif; ?>
</div>

<?php
$content = ob_get_clean();
include './assets/templates/template.php';
?>