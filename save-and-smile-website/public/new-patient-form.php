<?php
$title = "Existing Patient Form";
$step = isset($_POST['step']) ? $_POST['step'] : 1;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($step == 1) {
        $lastName = $_POST['last_name'];
        $firstName = $_POST['first_name'];
        $email = $_POST['email'];
        $step = 2;
    } elseif ($step == 2) {
        $procedure = $_POST['procedure'];
        if ($procedure === 'yes') {
            $step = 3;
        } else {
            $step = 4;
        }
    } elseif ($step == 3) {
        $medicalHistory = $_POST['medical_history'];
        $step = 4;
    } elseif ($step == 4) {
        $services = $_POST['services'];
        $appointmentDate = $_POST['appointment_date'];
        $appointmentTime = $_POST['appointment_time'];
        header('Location: appointments-confirmation.php');
        exit();
    }
}
ob_start();
?>
<link rel="stylesheet" href="./assets/styles/new-patient-form.css">

<div class="container">
  <?php if ($step == 1): ?>
    <h1>New Patient Form</h1>
    <form method="POST">
      <input type="hidden" name="step" value="1">
      <label for="last_name">Last Name:</label>
      <input type="text" id="last_name" name="last_name" required><br>
      <label for="first_name">First Name:</label>
      <input type="text" id="first_name" name="first_name" required><br>
      <label for="email">Email:</label>
      <input type="email" id="email" name="email" required><br>
      <button type="submit">Next</button>
    </form>
  <?php elseif ($step == 2): ?>
    <h1>Have you undergone any new procedures?</h1>
    <form method="POST">
      <input type="hidden" name="step" value="2">
      <label for="procedure">Select:</label>
      <select id="procedure" name="procedure" required>
        <option value="yes">Yes</option>
        <option value="no">No</option>
      </select><br>
      <button type="submit">Next</button>
    </form>
  <div class="form-section">
  <?php elseif ($step == 3): ?>
      <h3>Medical History</h3>
        <label><input type="checkbox" name="hospitalization"> Hospitalization</label>
        <label><input type="checkbox" name="cns_disorder"> CNS Disorder</label>
        <label><input type="checkbox" name="cvs_order"> CVS Order</label>
        <label><input type="checkbox" name="lung_disorder"> Lung/Respiratory Disorder</label>
        <label><input type="checkbox" name="thyroid_disorder"> Thyroid Gland Disorder</label>
        <label><input type="checkbox" name="gi_disorder"> GI Disorder</label>
        <label><input type="checkbox" name="gut_disorder"> Gut Disorder</label>
        <label><input type="checkbox" name="hepatitis"> Hepatitis/Liver Disorder</label>
        <label><input type="checkbox" name="heart_disease"> Heart Disease</label>
        <label><input type="checkbox" name="blood_dyscrasias"> Blood Dyscrasias</label>
        <label><input type="checkbox" name="hypertension"> Hypertension</label>
        <label><input type="checkbox" name="pregnancy"> Pregnancy</label>
        <label><input type="checkbox" name="syncope"> Syncope</label>
        <label><input type="checkbox" name="diabetes"> Diabetes</label>
        <label><input type="checkbox" name="others"> Others</label>
      <button type="submit">Next</button>
    </form>
    </div>
  <?php elseif ($step == 4): ?>
    <h1>Appointment Details</h1>
    <form method="POST" action="../appointments-confirmation.php">
      <input type="hidden" name="step" value="4">
      <label for="services">Select Services:</label>
      <select id="services" name="services[]" multiple required>
        <option value="cleaning">Cleaning</option>
        <option value="filling">Filling</option>
        <option value="extraction">Extraction</option>
        <option value="whitening">Whitening</option>
      </select><br>
      <label for="appointment_date">Select Date:</label>
      <input type="date" id="appointment_date" name="appointment_date" required><br>
      <label for="appointment_time">Select Time:</label>
      <input type="time" id="appointment_time" name="appointment_time" required><br>
      <button type="submit">Confirm Appointment</button>
    </form>
  <?php endif; ?>
</div>

</body>
</html>

<?php
$content = ob_get_clean();
include './assets/templates/template.php';
?>