<?php
session_start(); // Start the session at the top of the file
$title = "New Appointment";
require 'db.php'; // Include the database connection

// Fetch conditions for medical history
$stmt = $pdo->query("SELECT * FROM condition ORDER BY condition_name");
$conditions = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch procedures for dental history
$stmt = $pdo->query("SELECT * FROM procedure ORDER BY procedure_name");
$procedures = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch services
$stmt = $pdo->query("SELECT * FROM services ORDER BY services_name");
$services = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Handle AJAX request for fetching booked times
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['appointment_date'])) {
    $date = $_POST['appointment_date'];

    try {
        // Return time as HH24:MI:SS (e.g., 13:30:00)
        $stmt = $pdo->prepare("SELECT TO_CHAR(appointment_time, 'HH24:MI:SS') AS booked_time FROM appointment WHERE appointment_date = :date AND status IN ('approved', 'pending', 'completed');");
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
        // Convert all text inputs to lowercase before sanitizing
        $firstName = strtolower(trim($_POST['first_name']));
        $lastName = strtolower(trim($_POST['last_name']));
        $middleName = strtolower(trim($_POST['middle_name']));
        $address = strtolower(trim($_POST['address']));
        $dob = htmlspecialchars($_POST['dob']);
        $contact = htmlspecialchars($_POST['contact']);
        $email = strtolower(trim($_POST['email']));
        $maritalStatus = strtolower(trim($_POST['marital_status']));

        // First, check if email already exists
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM patient WHERE LOWER(pat_email) = ?");
    $stmt->execute([$email]);
    $emailExists = $stmt->fetchColumn();

    if ($emailExists > 0) {
        $_SESSION['error_message'] = 'This email is already registered. Please use a different email or use the existing patient form.';
        header('Location: ?step=1');
        exit;
    }

    // Then check if patient exists with same name and DOB
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM patient WHERE 
    LOWER(pat_fname) = LOWER(?) AND 
    LOWER(pat_mname) = LOWER(?) AND 
    LOWER(pat_lname) = LOWER(?) AND 
    pat_dob = ?");

// Convert input to lowercase before checking
$firstName = strtolower(trim($_POST['first_name']));
$middleName = strtolower(trim($_POST['middle_name']));
$lastName = strtolower(trim($_POST['last_name']));
$dob = $_POST['dob'];

$stmt->execute([$firstName, $middleName, $lastName, $dob]);
$patientExists = $stmt->fetchColumn();

if ($patientExists > 0) {
    $_SESSION['error_message'] = 'A patient with this name and date of birth already exists. Please use the existing patient form.';
    header('Location: ?step=1');
    exit;
}

        // Store sanitized lowercase values in session
        $_SESSION['first_name'] = $firstName;
        $_SESSION['last_name'] = $lastName;
        $_SESSION['middle_name'] = $middleName;
        $_SESSION['address'] = $address;
        $_SESSION['dob'] = $dob;
        $_SESSION['contact'] = $contact;
        $_SESSION['email'] = $email;
        $_SESSION['marital_status'] = $maritalStatus;
        
        // Clear session data for previous steps
        unset(
            $_SESSION['medical_history'], 
            $_SESSION['dental_history'], 
            $_SESSION['services_id'],
            $_SESSION['appointment_date'], 
            $_SESSION['appointment_time'], 
            $_SESSION['remarks']
        );

        $step = 2;
        header('Location: ?step=2');
        exit;
    } elseif ($step == 2) {
        // Save Step 2 data to the session
        $_SESSION['medical_history'] = isset($_POST['medical_history']) ? $_POST['medical_history'] : [];
        $step = 3;

        // Clear session data for previous steps
        unset(
        $_SESSION['dental_history'], 
        $_SESSION['services_id'],  // Changed from services_availed
        $_SESSION['appointment_date'], 
        $_SESSION['appointment_time'], 
        $_SESSION['remarks']
    );
    } elseif ($step == 3) {
        // Save Step 3 data to the session
        $_SESSION['dental_history'] = isset($_POST['dental_history']) ? $_POST['dental_history'] : [];
        $_SESSION['last_dental_visit'] = isset($_POST['last_dental_visit']) ? $_POST['last_dental_visit'] : null;
        $step = 4;

        // Clear session data for previous steps
        unset(
        $_SESSION['services_id'],  // Changed from services_availed
        $_SESSION['appointment_date'], 
        $_SESSION['appointment_time'], 
        $_SESSION['remarks']
    );
    } elseif ($step == 4) {
    // Save Step 4 data to the session
    $_SESSION['services_id'] = isset($_POST['services_id']) ? $_POST['services_id'] : ''; // Changed from services_availed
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
<link rel="stylesheet" href="./assets/styles/appointments-new-form.css">

<div class="appointments-index-page">
  <?php if ($step == 1): ?>
    <div class="step-1-container">
        <h1>Patient Information</h1>
        <div class="form-wrapper">
            <?php if (isset($_SESSION['error_message'])): ?>
                <div class="error-message">
                    <?php 
                    echo $_SESSION['error_message'];
                    unset($_SESSION['error_message']);
                    ?>
                    <br>
                    <a href="appointments-exist-form.php">Click here for existing patient form</a>
                </div>
            <?php endif; ?>
            
            <form method="POST" class="patient-form">
                <input type="hidden" name="step" value="1">
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="first_name">First Name</label>
                        <input type="text" id="first_name" name="first_name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="middle_name">Middle Name</label>
                        <input type="text" id="middle_name" name="middle_name">
                    </div>
                    
                    <div class="form-group">
                        <label for="last_name">Last Name</label>
                        <input type="text" id="last_name" name="last_name" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="dob">Date of Birth</label>
                        <input type="date" id="dob" name="dob" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="marital_status">Marital Status</label>
                        <select id="marital_status" name="marital_status" required>
                            <option value="" disabled selected>Select status</option>
                            <option value="single">Single</option>
                            <option value="married">Married</option>
                            <option value="divorced">Divorced</option>
                            <option value="widowed">Widowed</option>
                        </select>
                    </div>
                </div>

                <div class="form-group full-width">
                    <label for="address">Address</label>
                    <input type="text" id="address" name="address" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="contact">Contact Number</label>
                        <input type="text" id="contact" name="contact" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-next">Next</button>
                </div>
            </form>
        </div>
    </div>

    <style>
        .step-1-container {
    max-width: 800px;
    margin: 0 auto;
    padding: 20px;
}

.step-1-container h1 {
    text-align: center;
    color:rgb(80, 44, 79);
    margin-bottom: 30px;
    font-size: 2em;
}

.form-wrapper {
    background: #fff;
    padding: 30px;
    border-radius: 10px;
}

.patient-form {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.form-row {
    display: flex;
    gap: 20px;
    margin-bottom: 10px;
}

.form-group {
    flex: 1;
    display: flex;
    flex-direction: column;
}

.form-group.full-width {
    width: 100%;
}

.form-group label {
    font-size: 14px;
    color: #4a5568;
    margin-bottom: 5px;
    font-weight: 500;
}

.form-group input,
.form-group select {
    padding: 10px;
    border: 1px solid #e2e8f0;
    border-radius: 6px;
    font-size: 14px;
    transition: all 0.3s ease;
}

.form-group input:focus,
.form-group select:focus {
    border-color: #4299e1;
    box-shadow: 0 0 0 3px rgba(66, 153, 225, 0.1);
    outline: none;
}

.form-actions {
    display: flex;
    justify-content: flex-end;
    margin-top: 20px;
}

.btn-next {
    background-color: #4299e1;
    color: white;
    padding: 12px 24px;
    border: none;
    border-radius: 6px;
    font-size: 16px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

.btn-next:hover {
    background-color: #3182ce;
}
@media (max-width: 768px) {
    .form-row {
        flex-direction: column;
        gap: 10px;
    }
    
    .form-wrapper {
        padding: 20px;
    }
    
    .step-1-container {
        padding: 10px;
    }
}   
    </style>

   <?php elseif ($step == 2): ?>
    <div class="step-2-container">
        <h1>Medical History</h1>
        <form method="POST">
            <input type="hidden" name="step" value="2">
            <div class="medical-history-options">
                <?php foreach ($conditions as $condition): ?>
                <div class="checkbox-container">
                    <label class="cl-checkbox">
                        <input type="checkbox" 
                               name="medical_history[]" 
                               value="<?= htmlspecialchars($condition['condition_id']) ?>" 
                               class="medical-checkbox">
                        <span><?= htmlspecialchars($condition['condition_name']) ?></span>
                    </label>
                </div>
                <?php endforeach; ?>
                <!-- None option as part of the grid -->
                <div class="checkbox-container">
                    <label class="cl-checkbox">
                        <input type="checkbox" 
                               name="medical_history[]" 
                               value="none" 
                               id="none-checkbox" 
                               onclick="toggleNone(this)">
                        <span>None</span>
                    </label>
                </div>
            </div>
            <div class="button-group">
                <button type="submit" name="back">Back</button>
                <button type="submit">Next</button>
            </div>
        </form>

    <style>
        .medical-history-options {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    padding: 20px;
    max-width: 800px;
    margin: 0 auto;
}

.checkbox-container {
    display: flex;
    justify-content: center;
    padding: 10px;
}

.cl-checkbox {
    display: flex;
    align-items: center;
    width: 100%;
    max-width: 300px;
    padding: 12px 15px;
    background: #f8f9fa;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.cl-checkbox:hover {
    background: #e9ecef;
    transform: translateY(-2px);
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.cl-checkbox input[type="checkbox"] {
    margin-right: 10px;
}

.cl-checkbox span {
    margin-left: 10px;
    font-size: 14px;
    color: #495057;
}

.button-group {
    display: flex;
    justify-content: center;
    gap: 10px;
    margin-top: 20px;
}

.button-group button {
    padding: 10px 20px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    transition: background-color 0.3s;
}

.button-group button[name="back"] {
    background-color: #4299e1;
    color: white;
}

.button-group button[type="submit"]:not([name="back"]) {
    background-color: #4299e1;
    color: white;
}

@media (max-width: 768px) {
    .medical-history-options {
        grid-template-columns: 1fr;
        padding: 10px;
    }
    
    .cl-checkbox {
        max-width: 100%;
    }
}
    </style>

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
        <div class="date-container">
            <label for="last_dental_visit">Last Dental Visit:</label>
            <input type="date" id="last_dental_visit" name="last_dental_visit">
        </div>

        <!-- Dental History Checkboxes -->
        <div class="dental-history-options">
            <?php foreach ($procedures as $procedure): ?>
            <div class="checkbox-wrapper">
                <label class="cl-checkbox">
                    <input type="checkbox" 
                           class="dental-checkbox" 
                           name="dental_history[]" 
                           value="<?= htmlspecialchars($procedure['procedure_id']) ?>" 
                           disabled>
                    <span><?= htmlspecialchars($procedure['procedure_name']) ?></span>
                </label>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="button-group">
            <button type="submit" name="back">Back</button>
            <button type="submit">Next</button>
        </div>
    </form>
    
    <script>
        // Keep your existing JavaScript for handling the dental checkboxes
        const lastDentalVisitInput = document.getElementById('last_dental_visit');
        const checkboxes = document.querySelectorAll('.dental-checkbox');

        function toggleCheckboxes() {
            const isDateSelected = lastDentalVisitInput.value !== '';
            checkboxes.forEach(checkbox => {
                checkbox.disabled = !isDateSelected;
                if (!isDateSelected) checkbox.checked = false;
            });
        }

        function checkDateBeforeCheckbox(event) {
            if (!lastDentalVisitInput.value) {
                alert('Please provide a valid date for the last dental visit before selecting any checkboxes.');
                event.preventDefault();
            }
        }

        lastDentalVisitInput.addEventListener('input', toggleCheckboxes);
        checkboxes.forEach(checkbox => {
            checkbox.addEventListener('click', checkDateBeforeCheckbox);
        });

        toggleCheckboxes();
    </script>

    <?php elseif ($step == 4): ?>
    <h1>Services to Avail</h1>
    <form method="POST">
        <input type="hidden" name="step" value="4">
        
        <!-- Services Radio Buttons -->
        <div class="services-options">
            <?php foreach ($services as $service): ?>
            <div class="service-wrapper">
                <label class="cbx">
                    <input type="radio" 
                           name="services_id"
                           value="<?= htmlspecialchars($service['services_id']) ?>" 
                           <?= $service === reset($services) ? 'required' : '' ?>>
                    <span class="service-name"><?= htmlspecialchars($service['services_name']) ?></span>
                </label>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="button-group">
            <button type="submit" name="back">Back</button>
            <button type="submit">Next</button>
        </div>
    </form>


  <?php elseif ($step == 5): ?>
    <h1>Appointment Schedule</h1>
    <form method="POST" action="appointments-confirmation.php">
    <input type="hidden" name="step" value="5">
      <!-- Include hidden inputs for all previous data -->
      <input type="hidden" name="first_name" value="<?= htmlspecialchars($_SESSION['first_name']) ?>">
      <input type="hidden" name="last_name" value="<?= htmlspecialchars($_SESSION['last_name']) ?>">
      <input type="hidden" name="middle_name" value="<?= htmlspecialchars($_SESSION['middle_name']) ?>">
      <input type="hidden" name="dob" value="<?= htmlspecialchars($_SESSION['dob']) ?>">
      <input type="hidden" name="email" value="<?= htmlspecialchars($_SESSION['email']) ?>">
      <input type="hidden" name="contact" value="<?= htmlspecialchars($_SESSION['contact']) ?>">
      <input type="hidden" name="address" value="<?= htmlspecialchars($_SESSION['address']) ?>">
      <input type="hidden" name="last_dental_visit" value="<?= htmlspecialchars($_SESSION['last_dental_visit']) ?>">
      <input type="hidden" name="services_id" value="<?= htmlspecialchars($_SESSION['services_id']) ?>">

      <?php foreach ($_SESSION['medical_history'] as $condition): ?>
        <input type="hidden" name="medical_history[]" value="<?= htmlspecialchars($condition) ?>">
      <?php endforeach; ?>

      <?php foreach ($_SESSION['dental_history'] as $procedure): ?>
        <input type="hidden" name="dental_history[]" value="<?= htmlspecialchars($procedure) ?>">
      <?php endforeach; ?>
  
      <!-- Appointment Date and Time -->
      <label for="appointment_date">Pick a Date:</label>
      <input type="text" id="appointment_date" name="appointment_date" required><br>

      <label for="appointment_time">Appointment Time:</label>
<div id="time-options" class="time-options">
    <button type="button" class="time-slot" data-time="09:30:00">9:30 AM</button>
    <button type="button" class="time-slot" data-time="10:30:00">10:30 AM</button>
    <button type="button" class="time-slot" data-time="11:30:00">11:30 AM</button>
    <button type="button" class="time-slot" data-time="13:30:00">1:30 PM</button>
    <button type="button" class="time-slot" data-time="14:30:00">2:30 PM</button>
    <button type="button" class="time-slot" data-time="15:30:00">3:30 PM</button>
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
  <?php endif; ?>
</div>

<?php
$content = ob_get_clean();
include './assets/templates/template.php';
?>

<?php
require 'db.php'; // Include the database connection

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['appointment_date']) && isset($_POST['appointment_time'])) {
    // Check if the request is an AJAX request
    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
        $date = $_POST['appointment_date'];
        $time = $_POST['appointment_time'];

        try {
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM appointment WHERE appointment_date = ? AND appointment_time = ?");
            $stmt->execute([$date, $time]);
            $count = $stmt->fetchColumn();

            if ($count > 0) {
                echo json_encode(['available' => false, 'message' => 'This timeslot is already booked.']);
            } else {
                echo json_encode(['available' => true, 'message' => 'This timeslot is available.']);
            }
        } catch (PDOException $e) {
            echo json_encode(['error' => $e->getMessage()]);
        }
        exit; // Stop further execution to prevent additional output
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

.error-message {
    background-color: #ffe6e6;
    border: 1px solid #ff9999;
    color: #cc0000;
    padding: 15px;
    margin: 0 auto 20px auto; /* Center horizontally with auto margins */
    border-radius: 4px;
    text-align: center;
    max-width: 80%; /* Limit width for better readability */
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.error-message a {
    display: inline-block; /* Change to inline-block for better centering */
    margin-top: 10px;
    color: #0066cc;
    text-decoration: underline;
    font-weight: 500;
    padding: 5px 10px;
    transition: color 0.3s ease;
}

.error-message a:hover {
    color: #003366;
}


</style>