<?php
session_start();
$title = "New Appointment";
$step = isset($_POST['step']) ? $_POST['step'] : 1;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (isset($_POST['back'])) {
      $step = max(1, $step - 1); // Go back one step, but not below step 1
  } elseif ($step == 1) {
      $_SESSION['appointment']['first_name'] = htmlspecialchars($_POST['first_name']);
      $_SESSION['appointment']['last_name'] = htmlspecialchars($_POST['last_name']);
      $_SESSION['appointment']['middle_name'] = htmlspecialchars($_POST['middle_name']);
      $_SESSION['appointment']['address'] = htmlspecialchars($_POST['address']);
      $_SESSION['appointment']['dob'] = htmlspecialchars($_POST['dob']);
      $_SESSION['appointment']['contact'] = htmlspecialchars($_POST['contact']);
      $_SESSION['appointment']['email'] = htmlspecialchars($_POST['email']);
      $_SESSION['appointment']['marital_status'] = htmlspecialchars($_POST['marital_status']);
      $step = 2;
  } elseif ($step == 2) {
      $_SESSION['appointment']['medical_history'] = $_POST['medical_history'] ?? [];
      $step = 3;
  } elseif ($step == 3) {
      $_SESSION['appointment']['dental_history'] = $_POST['dental_history'] ?? [];
      $_SESSION['appointment']['last_dental_visit'] = htmlspecialchars($_POST['last_dental_visit']);
      $step = 4;
  } elseif ($step == 4) {
      $_SESSION['appointment']['services_availed'] = $_POST['services_availed'] ?? [];
      $step = 5;
  } elseif ($step == 5) {
    if (isset($_POST['submit_form'])) {
        // Save the data into the session
        $_SESSION['appointment']['appointment_date'] = htmlspecialchars($_POST['appointment_date']);
        $_SESSION['appointment']['appointment_time'] = htmlspecialchars($_POST['appointment_time']);
        $_SESSION['appointment']['remarks'] = htmlspecialchars($_POST['remarks']);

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
    <h1>Patient Information</h1>
    <form method="POST">
        <input type="hidden" name="step" value="1">
        <label for="first_name">First Name:</label>
        <input type="text" id="first_name" name="first_name" value="<?php echo $_SESSION['appointment']['first_name'] ?? ''; ?>" required><br>
        <label for="last_name">Last Name:</label>
        <input type="text" id="last_name" name="last_name" value="<?php echo $_SESSION['appointment']['last_name'] ?? ''; ?>" required><br>
        <label for="middle_name">Middle Name:</label>
        <input type="text" id="middle_name" name="middle_name" value="<?php echo $_SESSION['appointment']['middle_name'] ?? ''; ?>"><br>
        <label for="address">Address:</label>
        <input type="text" id="address" name="address" value="<?php echo $_SESSION['appointment']['address'] ?? ''; ?>" required><br>
        <label for="dob">Date of Birth:</label>
        <input type="date" id="dob" name="dob" value="<?php echo $_SESSION['appointment']['dob'] ?? ''; ?>" required><br>
        <label for="contact">Contact Number:</label>
        <input type="text" id="contact" name="contact" value="<?php echo $_SESSION['appointment']['contact'] ?? ''; ?>" required><br>
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" value="<?php echo $_SESSION['appointment']['email'] ?? ''; ?>" required><br>
        <label for="marital_status">Marital Status:</label>
        <select id="marital_status" name="marital_status" required>
            <option value="single" <?php echo (($_SESSION['appointment']['marital_status'] ?? '') == 'single') ? 'selected' : ''; ?>>Single</option>
            <option value="married" <?php echo (($_SESSION['appointment']['marital_status'] ?? '') == 'married') ? 'selected' : ''; ?>>Married</option>
            <option value="divorced" <?php echo (($_SESSION['appointment']['marital_status'] ?? '') == 'divorced') ? 'selected' : ''; ?>>Divorced</option>
            <option value="widowed" <?php echo (($_SESSION['appointment']['marital_status'] ?? '') == 'widowed') ? 'selected' : ''; ?>>Widowed</option>
        </select><br>
        <button type="submit">Next</button>
    </form>
  <?php elseif ($step == 2): ?>
    <h1>Medical History</h1>
    <div class="form-wrapper">
      <form method="POST">
        <input type="hidden" name="step" value="2">
        <label><input type="checkbox" name="medical_history[]" value="hospitalization" <?php echo in_array('hospitalization', $_SESSION['appointment']['medical_history'] ?? []) ? 'checked' : ''; ?>> Hospitalization</label>
        <label><input type="checkbox" name="medical_history[]" value="cns_disorder" <?php echo in_array('cns_disorder', $_SESSION['appointment']['medical_history'] ?? []) ? 'checked' : ''; ?>> CNS Disorder</label>
        <label><input type="checkbox" name="medical_history[]" value="cvs_disorder" <?php echo in_array('cvs_disorder', $_SESSION['appointment']['medical_history'] ?? []) ? 'checked' : ''; ?>> CVS Disorder</label>
        <div class="button-group">
            <button type="submit" name="back">Back</button>
            <button type="submit">Next</button>
        </div>
    </form>
    </div>
  <?php elseif ($step == 3): ?>
    <h1>Dental History</h1>
    <div class="dental-form-wrapper">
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
    </div>
  <?php elseif ($step == 4): ?>
    <h1>Services to Avail</h1>
    <form method="POST">
        <input type="hidden" name="step" value="4">
        <label><input type="checkbox" name="services_availed[]" value="diagnostic_services" <?php echo in_array('diagnostic_services', $_SESSION['appointment']['services_availed'] ?? []) ? 'checked' : ''; ?>> Diagnostic Services</label>
        <label><input type="checkbox" name="services_availed[]" value="preventive_care" <?php echo in_array('preventive_care', $_SESSION['appointment']['services_availed'] ?? []) ? 'checked' : ''; ?>> Preventive Care</label>
        <div class="button-group">
            <button type="submit" name="back">Back</button>
            <button type="submit">Next</button>
        </div>
    </form>
  <?php elseif ($step == 5): ?>
    <h1>Appointment Schedule</h1>
    <form method="POST">
        <input type="hidden" name="step" value="5">
        <label for="appointment_date">Pick a Date:</label>
        <input type="date" id="appointment_date" name="appointment_date" value="<?php echo $_SESSION['appointment']['appointment_date'] ?? ''; ?>" required><br>
        <label for="appointment_time">Pick a Time:</label>
        <select id="appointment_time" name="appointment_time" required>
            <option value="9:30" <?php echo (($_SESSION['appointment']['appointment_time'] ?? '') == '9:30') ? 'selected' : ''; ?>>9:30 AM</option>
            <option value="10:30" <?php echo (($_SESSION['appointment']['appointment_time'] ?? '') == '10:30') ? 'selected' : ''; ?>>10:30 AM</option>
        </select><br>
        <label for="remarks">Additional Concerns:</label>
        <input type="text" id="remarks" name="remarks" value="<?php echo $_SESSION['appointment']['remarks'] ?? ''; ?>" placeholder="Remarks"><br>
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