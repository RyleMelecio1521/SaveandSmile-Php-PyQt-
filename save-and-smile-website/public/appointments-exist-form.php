<?php
session_start(); // Ensure session is started
require 'db.php'; // Include the database connection

$title = "Existing Appointment";
$step = isset($_POST['step']) ? $_POST['step'] : 1;
$error = ""; // Variable to store error messages

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['back'])) {
        $step = max(1, $step - 1); // Go back one step, but not below step 1
    } elseif ($step == 1) {
        $lastName = htmlspecialchars($_POST['last_name']);
        $firstName = htmlspecialchars($_POST['first_name']);
        $dob = htmlspecialchars($_POST['dob']);
        $email = isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '';

        try {
            // If email is empty, fetch it from the database
            if (empty($email)) {
                $stmt = $pdo->prepare("SELECT pat_email FROM patient WHERE pat_lname = ? AND pat_fname = ? AND pat_dob = ?");
                $stmt->execute([$lastName, $firstName, $dob]);
                $existingEmail = $stmt->fetchColumn();

                if ($existingEmail) {
                    $email = $existingEmail; // Use the fetched email
                } else {
                    $error = "No email found for the provided details.";
                }
            }

            // Store the email in the session for traversal
            $_SESSION['email'] = $email;

            // Check if the patient exists
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM patient WHERE pat_lname = ? AND pat_fname = ? AND pat_dob = ? AND pat_email = ?");
            $stmt->execute([$lastName, $firstName, $dob, $email]);

            $count = $stmt->fetchColumn();

            if ($count > 0) {
                $step = 2;
            } else {
                $error = "This patient does not exist. Please check the details and try again.";
            }
        } catch (PDOException $e) {
            $error = "An error occurred while checking the patient: " . $e->getMessage();
        }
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
        $_SESSION['services_availed'] = isset($_POST['services_availed']) ? $_POST['services_availed'] : '';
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
    <?php if (!empty($error)): ?>
      <p class="error" style="color: red;"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>
    <form method="POST">
  <input type="hidden" name="step" value="1">
  
  <label for="last_name">Last Name:</label>
  <input type="text" id="last_name" name="last_name" required><br>
  
  <label for="first_name">First Name:</label>
  <input type="text" id="first_name" name="first_name" required><br>
  
  <label for="dob">Date of Birth:</label>
  <input type="date" id="dob" name="dob" required><br>
  
  <label for="email">Email (optional):</label>
  <input type="email" id="email" name="email" value="">
  <button type="submit">Next</button>
</form>
  <?php elseif ($step == 2): ?>
    <h1>Have you availed any of our services before?</h1>
    <form method="POST">
      <input type="hidden" name="step" value="2">
      <input type="hidden" name="first_name" value="<?php echo htmlspecialchars($_POST['first_name'] ?? ''); ?>">
      <input type="hidden" name="last_name" value="<?php echo htmlspecialchars($_POST['last_name'] ?? ''); ?>">
      <input type="hidden" name="dob" value="<?php echo htmlspecialchars($_POST['dob'] ?? ''); ?>">
      <input type="hidden" name="email" value="<?php echo htmlspecialchars($_SESSION['email'] ?? ''); ?>">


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
      <input type="hidden" name="dob" value="<?php echo htmlspecialchars($_POST['dob'] ?? ''); ?>">
      <input type="hidden" name="email" value="<?php echo htmlspecialchars($_SESSION['email'] ?? ''); ?>">

      <input type="hidden" name="step" value="3">
      <label for="last_dental_visit">Last Dental Visit:</label>
      <input type="date" id="last_dental_visit" name="last_dental_visit" required><br>
      <label><input type="checkbox" class="dental-checkbox" name="dental_history[]" value="extraction" disabled> Extraction</label>
      <label><input type="checkbox" class="dental-checkbox" name="dental_history[]" value="arxn_to_anes" disabled> ARXN to Anesthesia</label>
      <label><input type="checkbox" class="dental-checkbox" name="dental_history[]" value="complication" disabled> Complication</label>
      <label><input type="checkbox" class="dental-checkbox" name="dental_history[]" value="swelling" disabled> Swelling</label>
      <label><input type="checkbox" class="dental-checkbox" name="dental_history[]" value="stain" disabled> Stain</label>
      <label><input type="checkbox" class="dental-checkbox" name="dental_history[]" value="plaque" disabled> Plaque</label>
      <label><input type="checkbox" class="dental-checkbox" name="dental_history[]" value="calculus" disabled> Calculus</label>
      <label><input type="checkbox" class="dental-checkbox" name="dental_history[]" value="gingivitis" disabled> Gingivitis</label>
      <label><input type="checkbox" class="dental-checkbox" name="dental_history[]" value="periodontal_disease" disabled> Periodontal Disease</label>
      <div class="button-group">
        <button type="submit" name="back">Back</button>
        <button type="submit">Next</button>
      </div>
    </form>

    <script>
      // Get the date input and all checkboxes
      const lastDentalVisitInput = document.getElementById('last_dental_visit');
      const dentalCheckboxes = document.querySelectorAll('.dental-checkbox');

      // Function to toggle checkboxes based on the date input
      function toggleCheckboxes() {
          if (lastDentalVisitInput.value) {
              // Enable checkboxes if a valid date is selected
              dentalCheckboxes.forEach(checkbox => checkbox.disabled = false);
          } else {
              // Disable checkboxes if the date is cleared
              dentalCheckboxes.forEach(checkbox => checkbox.disabled = true);
              // Reset all checkboxes to unchecked if date is cleared
              dentalCheckboxes.forEach(checkbox => checkbox.checked = false);
          }
      }

      // Event listener for the date input field
      lastDentalVisitInput.addEventListener('input', toggleCheckboxes);

      // Initial check when the page loads (to handle pre-filled data or empty input)
      toggleCheckboxes();
    </script>
  <?php elseif ($step == 4): ?>
    <h1>Medical History</h1>
    <form method="POST">
        <input type="hidden" name="step" value="4">
        <input type="hidden" name="first_name" value="<?php echo htmlspecialchars($_POST['first_name'] ?? ''); ?>">
        <input type="hidden" name="last_name" value="<?php echo htmlspecialchars($_POST['last_name'] ?? ''); ?>">
        <input type="hidden" name="dob" value="<?php echo htmlspecialchars($_POST['dob'] ?? ''); ?>">
        <input type="hidden" name="email" value="<?php echo htmlspecialchars($_SESSION['email'] ?? ''); ?>">
        <input type="hidden" name="last_dental_visit" value="<?php echo htmlspecialchars($_POST['last_dental_visit'] ?? ''); ?>">

      <?php if (!empty($_POST['dental_history'])): ?>
          <?php foreach ($_POST['dental_history'] as $item): ?>
            <input type="hidden" name="dental_history[]" value="<?php echo htmlspecialchars($item); ?>">
          <?php endforeach; ?>
        <?php endif; ?>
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
      const noneCheckbox = document.getElementById('none-checkbox');
      const medicalCheckboxes = document.querySelectorAll('.medical-checkbox');

      // Function to toggle other checkboxes based on the "None" checkbox
      function toggleNone(checkbox) {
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
      medicalCheckboxes.forEach(cb => {
        cb.addEventListener('change', () => {
          if (cb.checked) {
            noneCheckbox.checked = false;
            noneCheckbox.disabled = false; // Ensure "None" can be re-selected
          }
        });
      });
    </script>
  <?php elseif ($step == 5): ?>
    <h1>Services to Avail</h1>
    <form method="POST">
        <input type="hidden" name="step" value="5">
        <input type="hidden" name="first_name" value="<?php echo htmlspecialchars($_POST['first_name'] ?? ''); ?>">
        <input type="hidden" name="last_name" value="<?php echo htmlspecialchars($_POST['last_name'] ?? ''); ?>">
        <input type="hidden" name="dob" value="<?php echo htmlspecialchars($_POST['dob'] ?? ''); ?>">
        <input type="hidden" name="email" value="<?php echo htmlspecialchars($_SESSION['email'] ?? ''); ?>">
        <input type="hidden" name="last_dental_visit" value="<?php echo htmlspecialchars($_POST['last_dental_visit'] ?? ''); ?>">


      <?php if (!empty($_POST['dental_history'])): ?>
          <?php foreach ($_POST['dental_history'] as $item): ?>
            <input type="hidden" name="dental_history[]" value="<?php echo htmlspecialchars($item); ?>">
          <?php endforeach; ?>
        <?php endif; ?>

        <?php if (!empty($_POST['medical_history'])): ?>
          <?php foreach ($_POST['medical_history'] as $item): ?>
            <input type="hidden" name="medical_history[]" value="<?php echo htmlspecialchars($item); ?>">
          <?php endforeach; ?>
        <?php endif; ?>
      <input type="hidden" name="step" value="5">

      <!-- Services Checkboxes -->
      <label><input type="checkbox" name="services_availed" value="oral_consultation" class="service-checkbox"> Oral Consultation</label>
      <label><input type="checkbox" name="services_availed" value="oral_prophylaxis" class="service-checkbox"> Oral Prophylaxis</label>
      <label><input type="checkbox" name="services_availed" value="restorative_treatment" class="service-checkbox"> Restorative Treatment</label>
      <label><input type="checkbox" name="services_availed" value="tooth_extraction" class="service-checkbox"> Tooth Extraction</label>
      <label><input type="checkbox" name="services_availed" value="dentures" class="service-checkbox"> Dentures</label>
      <label><input type="checkbox" name="services_availed" value="crowns_veneers" class="service-checkbox"> Crowns/Veneers</label>
      <label><input type="checkbox" name="services_availed" value="root_canal_treatment" class="service-checkbox"> Root Canal Treatment</label>
      <label><input type="checkbox" name="services_availed" value="braces" class="service-checkbox"> Braces</label>
      <label><input type="checkbox" name="services_availed" value="cosmetic_dentistry" class="service-checkbox"> Cosmetic Dentistry</label>
      <label><input type="checkbox" name="services_availed" value="teeth_whitening" class="service-checkbox"> Teeth Whitening</label>
      <label><input type="checkbox" name="services_availed" value="pediatric_dentistry" class="service-checkbox"> Pediatric Dentistry</label>
      <label><input type="checkbox" name="services_availed" value="dental_xray" class="service-checkbox"> Dental X-ray</label>
      <label><input type="checkbox" name="services_availed" value="oral_surgery" class="service-checkbox"> Oral Surgery</label>
      <label><input type="checkbox" name="services_availed" value="dental_implants" class="service-checkbox"> Dental Implants</label>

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
        <input type="hidden" name="step" value="6">
        <input type="hidden" name="first_name" value="<?php echo htmlspecialchars($_POST['first_name'] ?? ''); ?>">
        <input type="hidden" name="last_name" value="<?php echo htmlspecialchars($_POST['last_name'] ?? ''); ?>">
        <input type="hidden" name="dob" value="<?php echo htmlspecialchars($_POST['dob'] ?? ''); ?>">
        <input type="hidden" name="email" value="<?php echo htmlspecialchars($_SESSION['email'] ?? ''); ?>">
        <input type="hidden" name="last_dental_visit" value="<?php echo htmlspecialchars($_POST['last_dental_visit'] ?? ''); ?>">
        <input type="hidden" name="services_availed" value="<?php echo htmlspecialchars($_POST['services_availed'] ?? ''); ?>">
  
  <input type="hidden" name="step" value="6">
  <?php if (!empty($_POST['dental_history'])): ?>
      <?php foreach ($_POST['dental_history'] as $item): ?>
        <input type="hidden" name="dental_history[]" value="<?php echo htmlspecialchars($item); ?>">
      <?php endforeach; ?>
    <?php endif; ?>

    <?php if (!empty($_POST['medical_history'])): ?>
      <?php foreach ($_POST['medical_history'] as $item): ?>
        <input type="hidden" name="medical_history[]" value="<?php echo htmlspecialchars($item); ?>">
      <?php endforeach; ?>
    <?php endif; ?>

  <label for="appointment_date">Pick a Date:</label>
  <input type="text" id="appointment_date" name="appointment_date" required><br>

  <!-- Time Buttons -->
  <label for="appointment_time">Pick a Time:</label>
  <div id="time-options" class="time-options">
    <button type="button" class="time-slot" data-time="09:30:00" >9:30 AM</button>
    <button type="button" class="time-slot" data-time="10:30:00" >10:30 AM</button>
    <button type="button" class="time-slot" data-time="11:30:00" >11:30 AM</button>
    <button type="button" class="time-slot" data-time="13:30:00" >1:30 PM</button>
    <button type="button" class="time-slot" data-time="14:30:00" >2:30 PM</button>
    <button type="button" class="time-slot" data-time="15:30:00" >3:30 PM</button>
  </div>
  <input type="hidden" id="appointment_time" name="appointment_time" required><br>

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

<!-- CSS -->
<style>
  .time-slot.disabled {
    background-color: #ccc;
    color: #666;
    cursor: not-allowed;
  }

  .time-slot.selected {
    background-color: #28a745;
    color: white;
  }
</style>

<script>
  // Initialize Flatpickr for the date picker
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
      toggleTimeDropdown(dateStr); // Enable/disable time dropdown
    }
  });

  // Function to enable/disable the time dropdown
  function toggleTimeDropdown(dateStr) {
    const timeDropdown = document.getElementById('appointment_time');
    if (dateStr) {
      timeDropdown.disabled = false; // Enable the time dropdown if a date is selected
    } else {
      timeDropdown.disabled = true; // Disable the time dropdown if no date is selected
      timeDropdown.value = ""; // Reset the selected time
    }
  }

  // Disable the time dropdown by default on page load
  document.addEventListener('DOMContentLoaded', function () {
    const timeDropdown = document.getElementById('appointment_time');
    timeDropdown.disabled = true; // Disable the time dropdown initially
  });

  document.addEventListener('DOMContentLoaded', function () {
    const dateInput = document.getElementById('appointment_date');
    const timeButtons = document.querySelectorAll('.time-slot');
    const hiddenTimeInput = document.getElementById('appointment_time');

    // Disable all time buttons initially
    function disableTimeButtons() {
      timeButtons.forEach(button => {
        button.disabled = true;
        button.classList.add('disabled');
      });
    }

    // Enable all time buttons
    function enableTimeButtons() {
      timeButtons.forEach(button => {
        button.disabled = false;
        button.classList.remove('disabled');
      });
    }

    // Fetch booked times for the selected date
    function fetchBookedTimes(date) {
      fetch('appointments-new-form.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: new URLSearchParams({ appointment_date: date })
      })
        .then(response => response.json())
        .then(data => {
          if (data.error) {
            console.error('Error fetching booked times:', data.error);
            return;
          }

          const bookedTimes = data.booked_times || []; // Get the booked times array

          // Reset all buttons to enabled state
          enableTimeButtons();

          // Disable buttons for booked times
          bookedTimes.forEach(bookedTime => {
            timeButtons.forEach(button => {
              if (button.dataset.time === bookedTime) {
                button.disabled = true;
                button.classList.add('disabled');
              }
            });
          });
        })
        .catch(error => console.error('Error fetching booked times:', error));
    }

    // Handle user selecting a time slot
    timeButtons.forEach(button => {
      button.addEventListener('click', function () {
        if (!this.classList.contains('disabled')) {
          timeButtons.forEach(btn => btn.classList.remove('selected')); // Clear previous selection
          this.classList.add('selected'); // Highlight current selection
          hiddenTimeInput.value = this.dataset.time; // Store selected time
        }
      });
    });

    // Handle user selecting a date
    dateInput.addEventListener('change', function () {
      const date = this.value;
      if (date) {
        enableTimeButtons(); // Reset all buttons to enabled state
        fetchBookedTimes(date); // Fetch unavailable time slots for the selected date
      } else {
        disableTimeButtons(); // Disable all buttons if no date is selected
        hiddenTimeInput.value = ''; // Clear the hidden input value
      }
    });

    // Disable time buttons by default on page load
    disableTimeButtons();
  });
</script>

<?php if (isset($_GET['error']) && $_GET['error'] === 'booked'): ?>
<!-- Modal for Error -->
<div id="error-modal" class="modal">
  <div class="modal-content">
    <p>This timeslot is already booked. Please choose a different date or time.</p>
    <button id="close-modal">Close</button>
  </div>
</div>
<script>
  // Show the modal when the page loads
  document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('error-modal');
    const closeModal = document.getElementById('close-modal');

    // Display the modal
    modal.style.display = 'flex';

    // Close the modal when the "Close" button is clicked
    closeModal.addEventListener('click', function () {
      modal.style.display = 'none';
    });
  });
</script>
<?php endif; ?>
<?php endif; ?>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['appointment_date'])) {
    $date = $_POST['appointment_date'];

    try {
        // Query to fetch booked times in HH:MM:SS format
        $stmt = $pdo->prepare("SELECT TO_CHAR(appointment_time, 'HH24:MI:SS') AS booked_time FROM appointment WHERE appointment_date = :date AND status IN ('approved', 'pending', 'completed');");
        $stmt->execute([':date' => $date]);
        $bookedTimes = $stmt->fetchAll(PDO::FETCH_COLUMN);

        header('Content-Type: application/json');
        echo json_encode(['bookedTimes' => $bookedTimes]);
        exit; // Stop further execution for AJAX requests
    } catch (PDOException $e) {
        header('Content-Type: application/json');
        echo json_encode(['error' => $e->getMessage()]);
        exit; // Stop further execution for AJAX requests
    }
}
?>

<?php
$content = ob_get_clean();
include './assets/templates/template.php';
?>