<?php
session_start(); // Start the session at the top of the file
$title = "New Appointment";
require 'db.php'; // Include the database connection

// Handle AJAX request for fetching booked times
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['appointment_date'])) {
    $date = $_POST['appointment_date'];

    try {
        // Fetch all booked times for the given date
        $stmt = $pdo->prepare("SELECT DATE_FORMAT(appointment_date, '%H:%i') AS booked_time FROM appointment WHERE DATE(appointment_date) = ?");
        $stmt->execute([$date]);
        $bookedTimes = $stmt->fetchAll(PDO::FETCH_COLUMN);

        echo json_encode(['booked_times' => $bookedTimes]);
        exit; // Stop further execution for AJAX requests
    } catch (PDOException $e) {
        echo json_encode(['error' => $e->getMessage()]);
        exit; // Stop further execution for AJAX requests
    }
}

// Determine the current step
$step = isset($_POST['step']) ? $_POST['step'] : (isset($_GET['step']) ? $_GET['step'] : 1);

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
        <label><input type="checkbox" class="dental-checkbox" name="dental_history[]" value="arxn_to_anes" disabled> Arxn to Anes</label><br>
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
      <label><input type="radio" name="services_availed" value="oral_consultation" required> Oral Consultation</label><br>
    <label><input type="radio" name="services_availed" value="oral_prophylaxis"> Oral Prophylaxis</label><br>
  <label><input type="radio" name="services_availed" value="restorative_treatment"> Restorative Treatment</label><br>
  <label><input type="radio" name="services_availed" value="tooth_extraction"> Tooth Extraction</label><br>
  <label><input type="radio" name="services_availed" value="dentures"> Dentures</label><br>
  <label><input type="radio" name="services_availed" value="crowns_veneers"> Crowns/Veneers</label><br>
  <label><input type="radio" name="services_availed" value="root_canal_treatment"> Root Canal Treatment</label><br>
  <label><input type="radio" name="services_availed" value="braces"> Braces</label><br>
  <label><input type="radio" name="services_availed" value="cosmetic_dentistry"> Cosmetic Dentistry</label><br>
  <label><input type="radio" name="services_availed" value="teeth_whitening"> Teeth Whitening</label><br>
  <label><input type="radio" name="services_availed" value="pediatric_dentistry"> Pediatric Dentistry</label><br>
  <label><input type="radio" name="services_availed" value="dental_xray"> Dental X-ray</label><br>
  <label><input type="radio" name="services_availed" value="oral_surgery"> Oral Surgery</label><br>
  <label><input type="radio" name="services_availed" value="dental_implants"> Dental Implants</label><br>

      <div class="button-group">
        <button type="submit" name="back">Back</button>
        <button type="submit">Next</button>
      </div>
    </form>

    <!-- Logic for getting the appointment_time from appointments-confirmation -->
    <!-- Then putting it in the step 5 so that it reads the appointmentDateTimeFormatted -->
    <input type="hidden" name="appointment_date_time" value="<?php echo htmlspecialchars($appointmentDateTimeFormatted ?? ''); ?>">  

  <?php elseif ($step == 5): ?>
    <h1>Appointment Schedule</h1>
    <form method="POST" action="appointments-confirmation.php">
    <input type="hidden" name="step" value="5">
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
      <input type="hidden" name="services_availed" value="<?php echo htmlspecialchars($_SESSION['services_availed'] ?? ''); ?>">
      <input type="hidden" name="last_dental_visit" value="<?php echo htmlspecialchars($_SESSION['last_dental_visit'] ?? ''); ?>">
      <!-- Appointment Date and Time -->
      <label for="appointment_date">Pick a Date:</label>
      <input type="text" id="appointment_date" name="appointment_date" required><br>

    <label for="appointment_time">Appointment Time:</label>
<div id="time-options" class="time-options">
    <button type="button" class="time-slot" data-time="09:30">9:30 AM</button>
    <button type="button" class="time-slot" data-time="10:30">10:30 AM</button>
    <button type="button" class="time-slot" data-time="11:30">11:30 AM</button>
    <button type="button" class="time-slot" data-time="13:30">1:30 PM</button>
    <button type="button" class="time-slot" data-time="14:30">2:30 PM</button>
    <button type="button" class="time-slot" data-time="15:30">3:30 PM</button>
</div>
<input type="hidden" id="appointment_time" name="appointment_time" required>
<br>

      <div class="button-group">
        <button type="submit" name="back">Back</button>
        <button type="submit" name="submit_form">Submit</button>
      </div>
    </form>

    <!-- Include Flatpickr Library -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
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
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const dateInput = document.getElementById('appointment_date');
            const timeButtons = document.querySelectorAll('.time-slot');
            const hiddenTimeInput = document.getElementById('appointment_time');

            // Disable all time buttons by default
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
                    const bookedTimes = data.booked_times || [];

                    // Reset all buttons to default state
                    timeButtons.forEach(button => {
                        button.classList.remove('disabled');
                        button.disabled = false;
                    });

                    // Disable booked times
                    bookedTimes.forEach(bookedTime => {
                        timeButtons.forEach(button => {
                            if (button.dataset.time === bookedTime) {
                                button.classList.add('disabled');
                                button.disabled = true;
                            }
                        });
                    });
                })
                .catch(error => console.error('Error:', error));
            }

            // Handle time slot selection
            timeButtons.forEach(button => {
                button.addEventListener('click', function () {
                    if (!this.classList.contains('disabled')) {
                        // Highlight the selected button
                        timeButtons.forEach(btn => btn.classList.remove('selected'));
                        this.classList.add('selected');

                        // Set the hidden input value
                        hiddenTimeInput.value = this.dataset.time;
                    }
                });
            });

            // Handle date selection
            dateInput.addEventListener('change', function () {
                const date = this.value;
                if (date) {
                    enableTimeButtons(); // Enable time buttons when a valid date is selected
                    fetchBookedTimes(date); // Fetch booked times for the selected date
                } else {
                    disableTimeButtons(); // Disable time buttons if no date is selected
                    hiddenTimeInput.value = ''; // Clear the hidden input value
                }
            });

            // Disable time buttons by default on page load
            disableTimeButtons();
        });
    </script>
  <?php endif; ?>
</div>

<?php
$content = ob_get_clean();
include './assets/templates/template.php';
?>

<?php
require 'db.php'; // Include the database connection

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $date = $_POST['appointment_date'];
    $time = $_POST['appointment_time'];
    $datetime = date("Y-m-d H:i:s", strtotime("$date $time"));

    try {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM appointment WHERE appointment_date = ?");
        $stmt->execute([$datetime]);
        $count = $stmt->fetchColumn();

        if ($count > 0) {
            echo json_encode(['available' => false, 'message' => 'This timeslot is already booked.']);
        } else {
            echo json_encode(['available' => true, 'message' => 'This timeslot is available.']);
        }
    } catch (PDOException $e) {
        echo json_encode(['error' => $e->getMessage()]);
    }
}
?>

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


<style>
  /* Modal Styles */
.modal {
    display: none; /* Hidden by default */
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5); /* Semi-transparent background */
    justify-content: center;
    align-items: center;
    z-index: 1000;
}

.modal-content {
    background: white;
    padding: 20px;
    border-radius: 8px;
    text-align: center;
    max-width: 400px;
    width: 90%;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
}

.modal-content p {
    margin-bottom: 20px;
    font-size: 16px;
    color: #333;
}

.modal-content button {
    padding: 10px 20px;
    background-color: #007BFF;
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
}

.modal-content button:hover {
    background-color: #0056b3;
}

/* Style for time buttons */
.time-options {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}

.time-slot {
    padding: 10px 20px;
    background-color: #007BFF;
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 14px;
}

.time-slot:hover {
    background-color: #0056b3;
}

.time-slot.disabled {
    background-color: #ccc;
    color: #666;
    cursor: not-allowed;
}

.time-slot.selected {
    background-color: #28a745;
    color: white;
    font-weight: bold;
}

</style>
