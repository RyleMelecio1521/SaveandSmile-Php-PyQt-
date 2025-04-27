<?php
$title = "Existing Appointment";
$step = isset($_POST['step']) ? $_POST['step'] : 1;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['back'])) {
        if ($step == 4) {
            $step = 2; // Redirect to Step 2 when "Back" is pressed on Medical History
        } else {
            $step = max(1, $step - 1); // Go back one step, but not below step 1
        }
    } elseif ($step == 1) {
        $lastName = htmlspecialchars($_POST['last_name']);
        $firstName = htmlspecialchars($_POST['first_name']);
        $email = htmlspecialchars($_POST['email']);
        $step = 2;
    } elseif ($step == 2) {
        $visitedLastTime = isset($_POST['visited_last_time']) ? $_POST['visited_last_time'] : 'no';
        if ($visitedLastTime === 'yes') {
            $step = 3; // Proceed to dental history form
        } else {
            $step = 4; // Skip to services form
        }
    } elseif ($step == 3) {
        $dentalHistory = isset($_POST['dental_history']) ? $_POST['dental_history'] : [];
        $step = 4;
    } elseif ($step == 4) {
        $medicalHistory = isset($_POST['medical_history']) ? $_POST['medical_history'] : [];
        $step = 5;
    } elseif ($step == 5) {
        $servicesAvailed = isset($_POST['services_availed']) ? $_POST['services_availed'] : [];
        $step = 6; // Proceed to appointment schedule
    } elseif ($step == 6) {
        // Handle appointment schedule submission here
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
      <input type="text" id="last_name" name="last_name" required><br>
      <label for="first_name">First Name:</label>
      <input type="text" id="first_name" name="first_name" required><br>
      <label for="email">Email:</label>
      <input type="email" id="email" name="email" required><br>
      <button type="submit">Next</button>
    </form>
  <?php elseif ($step == 2): ?>
    <h1>Have you availed any of our services before?</h1>
    <form method="POST">
      <input type="hidden" name="step" value="2">
      <input type="hidden" name="first_name" value="<?php echo htmlspecialchars($_POST['first_name'] ?? ''); ?>">
      <input type="hidden" name="last_name" value="<?php echo htmlspecialchars($_POST['last_name'] ?? ''); ?>">
      <input type="hidden" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
      <div class="button-group">
        <button type="submit" name="visited_last_time" value="yes">Yes</button>
        <button type="submit" name="visited_last_time" value="no">No</button>
      </div>
    </form>
  <?php elseif ($step == 3): ?>
    <h1>Dental History</h1>
    <form method="POST">
      <input type="hidden" name="first_name" value="<?php echo htmlspecialchars($_POST['first_name'] ?? ''); ?>">
      <input type="hidden" name="last_name" value="<?php echo htmlspecialchars($_POST['last_name'] ?? ''); ?>">
      <input type="hidden" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
      <input type="hidden" name="step" value="3">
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
  <?php elseif ($step == 4): ?>
    <h1>Medical History</h1>
    <form method="POST">
      <input type="hidden" name="step" value="4">
      <input type="hidden" name="first_name" value="<?php echo htmlspecialchars($_POST['first_name'] ?? ''); ?>">
      <input type="hidden" name="last_name" value="<?php echo htmlspecialchars($_POST['last_name'] ?? ''); ?>">
      <input type="hidden" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">

      <!-- Medical History Checkboxes -->
      <label><input type="checkbox" name="medical_history[]" value="none" id="none-checkbox" onclick="toggleNone(this)"> None</label>
      <label><input type="checkbox" name="medical_history[]" value="hospitalization" class="medical-checkbox"> Hospitalization</label>
      <label><input type="checkbox" name="medical_history[]" value="cns_disorder" class="medical-checkbox"> CNS Disorder</label>
      <label><input type="checkbox" name="medical_history[]" value="cvs_disorder" class="medical-checkbox"> CVS Disorder</label>
      <label><input type="checkbox" name="medical_history[]" value="lung_disorder" class="medical-checkbox"> Lung/Respiratory Disorder</label>
      <label><input type="checkbox" name="medical_history[]" value="thyroid_disorder" class="medical-checkbox"> Thyroid Gland Disorder</label>
      <label><input type="checkbox" name="medical_history[]" value="gi_disorder" class="medical-checkbox"> GI Disorder</label>
      <label><input type="checkbox" name="medical_history[]" value="gut_disorder" class="medical-checkbox"> GUT Disorder</label>
      <label><input type="checkbox" name="medical_history[]" value="hepatitis" class="medical-checkbox"> Hepatitis</label>
      <label><input type="checkbox" name="medical_history[]" value="heart_disease" class="medical-checkbox"> Heart Disease</label>
      <label><input type="checkbox" name="medical_history[]" value="blood_dyscrasias" class="medical-checkbox"> Blood Dyscrasias</label>
      <label><input type="checkbox" name="medical_history[]" value="hypertension" class="medical-checkbox"> Hypertension</label>
      <label><input type="checkbox" name="medical_history[]" value="pregnancy" class="medical-checkbox"> Pregnancy</label>
      <label><input type="checkbox" name="medical_history[]" value="syncope" class="medical-checkbox"> Syncope</label>
      <label><input type="checkbox" name="medical_history[]" value="diabetes" class="medical-checkbox"> Diabetes</label>

      <div class="button-group">
        <button type="submit" name="back">Back</button>
        <button type="submit">Next</button>
      </div>
    </form>

    <script>
      // JavaScript to handle "None" checkbox behavior
      function toggleNone(checkbox) {
        const medicalCheckboxes = document.querySelectorAll('.medical-checkbox');
        if (checkbox.checked) {
          // If "None" is checked, uncheck all other checkboxes
          medicalCheckboxes.forEach(cb => cb.checked = false);
        }
      }

      // Uncheck "None" if any other checkbox is selected
      document.querySelectorAll('.medical-checkbox').forEach(cb => {
        cb.addEventListener('change', () => {
          const noneCheckbox = document.getElementById('none-checkbox');
          if (cb.checked) {
            noneCheckbox.checked = false;
          }
        });
      });
    </script>
  <?php elseif ($step == 5): ?>
    <h1>Services to Avail</h1>
    <form method="POST">
      <input type="hidden" name="first_name" value="<?php echo htmlspecialchars($_POST['first_name'] ?? ''); ?>">
      <input type="hidden" name="last_name" value="<?php echo htmlspecialchars($_POST['last_name'] ?? ''); ?>">
      <input type="hidden" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
      <input type="hidden" name="step" value="5">

      <!-- Services Checkboxes -->
      <label><input type="checkbox" name="services_availed[]" value="oral_consultation" class="service-checkbox"> Oral Consultation</label>
      <label><input type="checkbox" name="services_availed[]" value="oral_prophylaxis" class="service-checkbox"> Oral Prophylaxis</label>
      <label><input type="checkbox" name="services_availed[]" value="restorative_treatment" class="service-checkbox"> Restorative Treatment</label>
      <label><input type="checkbox" name="services_availed[]" value="tooth_extraction" class="service-checkbox"> Tooth Extraction</label>
      <label><input type="checkbox" name="services_availed[]" value="dentures" class="service-checkbox"> Dentures</label>
      <label><input type="checkbox" name="services_availed[]" value="crowns_veneers" class="service-checkbox"> Crowns/Veneers</label>
      <label><input type="checkbox" name="services_availed[]" value="root_canal_treatment" class="service-checkbox"> Root Canal Treatment</label>
      <label><input type="checkbox" name="services_availed[]" value="braces" class="service-checkbox"> Braces</label>
      <label><input type="checkbox" name="services_availed[]" value="cosmetic_dentistry" class="service-checkbox"> Cosmetic Dentistry</label>
      <label><input type="checkbox" name="services_availed[]" value="teeth_whitening" class="service-checkbox"> Teeth Whitening</label>
      <label><input type="checkbox" name="services_availed[]" value="pediatric_dentistry" class="service-checkbox"> Pediatric Dentistry</label>
      <label><input type="checkbox" name="services_availed[]" value="dental_xray" class="service-checkbox"> Dental X-ray</label>
      <label><input type="checkbox" name="services_availed[]" value="oral_surgery" class="service-checkbox"> Oral Surgery</label>
      <label><input type="checkbox" name="services_availed[]" value="dental_implants" class="service-checkbox"> Dental Implants</label>

      <div class="button-group">
        <button type="submit" name="back">Back</button>
        <button type="submit">Next</button>
      </div>
    </form>

    <script>
      // JavaScript to ensure only one checkbox can be selected at a time
      const serviceCheckboxes = document.querySelectorAll('.service-checkbox');
      serviceCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', () => {
          if (checkbox.checked) {
            // Uncheck all other checkboxes
            serviceCheckboxes.forEach(cb => {
              if (cb !== checkbox) {
                cb.checked = false;
              }
            });
          }
        });
      });
    </script>
  <?php elseif ($step == 6): ?>
<h1>Appointment Schedule</h1>
<form method="POST" action="appointments-confirmation.php">
  <input type="hidden" name="first_name" value="<?php echo htmlspecialchars($_POST['first_name'] ?? ''); ?>">
  <input type="hidden" name="last_name" value="<?php echo htmlspecialchars($_POST['last_name'] ?? ''); ?>">
  <input type="hidden" name="email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
  <input type="hidden" name="services" value="<?php echo htmlspecialchars(implode(', ', $_POST['services_availed'] ?? [])); ?>">

  <label for="appointment_date">Pick a Date:</label>
  <input type="text" id="appointment_date" name="appointment_date" required><br>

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

<!-- Include Flatpickr -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<script>
  flatpickr("#appointment_date", {
    minDate: "today",
    dateFormat: "Y-m-d",
    disable: [
      function(date) {
        // Disable Saturdays (6) and Sundays (0)
        return (date.getDay() === 0 || date.getDay() === 6);
      }
    ],
  });
</script>
<?php endif; ?>

<?php
$content = ob_get_clean();
include './assets/templates/template.php';
?>