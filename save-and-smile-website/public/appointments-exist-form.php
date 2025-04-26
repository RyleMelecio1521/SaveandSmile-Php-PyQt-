<?php
$title = "Appointment";
$step = isset($_POST['step']) ? $_POST['step'] : 1;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['back'])) {
        $step = max(1, $step - 1); // Go back one step, but not below step 1
    } elseif ($step == 1) {
        $lastName = htmlspecialchars($_POST['last_name']);
        $firstName = htmlspecialchars($_POST['first_name']);
        $email = htmlspecialchars($_POST['email']);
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
      <div class="button-group">
        <button type="submit" name="back">Back</button>
        <button type="submit">Next</button>
      </div>
    </form>
  <?php elseif ($step == 3): ?>
    <h1>Medical History</h1>
    <form method="POST">
      <input type="hidden" name="step" value="3">
      <label><input type="checkbox" name="medical_history[]" value="hospitalization"> Hospitalization</label>
      <label><input type="checkbox" name="medical_history[]" value="cns_disorder"> CNS Disorder</label>
      <label><input type="checkbox" name="medical_history[]" value="cvs_order"> CVS Order</label>
      <label><input type="checkbox" name="medical_history[]" value="lung_disorder"> Lung/Respiratory Disorder</label>
      <label><input type="checkbox" name="medical_history[]" value="thyroid_disorder"> Thyroid Gland Disorder</label>
      <label><input type="checkbox" name="medical_history[]" value="gi_disorder"> GI Disorder</label>
      <label><input type="checkbox" name="medical_history[]" value="gut_disorder"> Gut Disorder</label>
      <label><input type="checkbox" name="medical_history[]" value="hepatitis"> Hepatitis/Liver Disorder</label>
      <label><input type="checkbox" name="medical_history[]" value="heart_disease"> Heart Disease</label>
      <label><input type="checkbox" name="medical_history[]" value="blood_dyscrasias"> Blood Dyscrasias</label>
      <label><input type="checkbox" name="medical_history[]" value="hypertension"> Hypertension</label>
      <label><input type="checkbox" name="medical_history[]" value="pregnancy"> Pregnancy</label>
      <label><input type="checkbox" name="medical_history[]" value="syncope"> Syncope</label>
      <label><input type="checkbox" name="medical_history[]" value="diabetes"> Diabetes</label>
      <label><input type="checkbox" name="medical_history[]" value="others"> Others</label>
      <div class="button-group">
        <button type="submit" name="back">Back</button>
        <button type="submit">Next</button>
      </div>
    </form>
    <?php elseif ($step == 4): ?>
    <h1>Services to Avail</h1>
    <form method="POST">
      <input type="hidden" name="step" value="4">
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
    <form method="POST">
      <input type="hidden" name="step" value="5">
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
        <button type="submit">Submit</button>
      </div>
    </form>
  <?php endif; ?>
</div>

<?php
$content = ob_get_clean();
include './assets/templates/template.php';
?>