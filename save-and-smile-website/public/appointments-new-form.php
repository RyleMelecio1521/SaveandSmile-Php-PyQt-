<?php
session_start(); // Start the session at the top of the file
$title = "New Appointment";
$step = isset($_POST['step']) ? $_POST['step'] : 1;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['back'])) {
        $step = max(1, $step - 1); // Go back one step, but not below step 1
    } elseif ($step == 1) {
        // Save Step 1 data to the session
        $_SESSION['first_name'] = htmlspecialchars($_POST['first_name']);
        $_SESSION['last_name'] = htmlspecialchars($_POST['last_name']);
        $_SESSION['middle_name'] = htmlspecialchars($_POST['middle_name']);
        $_SESSION['address'] = htmlspecialchars($_POST['address']);
        $_SESSION['dob'] = htmlspecialchars($_POST['dob']);
        $_SESSION['contact'] = htmlspecialchars($_POST['contact']);
        $_SESSION['email'] = htmlspecialchars($_POST['email']);
        $_SESSION['marital_status'] = htmlspecialchars($_POST['marital_status']);
        $step = 2;

        // Clear session data for previous steps
        unset($_SESSION['medical_history'], $_SESSION['dental_history'], $_SESSION['services_availed'], $_SESSION['appointment_date'], $_SESSION['appointment_time'], $_SESSION['remarks']);
    } elseif ($step == 2) {
        // Save Step 2 data to the session
        $_SESSION['medical_history'] = isset($_POST['medical_history']) ? $_POST['medical_history'] : [];
        $step = 3;

        // Clear session data for previous steps
        unset($_SESSION['dental_history'], $_SESSION['services_availed'], $_SESSION['appointment_date'], $_SESSION['appointment_time'], $_SESSION['remarks']);
    } elseif ($step == 3) {
        // Save Step 3 data to the session
        $_SESSION['dental_history'] = isset($_POST['dental_history']) ? $_POST['dental_history'] : [];
        $step = 4;

        // Clear session data for previous steps
        unset($_SESSION['services_availed'], $_SESSION['appointment_date'], $_SESSION['appointment_time'], $_SESSION['remarks']);
    } elseif ($step == 4) {
        // Save Step 4 data to the session
        $_SESSION['services_availed'] = isset($_POST['services_availed']) ? $_POST['services_availed'] : [];
        $step = 5;

        // Clear session data for previous steps
        unset($_SESSION['appointment_date'], $_SESSION['appointment_time'], $_SESSION['remarks']);
    } elseif ($step == 5) {
        // Save Step 5 data to the session
        $_SESSION['appointment_date'] = htmlspecialchars($_POST['appointment_date']);
        $_SESSION['appointment_time'] = htmlspecialchars($_POST['appointment_time']);
        $_SESSION['remarks'] = htmlspecialchars($_POST['remarks']);

        // Redirect to confirmation page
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
      <input type="text" id="first_name" name="first_name" value="" required><br>
      <label for="last_name">Last Name:</label>
      <input type="text" id="last_name" name="last_name" value="" required><br>
      <label for="middle_name">Middle Name:</label>
      <input type="text" id="middle_name" name="middle_name" value=""><br>
      <label for="address">Address:</label>
      <input type="text" id="address" name="address" value="" required><br>
      <label for="dob">Date of Birth:</label>
      <input type="date" id="dob" name="dob" value="" required><br>
      <label for="contact">Contact Number:</label>
      <input type="text" id="contact" name="contact" value="" required><br>
      <label for="email">Email:</label>
      <input type="email" id="email" name="email" value="" required><br>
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
    <form method="POST">
      <input type="hidden" name="step" value="2">
      <!-- Medical History Checkboxes -->
      <label>
        <input type="checkbox" name="medical_history[]" value="none" id="none-checkbox" onclick="toggleNone(this)"> None
      </label>
      <label>
        <input type="checkbox" name="medical_history[]" value="hospitalization" class="medical-checkbox"> Hospitalization
      </label>
      <label>
        <input type="checkbox" name="medical_history[]" value="cns_disorder" class="medical-checkbox"> CNS Disorder
      </label>
      <label>
        <input type="checkbox" name="medical_history[]" value="lung_disorder" class="medical-checkbox"> Lung/Respiratory Disorder
      </label>
      <label>
        <input type="checkbox" name="medical_history[]" value="thyroid_disorder" class="medical-checkbox"> Thyroid Gland Disorder
      </label>
      <label>
        <input type="checkbox" name="medical_history[]" value="gi_disorder" class="medical-checkbox"> GI Disorder
      </label>
      <label>
        <input type="checkbox" name="medical_history[]" value="gut_disorder" class="medical-checkbox"> GUT Disorder
      </label>
      <label>
        <input type="checkbox" name="medical_history[]" value="hepatitis" class="medical-checkbox"> Hepatitis
      </label>
      <label>
        <input type="checkbox" name="medical_history[]" value="heart_disease" class="medical-checkbox"> Heart Disease
      </label>
      <label>
        <input type="checkbox" name="medical_history[]" value="blood_dyscrasias" class="medical-checkbox"> Blood Dyscrasias
      </label>
      <label>
        <input type="checkbox" name="medical_history[]" value="hypertension" class="medical-checkbox"> Hypertension
      </label>
      <label>
        <input type="checkbox" name="medical_history[]" value="pregnancy" class="medical-checkbox"> Pregnancy
      </label>
      <label>
        <input type="checkbox" name="medical_history[]" value="syncope" class="medical-checkbox"> Syncope
      </label>
      <label>
        <input type="checkbox" name="medical_history[]" value="diabetes" class="medical-checkbox"> Diabetes
      </label>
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
          // If "None" is checked, disable all other checkboxes
          medicalCheckboxes.forEach(cb => {
            cb.checked = false;
            cb.disabled = true;
          });
        } else {
          // If "None" is unchecked, enable all other checkboxes
          medicalCheckboxes.forEach(cb => cb.disabled = false);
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
  <?php elseif ($step == 3): ?>
    <h1>Dental History</h1>
    <form method="POST">
      <input type="hidden" name="step" value="3">
      
      <!-- Last Dental Visit -->
      <label for="last_dental_visit">Last Dental Visit:</label>
      <input type="date" id="last_dental_visit" name="last_dental_visit" required><br>

      <!-- Dental History Checkboxes -->
      <label><input type="checkbox" name="dental_history[]" value="extraction"> Extraction</label><br>
      <label><input type="checkbox" name="dental_history[]" value="arxn_to_anes"> Arxn to Anes</label><br>
      <label for="complication">Complication (Comment):</label>
      <input type="text" id="complication" name="complication" placeholder="Describe any complications"><br>
      <label><input type="checkbox" name="dental_history[]" value="swelling"> Swelling</label><br>
      <label><input type="checkbox" name="dental_history[]" value="stain"> Stain</label><br>
      <label><input type="checkbox" name="dental_history[]" value="calculus"> Calculus</label><br>
      <label><input type="checkbox" name="dental_history[]" value="gingivitis"> Gingivitis</label><br>

      <!-- Pain Scale -->
      <label>Pain Scale:</label><br>
      <label><input type="checkbox" name="pain_scale[]" value="mild"> Mild</label>
      <label><input type="checkbox" name="pain_scale[]" value="moderate"> Moderate</label>
      <label><input type="checkbox" name="pain_scale[]" value="severe"> Severe</label><br>

      <div class="button-group">
        <button type="submit" name="back">Back</button>
        <button type="submit">Next</button>
      </div>
    </form>
    <?php elseif ($step == 4): ?>
    <h1>Services to Avail</h1>
    <form method="POST">
      <input type="hidden" name="step" value="4">
      
      <!-- Services Checkboxes -->
      <label><input type="checkbox" name="services_availed[]" value="oral_consultation" class="service-checkbox"> Oral Consultation</label><br>
      <label><input type="checkbox" name="services_availed[]" value="oral_prophylaxis" class="service-checkbox"> Oral Prophylaxis</label><br>
      <label><input type="checkbox" name="services_availed[]" value="restorative_treatment" class="service-checkbox"> Restorative Treatment</label><br>
      <label><input type="checkbox" name="services_availed[]" value="tooth_extraction" class="service-checkbox"> Tooth Extraction</label><br>
      <label><input type="checkbox" name="services_availed[]" value="dentures" class="service-checkbox"> Dentures</label><br>
      <label><input type="checkbox" name="services_availed[]" value="crowns_veneers" class="service-checkbox"> Crowns/Veneers</label><br>
      <label><input type="checkbox" name="services_availed[]" value="root_canal_treatment" class="service-checkbox"> Root Canal Treatment</label><br>
      <label><input type="checkbox" name="services_availed[]" value="braces" class="service-checkbox"> Braces</label><br>
      <label><input type="checkbox" name="services_availed[]" value="cosmetic_dentistry" class="service-checkbox"> Cosmetic Dentistry</label><br>
      <label><input type="checkbox" name="services_availed[]" value="teeth_whitening" class="service-checkbox"> Teeth Whitening</label><br>
      <label><input type="checkbox" name="services_availed[]" value="pediatric_dentistry" class="service-checkbox"> Pediatric Dentistry</label><br>
      <label><input type="checkbox" name="services_availed[]" value="dental_xray" class="service-checkbox"> Dental X-ray</label><br>
      <label><input type="checkbox" name="services_availed[]" value="oral_surgery" class="service-checkbox"> Oral Surgery</label><br>
      <label><input type="checkbox" name="services_availed[]" value="dental_implants" class="service-checkbox"> Dental Implants</label><br>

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
  <?php elseif ($step == 5): ?>
    <h1>Appointment Schedule</h1>
    <form method="POST" action="appointments-confirmation.php">
      <!-- Include hidden inputs for all previous data -->
      <input type="hidden" name="first_name" value="<?php echo htmlspecialchars($_SESSION['first_name'] ?? ''); ?>">
      <input type="hidden" name="last_name" value="<?php echo htmlspecialchars($_SESSION['last_name'] ?? ''); ?>">
      <input type="hidden" name="middle_name" value="<?php echo htmlspecialchars($_SESSION['middle_name'] ?? ''); ?>">
      <input type="hidden" name="address" value="<?php echo htmlspecialchars($_SESSION['address'] ?? ''); ?>">
      <input type="hidden" name="dob" value="<?php echo htmlspecialchars($_SESSION['dob'] ?? ''); ?>">
      <input type="hidden" name="contact" value="<?php echo htmlspecialchars($_SESSION['contact'] ?? ''); ?>">
      <input type="hidden" name="email" value="<?php echo htmlspecialchars($_SESSION['email'] ?? ''); ?>">
      <input type="hidden" name="medical_history" value="<?php echo htmlspecialchars(implode(', ', $_SESSION['medical_history'] ?? [])); ?>">
      <input type="hidden" name="dental_history" value="<?php echo htmlspecialchars(implode(', ', $_SESSION['dental_history'] ?? [])); ?>">
      <input type="hidden" name="services_availed" value="<?php echo htmlspecialchars(implode(', ', $_SESSION['services_availed'] ?? [])); ?>">

      <!-- Appointment Date and Time -->
      <label for="appointment_date">Pick a Date:</label>
      <input type="text" id="appointment_date" name="appointment_date" required><br>

      <label for="appointment_time">Pick a Time:</label>
      <select id="appointment_time" name="appointment_time" required>
        <option value="9:30">9:30 AM</option>
        <option value="10:30">10:30 AM</option>
        <option value="11:30">11:30 AM</option>
        <option value="1:30">1:30 PM</option>
        <option value="2:30">2:30 PM</option>
        <option value="3:30">3:30 PM</option>
      </select><br>

      <label for="remarks">Additional Concerns:</label>
      <input type="text" id="remarks" name="remarks" value="<?php echo htmlspecialchars($_SESSION['remarks'] ?? ''); ?>" placeholder="Remarks"><br>

      <div class="button-group">
        <button type="submit" name="back">Back</button>
        <button type="submit" name="submit_form">Submit</button>
      </div>
    </form>

    <!-- Include Flatpickr Library -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
      // Initialize Flatpickr
      flatpickr("#appointment_date", {
        minDate: "today", // Disable past dates
        disable: [
          function(date) {
            // Disable weekends (Saturday = 6, Sunday = 0)
            return (date.getDay() === 0 || date.getDay() === 6);
          }
        ],
        dateFormat: "Y-m-d", // Format the date as YYYY-MM-DD
        onChange: function(selectedDates, dateStr, instance) {
          console.log("Selected date:", dateStr); // Debugging output
        }
      });
    </script>
  <?php endif; ?>
</div>

<?php
$content = ob_get_clean();
include './assets/templates/template.php';
?>
