<?php
$title = "New Appointment";
$step = isset($_POST['step']) ? $_POST['step'] : 1;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['back'])) {
        $step = max(1, $step - 1); // Go back one step, but not below step 1
    } elseif ($step == 1) {
        $firstName = htmlspecialchars($_POST['first_name']);
        $lastName = htmlspecialchars($_POST['last_name']);
        $middleName = htmlspecialchars($_POST['middle_name']);
        $address = htmlspecialchars($_POST['address']);
        $dob = htmlspecialchars($_POST['dob']);
        $contact = htmlspecialchars($_POST['contact']);
        $email = htmlspecialchars($_POST['email']);
        $maritalStatus = htmlspecialchars($_POST['marital_status']);
        $step = 2;
    } elseif ($step == 2) {
        $medicalHistory = isset($_POST['medical_history']) ? $_POST['medical_history'] : [];
        $step = 3;
    } elseif ($step == 3) {
        $dentalHistory = isset($_POST['dental_history']) ? $_POST['dental_history'] : [];
        $step = 4;
    } elseif ($step == 4) {
        $servicesAvailed = isset($_POST['services_availed']) ? $_POST['services_availed'] : [];
        $step = 5;
    } elseif ($step == 5) {
        $appointmentDate = htmlspecialchars($_POST['appointment_date']);
        $appointmentTime = htmlspecialchars($_POST['appointment_time']);
        $remarks = htmlspecialchars($_POST['remarks']);
        header('Location: appointments-confirmation.php');
        exit();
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
      <input type="text" id="first_name" name="first_name" required><br>
      <label for="last_name">Last Name:</label>
      <input type="text" id="last_name" name="last_name" required><br>
      <label for="middle_name">Middle Name:</label>
      <input type="text" id="middle_name" name="middle_name"><br>
      <label for="address">Address:</label>
      <input type="text" id="address" name="address" required><br>
      <label for="dob">Date of Birth:</label>
      <input type="date" id="dob" name="dob" required><br>
      <label for="contact">Contact Number:</label>
      <input type="text" id="contact" name="contact" required><br>
      <label for="email">Email:</label>
      <input type="email" id="email" name="email" required><br>
      <label for="marital_status">Marital Status:</label>
      <select id="marital_status" name="marital_status" required>
        <option value="single">Single</option>
        <option value="married">Married</option>
        <option value="divorced">Divorced</option>
        <option value="widowed">Widowed</option>
      </select><br>
      <button type="submit">Next</button>
    </form>
  <?php elseif ($step == 2): ?>
    <h1>Medical History</h1>
    <div class="form-wrapper">
      <form method="POST">
        <input type="hidden" name="step" value="2">
        <!-- Include hidden inputs to carry forward data -->
        <input type="hidden" name="first_name" value="<?php echo htmlspecialchars($_POST['first_name'] ?? ''); ?>">
        <input type="hidden" name="last_name" value="<?php echo htmlspecialchars($_POST['last_name'] ?? ''); ?>">
        <input type="hidden" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
        <label><input type="checkbox" name="medical_history[]" value="hospitalization"> Hospitalization</label>
        <label><input type="checkbox" name="medical_history[]" value="cns_disorder"> CNS Disorder</label>
        <label><input type="checkbox" name="medical_history[]" value="cvs_disorder"> CVS Disorder</label>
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
        <!-- Include hidden inputs to carry forward data -->
        <input type="hidden" name="first_name" value="<?php echo htmlspecialchars($_POST['first_name'] ?? ''); ?>">
        <input type="hidden" name="last_name" value="<?php echo htmlspecialchars($_POST['last_name'] ?? ''); ?>">
        <input type="hidden" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
        <label for="last_dental_visit">Last Dental Visit:</label>
        <input type="date" id="last_dental_visit" name="last_dental_visit"><br>
        <label><input type="checkbox" name="dental_history[]" value="extraction"> Extraction</label>
        <label><input type="checkbox" name="dental_history[]" value="arxn_to_anes"> ARXN to Anesthesia</label>
        <label><input type="checkbox" name="dental_history[]" value="complication"> Complication</label>
        <label><input type="checkbox" name="dental_history[]" value="swelling"> Swelling</label>
        <label><input type="checkbox" name="dental_history[]" value="stain"> Stain</label>
        <label><input type="checkbox" name="dental_history[]" value="plaque"> Plaque</label>
        <label><input type="checkbox" name="dental_history[]" value="calculus"> Calculus</label>
        <label><input type="checkbox" name="dental_history[]" value="gingivitis"> Gingivitis</label>
        <label><input type="checkbox" name="dental_history[]" value="periodontal_disease"> Periodontal Disease</label>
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
      <!-- Include hidden inputs to carry forward data -->
      <input type="hidden" name="first_name" value="<?php echo htmlspecialchars($_POST['first_name'] ?? ''); ?>">
      <input type="hidden" name="last_name" value="<?php echo htmlspecialchars($_POST['last_name'] ?? ''); ?>">
      <input type="hidden" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
      <label><input type="checkbox" name="services_availed[]" value="diagnostic_services"> Diagnostic Services</label>
      <label><input type="checkbox" name="services_availed[]" value="preventive_care"> Preventive Care</label>
      <label><input type="checkbox" name="services_availed[]" value="restorative_dentistry"> Restorative Dentistry</label>
      <label><input type="checkbox" name="services_availed[]" value="orthodontics"> Orthodontics</label>
      <label><input type="checkbox" name="services_availed[]" value="cosmetic_dentistry"> Cosmetic Dentistry</label>
      <label><input type="checkbox" name="services_availed[]" value="surgical_procedures"> Surgical Procedures</label>
      <div class="button-group">
        <button type="submit" name="back">Back</button>
        <button type="submit">Next</button>
      </div>
    </form>
  <?php elseif ($step == 5): ?>
    <h1>Appointment Schedule</h1>
    <form method="POST" action="appointments-confirmation.php">
      <!-- Pass data from previous steps -->
      <input type="hidden" name="first_name" value="<?php echo htmlspecialchars($_POST['first_name'] ?? ''); ?>">
      <input type="hidden" name="last_name" value="<?php echo htmlspecialchars($_POST['last_name'] ?? ''); ?>">
      <input type="hidden" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
      <input type="hidden" name="services" value="<?php echo htmlspecialchars(implode(', ', $_POST['services_availed'] ?? [])); ?>">
      <label for="appointment_date">Pick a Date:</label>
      <input type="date" id="appointment_date" name="appointment_date" required><br>
      <label for="appointment_time">Pick a Time:</label>
      <select id="appointment_time" name="appointment_time" required>
        <option value="9:30">9:30 AM</option>
        <option value="10:30">10:30 AM</option>
        <option value="11:30">11:30 AM</option>
        <option value="12:30">12:30 PM</option>
        <option value="1:30">1:30 PM</option>
        <option value="2:30">2:30 PM</option>
        <option value="3:30">3:30 PM</option>
      </select><br>
      <label for="remarks">Additional Concerns:</label>
      <input type="text" id="remarks" name="remarks" placeholder="Remarks"><br>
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
