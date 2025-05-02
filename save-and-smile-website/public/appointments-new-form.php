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
        $_SESSION['medical_history'] = isset($_POST['medical_history']) ? $_POST['medical_history'] : [];
        $step = 3;

        // Clear session data for previous steps
        unset($_SESSION['dental_history'], $_SESSION['services_availed'], $_SESSION['appointment_date'], $_SESSION['appointment_time'], $_SESSION['remarks']);
    } elseif ($step == 3) {
        $_SESSION['dental_history'] = isset($_POST['dental_history']) ? $_POST['dental_history'] : [];
        $_SESSION['last_dental_visit'] = isset($_POST['last_dental_visit']) ? $_POST['last_dental_visit'] : null;
        $step = 4;

        // Clear session data for previous steps
        unset($_SESSION['services_availed'], $_SESSION['appointment_date'], $_SESSION['appointment_time'], $_SESSION['remarks']);
    } elseif ($step == 4) {
        // Save Step 4 data to the session
        $_SESSION['services_availed'] = isset($_POST['services_availed']) ? $_POST['services_availed'] : '';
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
    <div class="step-1-container">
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
    </div>
    <?php elseif ($step == 2): ?>
    <div class="step-2-container">
        <h1>Medical History</h1>
        <form method="POST">
            <input type="hidden" name="step" value="2">
            <!-- Medical History Checkboxes -->
            <div class="medical-history-options">
                <label>
                    <input type="checkbox" name="medical_history[]" value="none" id="none-checkbox" onclick="toggleNone(this)"> None
                </label>
                <label>
                    <input type="checkbox" name="medical_history[]" value="hospitalization" class="medical-checkbox"> Hospitalization
                </label>
                <label>
                    <input type="checkbox" name="medical_history[]" value="cns disorder" class="medical-checkbox"> CNS Disorder
                </label>
                <label>
                    <input type="checkbox" name="medical_history[]" value="lung disorder" class="medical-checkbox"> Lung/Respiratory Disorder
                </label>
                <label>
                    <input type="checkbox" name="medical_history[]" value="thyroid disorder" class="medical-checkbox"> Thyroid Gland Disorder
                </label>
                <label>
                    <input type="checkbox" name="medical_history[]" value="gi disorder" class="medical-checkbox"> GI Disorder
                </label>
                <label>
                    <input type="checkbox" name="medical_history[]" value="gut disorder" class="medical-checkbox"> GUT Disorder
                </label>
                <label>
                    <input type="checkbox" name="medical_history[]" value="hepatitis" class="medical-checkbox"> Hepatitis
                </label>
                <label>
                    <input type="checkbox" name="medical_history[]" value="heart disease" class="medical-checkbox"> Heart Disease
                </label>
                <label>
                    <input type="checkbox" name="medical_history[]" value="blood dyscrasias" class="medical-checkbox"> Blood Dyscrasias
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
            </div>
            <div class="button-group">
                <button type="submit" name="back">Back</button>
                <button type="submit">Next</button>
            </div>
        </form>
    </div>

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

        <!-- Last Dental Visit (optional) -->
        <label for="last_dental_visit">Last Dental Visit:</label>
        <input type="date" id="last_dental_visit" name="last_dental_visit"><br>

        <!-- Dental History Checkboxes (disabled initially) -->
        <label><input type="checkbox" class="dental-checkbox" name="dental_history[]" value="extraction" disabled> Extraction</label><br>
        <label><input type="checkbox" class="dental-checkbox" name="dental_history[]" value="arxn to anesthesia" disabled> Arxn to Anes</label><br>
        <label><input type="checkbox" class="dental-checkbox" name="dental_history[]" value="swelling" disabled> Swelling</label><br>
        <label><input type="checkbox" class="dental-checkbox" name="dental_history[]" value="stain" disabled> Stain</label><br>
        <label><input type="checkbox" class="dental-checkbox" name="dental_history[]" value="calculus" disabled> Calculus</label><br>
        <label><input type="checkbox" class="dental-checkbox" name="dental_history[]" value="gingivitis" disabled> Gingivitis</label><br>

        <div class="button-group">
            <button type="submit" name="back">Back</button>
            <button type="submit">Next</button>
        </div>
    </form>

    <script>
        // Get the last dental visit field and all checkboxes
        const lastDentalVisitInput = document.getElementById('last_dental_visit');
        const checkboxes = document.querySelectorAll('.dental-checkbox');

        // Function to toggle checkboxes based on the date input
        function toggleCheckboxes() {
            if (lastDentalVisitInput.value) {
            // Enable checkboxes if a valid date is selected
            checkboxes.forEach(checkbox => checkbox.disabled = false);
            } else {
            // Disable checkboxes if the date is cleared
            checkboxes.forEach(checkbox => checkbox.disabled = true);
            // Reset all checkboxes to unchecked if date is cleared
            checkboxes.forEach(checkbox => checkbox.checked = false);
            }
        }

        // Function to check if the date is cleared when a checkbox is clicked
        function checkDateBeforeCheckbox(event) {
            if (!lastDentalVisitInput.value) {
            alert('Please provide a valid date for the last dental visit before selecting any checkboxes.');
            event.preventDefault(); // Prevent checkbox from being checked
            }
        }

        // Event listener for the last dental visit input field
        lastDentalVisitInput.addEventListener('input', toggleCheckboxes);

        // Add event listener to checkboxes to alert if selected while date is missing
        checkboxes.forEach(checkbox => {
            checkbox.addEventListener('click', checkDateBeforeCheckbox);
        });

        // Initial check when the page loads (to handle pre-filled data or empty input)
        toggleCheckboxes();
    </script>

    <?php elseif ($step == 4): ?>
    <h1>Services to Avail</h1>
    <form method="POST">
      <input type="hidden" name="step" value="4">
      
      <!-- Services Checkboxes -->
      <label><input type="radio" name="services_availed" value="oral consultation" required> Oral Consultation</label><br>
    <label><input type="radio" name="services_availed" value="oral prophylaxis"> Oral Prophylaxis</label><br>
  <label><input type="radio" name="services_availed" value="restorative treatment"> Restorative Treatment</label><br>
  <label><input type="radio" name="services_availed" value="tooth extraction"> Tooth Extraction</label><br>
  <label><input type="radio" name="services_availed" value="dentures"> Dentures</label><br>
  <label><input type="radio" name="services_availed" value="crowns veneers"> Crowns/Veneers</label><br>
  <label><input type="radio" name="services_availed" value="root canal treatment"> Root Canal Treatment</label><br>
  <label><input type="radio" name="services_availed" value="braces"> Braces</label><br>
  <label><input type="radio" name="services_availed" value="cosmetic dentistry"> Cosmetic Dentistry</label><br>
  <label><input type="radio" name="services_availed" value="teeth whitening"> Teeth Whitening</label><br>
  <label><input type="radio" name="services_availed" value="pediatric dentistry"> Pediatric Dentistry</label><br>
  <label><input type="radio" name="services_availed" value="dental xray"> Dental X-ray</label><br>
  <label><input type="radio" name="services_availed" value="oral surgery"> Oral Surgery</label><br>
  <label><input type="radio" name="services_availed" value="dental implants"> Dental Implants</label><br>

      <div class="button-group">
        <button type="submit" name="back">Back</button>
        <button type="submit">Next</button>
      </div>
    </form>
  <?php elseif ($step == 5): ?>
    <h1>Appointment Schedule</h1>
    <form method="POST" action="appointments-confirmation.php">
      
      <input type="hidden" name="first_name" value="<?php echo htmlspecialchars($_SESSION['first_name'] ?? ''); ?>">
      <input type="hidden" name="last_name" value="<?php echo htmlspecialchars($_SESSION['last_name'] ?? ''); ?>">
      <input type="hidden" name="middle_name" value="<?php echo htmlspecialchars($_SESSION['middle_name'] ?? ''); ?>">
      <input type="hidden" name="address" value="<?php echo htmlspecialchars($_SESSION['address'] ?? ''); ?>">
      <input type="hidden" name="dob" value="<?php echo htmlspecialchars($_SESSION['dob'] ?? ''); ?>">
      <input type="hidden" name="contact" value="<?php echo htmlspecialchars($_SESSION['contact'] ?? ''); ?>">
      <input type="hidden" name="email" value="<?php echo htmlspecialchars($_SESSION['email'] ?? ''); ?>">
        

        <!-- FIX THIS NIGGA -->
        <?php foreach ($_SESSION['medical_history'] ?? [] as $med): ?>
        <input type="hidden" name="medical_history[]" value="<?php echo htmlspecialchars($med); ?>">
        <?php endforeach; ?>

        <?php foreach ($_SESSION['dental_history'] ?? [] as $dent): ?>
            <input type="hidden" name="dental_history[]" value="<?php echo htmlspecialchars($dent); ?>">
        <?php endforeach; ?>

      <input type="hidden" name="services_availed" value="<?php echo htmlspecialchars($_SESSION['services_availed'] ?? ''); ?>">
      <input type="hidden" name="last_dental_visit" value="<?php echo htmlspecialchars($_SESSION['last_dental_visit'] ?? ''); ?>">
       <!-- Appointment Date and Time -->
      <label for="appointment_date">Pick a Date:</label>
      <input type="text" id="appointment_date" name="appointment_date" required><br>

      <label for="appointment_time">Pick a Time:</label>
      <select id="appointment_time" name="appointment_time" required disabled>
        <option value="09:30:00">9:30 AM</option>
        <option value="10:30:00">10:30 AM</option>
        <option value="11:30:00">11:30 AM</option>
        <option value="13:30:00">1:30 PM</option>
        <option value="14:30:00">2:30 PM</option>
        <option value="15:30:00">3:30 PM</option>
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
          const timeSelect = document.getElementById("appointment_time");
          const allSlots = ["09:30:00", "10:30:00", "11:30:00", "13:30:00", "14:30:00", "15:30:00"];
          let bookedSlots = {};

          // Initialize Flatpickr for the date input
          const datePicker = flatpickr("#appointment_date", {
              minDate: "today",
              dateFormat: "Y-m-d",
              disable: [
                  function(date) {
                      // First check weekends
                      if (date.getDay() === 0 || date.getDay() === 6) {
                          return true;
                      }
                      
                      // Then check fully booked days
                      const dateStr = date.toISOString().split('T')[0];
                      const bookedForDay = bookedSlots[dateStr] || [];
                      return bookedForDay.length >= allSlots.length;
                  }
              ],
              onChange: function(selectedDates, dateStr) {
                  timeSelect.disabled = false;
                  timeSelect.innerHTML = "";

                  const bookedForDay = bookedSlots[dateStr] || [];
                  
                  allSlots.forEach(slot => {
                      const isBooked = bookedForDay.includes(slot);
                      const timeParts = slot.split(':');
                      const hour = parseInt(timeParts[0]);
                      const displayTime = `${hour > 12 ? hour - 12 : hour}:${timeParts[1]} ${hour >= 12 ? 'PM' : 'AM'}`;
                      
                      const option = new Option(
                          `${displayTime}${isBooked ? ' (Booked)' : ''}`,
                          slot,
                          false,
                          isBooked
                      );
                      option.disabled = isBooked;
                      timeSelect.add(option);
                  });
              }
          });

          // Fetch booked slots and update Flatpickr disable function
          fetch('get_booked_slots.php')
              .then(response => response.json())
              .then(data => {
                  bookedSlots = data;

                  datePicker.set('disable', [
                      function(date) {
                          const dateStr = date.toISOString().split('T')[0]; // Format date (YYYY-MM-DD)
                          const booked = bookedSlots[dateStr] || [];
                          return date.getDay() === 0 || date.getDay() === 6 || booked.length === allSlots.length;
                      }
                  ]);
              })
              .catch(error => console.error("Error fetching booked slots:", error));
      </script>
  <?php endif; ?>
</div>

<?php
$content = ob_get_clean();
include './assets/templates/template.php';
?>
