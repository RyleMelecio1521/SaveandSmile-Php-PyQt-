<?php
session_start(); // Ensure session is started
require 'db.php'; // Include the database connection

$title = "Existing Appointment";
$step = isset($_POST['step']) ? $_POST['step'] : 1;
$error = ""; // Variable to store error messages

// Initialize session variables if not set
if (!isset($_SESSION['existing_medical'])) {
    $_SESSION['existing_medical'] = [];
}
if (!isset($_SESSION['existing_dental'])) {
    $_SESSION['existing_dental'] = [];
}

$stmt = $pdo->query("SELECT * FROM procedure ORDER BY procedure_name");
$procedures = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt = $pdo->query("SELECT * FROM condition ORDER BY condition_name");
$conditions = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt = $pdo->query("SELECT * FROM services ORDER BY services_name");
$services = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($step == 1) {
    try {
        // First get patient ID and details
        $stmt = $pdo->prepare("SELECT id FROM patient 
            WHERE LOWER(pat_lname) = LOWER(?) AND LOWER(pat_fname) = LOWER(?) AND pat_dob = ?");
        $stmt->execute([$lastName, $firstName, $dob]);
        $patientId = $stmt->fetchColumn();
        
        if ($patientId) {
            $_SESSION['pat_id'] = $patientId;
            
            // Fetch existing medical history with details
            $stmt = $pdo->prepare("
                SELECT mh.condition_id 
                FROM medical_history mh
                JOIN condition c ON c.condition_id = mh.condition_id 
                WHERE mh.patient_id = ?
            ");
            $stmt->execute([$patientId]);
            $existingMedical = $stmt->fetchAll(PDO::FETCH_COLUMN);
            $_SESSION['existing_medical'] = $existingMedical;

            // Fetch existing dental history with details
            $stmt = $pdo->prepare("
                SELECT dh.procedure_id
                FROM dental_history dh
                JOIN procedure p ON p.procedure_id = dh.procedure_id 
                WHERE dh.patient_id = ?
            ");
            $stmt->execute([$patientId]);
            $existingDental = $stmt->fetchAll(PDO::FETCH_COLUMN);
            $_SESSION['existing_dental'] = $existingDental;
        }
    } catch (PDOException $e) {
        $error = "An error occurred while fetching patient history: " . $e->getMessage();
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['back'])) {
        $step = max(1, $step - 1);
    } elseif ($step == 1) {
        // Step 1: Verify patient
        $lastName = strtolower(trim($_POST['last_name']));
        $firstName = strtolower(trim($_POST['first_name']));
        $dob = htmlspecialchars($_POST['dob']);
        $email = isset($_POST['email']) ? strtolower(trim($_POST['email'])) : '';

        try {
            $stmt = $pdo->prepare("SELECT id, pat_email, pat_contact FROM patient 
                WHERE LOWER(pat_lname) = LOWER(?) AND LOWER(pat_fname) = LOWER(?) AND pat_dob = ?");
            $stmt->execute([$lastName, $firstName, $dob]);
            $patientDetails = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($patientDetails) {
                $_SESSION['pat_id'] = $patientDetails['id'];
                $_SESSION['email'] = strtolower($patientDetails['pat_email']);
                $_SESSION['contact'] = $patientDetails['pat_contact'];
                $_SESSION['first_name'] = $firstName;
                $_SESSION['last_name'] = $lastName;
                $_SESSION['dob'] = $dob;
                
                // Fetch existing medical history
                $stmt = $pdo->prepare("SELECT condition_id FROM medical_history WHERE patient_id = ?");
                $stmt->execute([$patientDetails['id']]);
                $_SESSION['existing_medical'] = $stmt->fetchAll(PDO::FETCH_COLUMN);
                
                // Fetch existing dental history
                $stmt = $pdo->prepare("SELECT procedure_id FROM dental_history WHERE patient_id = ?");
                $stmt->execute([$patientDetails['id']]);
                $_SESSION['existing_dental'] = $stmt->fetchAll(PDO::FETCH_COLUMN);
                
                $step = 2;
            } else {
                $error = "Patient not found. Please check the details and try again.";
            }
        } catch (PDOException $e) {
            $error = "Database error: " . $e->getMessage();
        }
    } elseif ($step == 2) {
        $visitedLastTime = $_POST['visited_last_time'] ?? 'no';
        $step = ($visitedLastTime === 'yes') ? 3 : 4;
    } elseif ($step == 3) {
        $dentalHistory = $_POST['dental_history'] ?? [];
        $step = 4;
    } elseif ($step == 4) {
        $medicalHistory = $_POST['medical_history'] ?? [];
        $step = 5;
    } elseif ($step == 5) {
        $_SESSION['services_id'] = $_POST['services_id'] ?? '';
        $step = 6;
    }
}
ob_start();
?>
<link rel="stylesheet" href="./assets/styles/appointments-exist-form.css">

<div class="container">
<?php if ($step == 1): ?>
    <h1>Existing Patient Form</h1>
    <?php if (!empty($error)): ?>
        <div class="error-container">
            <div class="error-message">
                <i class="error-icon">⚠️</i>
                <p><?= htmlspecialchars($error) ?></p>
            </div>
            <a href="appointments-new-form.php" class="error-link">
                Click here to create a new patient record
            </a>
        </div>
    <?php endif; ?>
    <style>
      .error-container {
    background-color: #fff2f2;
    border: 1px solid #ffb8b8;
    border-left: 4px solid #ff4444;
    border-radius: 4px;
    padding: 16px;
    margin-bottom: 24px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.error-message {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    margin-bottom: 12px;
}

.error-icon {
    font-size: 20px;
    line-height: 1;
}

.error-message p {
    color: #cc0000;
    font-size: 15px;
    margin: 0;
    line-height: 1.4;
}

.error-link {
    display: inline-block;
    color: #0066cc;
    text-decoration: none;
    font-size: 14px;
    margin-top: 8px;
    padding: 6px 12px;
    background-color: #fff;
    border: 1px solid #0066cc;
    border-radius: 4px;
    transition: all 0.3s ease;
}

.error-link:hover {
    background-color: #0066cc;
    color: #fff;
    text-decoration: none;
}
    </style>
    <form method="POST">
        <input type="hidden" name="step" value="1">
        <label for="last_name">Last Name:</label>
        <input type="text" id="last_name" name="last_name" required>
        <label for="first_name">First Name:</label>
        <input type="text" id="first_name" name="first_name" required>
        <label for="dob">Date of Birth:</label>
        <input type="date" id="dob" name="dob" required>
        <label for="email">Email (optional):</label>
        <input type="email" id="email" name="email">
        <button type="submit">Next</button>
    </form>
  <?php elseif ($step == 2): ?>
    <h1>Have you availed any of our services before?</h1>
    <form method="POST">
        <input type="hidden" name="step" value="2">
        <input type="hidden" name="first_name" value="<?= htmlspecialchars($_SESSION['first_name'] ?? '') ?>">
        <input type="hidden" name="last_name" value="<?= htmlspecialchars($_SESSION['last_name'] ?? '') ?>">
        <input type="hidden" name="dob" value="<?= htmlspecialchars($_SESSION['dob'] ?? '') ?>">
        <input type="hidden" name="email" value="<?= htmlspecialchars($_SESSION['email'] ?? '') ?>">
        <input type="hidden" name="contact" value="<?= htmlspecialchars($_SESSION['contact'] ?? '') ?>">
        <div class="button-group">
            <button type="submit" name="visited_last_time" value="yes">Yes</button>
            <button type="submit" name="visited_last_time" value="no">No</button>
        </div>
    </form>
    <?php elseif ($step == 3): ?>
    <h1>Dental History</h1>
    <form method="POST">
        <input type="hidden" name="step" value="3">
        <input type="hidden" name="first_name" value="<?= htmlspecialchars($_SESSION['first_name'] ?? '') ?>">
        <input type="hidden" name="last_name" value="<?= htmlspecialchars($_SESSION['last_name'] ?? '') ?>">
        <input type="hidden" name="dob" value="<?= htmlspecialchars($_SESSION['dob'] ?? '') ?>">
        <input type="hidden" name="email" value="<?= htmlspecialchars($_SESSION['email'] ?? '') ?>">
        <input type="hidden" name="contact" value="<?= htmlspecialchars($_SESSION['contact'] ?? '') ?>">

         <div class="date-container">
            <label for="last_dental_visit">Last Dental Visit:</label>
            <input type="date" id="last_dental_visit" name="last_dental_visit" required>
        </div>
        
        <div class="dental-history-options">
            <?php foreach ($procedures as $procedure): 
                $isExisting = in_array($procedure['procedure_id'], $_SESSION['existing_dental']);
            ?>
                <div class="checkbox-container <?= $isExisting ? 'existing-record' : '' ?>">
                    <label class="cl-checkbox">
                        <input type="checkbox" 
                               name="dental_history[]" 
                               value="<?= htmlspecialchars($procedure['procedure_id']) ?>"
                               <?= $isExisting ? 'disabled checked' : '' ?>>
                        <span><?= htmlspecialchars($procedure['procedure_name']) ?></span>
                        <?= $isExisting ? '<span class="existing-badge">Previous Record</span>' : '' ?>
                    </label>
                </div>
            <?php endforeach; ?>
        </div>
        
        <div class="button-group">
            <button type="submit" name="back">Back</button>
            <button type="submit">Next</button>
        </div>
    </form>

    <style>
.date-container {
    text-align: center;
    margin-bottom: 30px;
}

.dental-history-options {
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
    position: relative;
    display: flex;
    align-items: center;
    width: 100%;
    padding: 10px 15px;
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

.cl-checkbox span {
    margin-left: 10px;
}

.existing-record .cl-checkbox {
    opacity: 0.7;
    background: #e9ecef;
    cursor: not-allowed;
}

.existing-badge {
    font-size: 0.8em;
    color: #666;
    font-style: italic;
    margin-left: auto;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .dental-history-options {
        grid-template-columns: 1fr;
        padding: 10px;
    }
}
    </style>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const lastDentalVisitInput = document.getElementById('last_dental_visit');
        const checkboxes = document.querySelectorAll('.dental-history-options input[type="checkbox"]:not([disabled])');
        
        function updateCheckboxStates() {
            const hasDate = lastDentalVisitInput.value !== '';
            checkboxes.forEach(checkbox => {
                checkbox.disabled = !hasDate;
            });
        }
        
        lastDentalVisitInput.addEventListener('change', updateCheckboxStates);
        updateCheckboxStates(); // Initial state update
    });
    </script>
  <?php elseif ($step == 4): ?>
    <h1>Medical History</h1>
    <?php if (!empty($_SESSION['existing_medical'])): ?>
        <div class="notice-box">
            <p>⚠️ <strong>Note:</strong> Existing medical conditions are shown below and cannot be modified here.</p>
        </div>
    <?php endif; ?>
    
    <form method="POST">
        <input type="hidden" name="step" value="4">
        <input type="hidden" name="first_name" value="<?= htmlspecialchars($_SESSION['first_name'] ?? '') ?>">
        <input type="hidden" name="last_name" value="<?= htmlspecialchars($_SESSION['last_name'] ?? '') ?>">
        <input type="hidden" name="dob" value="<?= htmlspecialchars($_SESSION['dob'] ?? '') ?>">
        <input type="hidden" name="email" value="<?= htmlspecialchars($_SESSION['email'] ?? '') ?>">
        <input type="hidden" name="contact" value="<?= htmlspecialchars($_SESSION['contact'] ?? '') ?>">
        <input type="hidden" name="last_dental_visit" value="<?= htmlspecialchars($_POST['last_dental_visit'] ?? '') ?>">

        <?php if (isset($_POST['dental_history'])): ?>
            <?php foreach ($_POST['dental_history'] as $item): ?>
                <input type="hidden" name="dental_history[]" value="<?= htmlspecialchars($item) ?>">
            <?php endforeach; ?>
        <?php endif; ?>
        
        <div class="medical-history-options">
            <?php foreach ($conditions as $condition): 
                $isExisting = in_array($condition['condition_id'], $_SESSION['existing_medical']);
            ?>
                <div class="checkbox-container <?= $isExisting ? 'existing-condition' : '' ?>">
                    <label class="cl-checkbox">
                        <input type="checkbox" 
                               name="medical_history[]" 
                               value="<?= htmlspecialchars($condition['condition_id']) ?>"
                               <?= $isExisting ? 'checked disabled' : '' ?>>
                        <span><?= htmlspecialchars($condition['condition_name']) ?></span>
                        <?= $isExisting ? '<span class="existing-tag">(Existing)</span>' : '' ?>
                    </label>
                </div>
            <?php endforeach; ?>
        </div>
        
        <div class="button-group">
            <button type="submit" name="back">Back</button>
            <button type="submit">Next</button>
        </div>
    </form>

    <style>
        /* Visual improvements */
        .notice-box {
            background: #fff8e6;
            border-left: 4px solid #ffc107;
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 4px;
        }
        
        .existing-condition {
            opacity: 0.7;
        }
        
        .existing-condition input[type="checkbox"] {
            cursor: not-allowed;
        }
        
        .existing-tag {
            color: #6c757d;
            font-size: 0.85em;
            font-style: italic;
        }
        
        .form-check {
            margin-bottom: 10px;
        }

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
    position: relative;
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
    flex: 1;
}

.existing-condition .cl-checkbox {
    opacity: 0.7;
    background: #e9ecef;
    cursor: not-allowed;
}

.existing-tag {
    font-size: 0.8em;
    color: #666;
    font-style: italic;
    margin-left: auto;
    padding-left: 10px;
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
    document.addEventListener('DOMContentLoaded', function() {
        const noneCheckbox = document.getElementById('none-checkbox');
        const medicalCheckboxes = document.querySelectorAll('.medical-checkbox:not(.none-option):not([onclick="return false;"])');

        if (noneCheckbox) {
            noneCheckbox.addEventListener('change', function() {
                medicalCheckboxes.forEach(checkbox => {
                    checkbox.disabled = this.checked;
                    if (this.checked) checkbox.checked = false;
                });
            });

            // Auto-uncheck "None" if any medical condition is selected
            medicalCheckboxes.forEach(checkbox => {
                checkbox.addEventListener('change', function() {
                    if (this.checked) {
                        noneCheckbox.checked = false;
                        medicalCheckboxes.forEach(cb => cb.disabled = false);
                    }
                });
            });
        }
    });
    </script>
  <?php elseif ($step == 5): ?>
    <h1>Services to Avail</h1>
    <form method="POST">
        <input type="hidden" name="step" value="5">
        <input type="hidden" name="first_name" value="<?= htmlspecialchars($_SESSION['first_name'] ?? '') ?>">
        <input type="hidden" name="last_name" value="<?= htmlspecialchars($_SESSION['last_name'] ?? '') ?>">
        <input type="hidden" name="dob" value="<?= htmlspecialchars($_SESSION['dob'] ?? '') ?>">
        <input type="hidden" name="email" value="<?= htmlspecialchars($_SESSION['email'] ?? '') ?>">
        <input type="hidden" name="contact" value="<?= htmlspecialchars($_SESSION['contact'] ?? '') ?>">
        <input type="hidden" name="last_dental_visit" value="<?= htmlspecialchars($_POST['last_dental_visit'] ?? '') ?>">
        
        <?php if (!empty($_POST['dental_history'])): ?>
            <?php foreach ($_POST['dental_history'] as $item): ?>
                <input type="hidden" name="dental_history[]" value="<?= htmlspecialchars($item) ?>">
            <?php endforeach; ?>
        <?php endif; ?>
        
        <?php if (!empty($_POST['medical_history'])): ?>
            <?php foreach ($_POST['medical_history'] as $item): ?>
                <input type="hidden" name="medical_history[]" value="<?= htmlspecialchars($item) ?>">
            <?php endforeach; ?>
        <?php endif; ?>
        
        <div class="services-options">
            <?php foreach ($services as $service): ?>
                <div class="service-wrapper">
                    <label class="service-label">
                        <input type="radio" 
                               name="services_id" 
                               value="<?= htmlspecialchars($service['services_id']) ?>" 
                               required>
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

    <style>
      .services-options {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    padding: 20px;
    max-width: 800px;
    margin: 0 auto;
}

.service-wrapper {
    display: flex;
    justify-content: center;
    padding: 10px;
}

.service-label {
    display: flex;
    align-items: center;
    gap: 12px;
    width: 100%;
    max-width: 300px;
    padding: 15px;
    background: #f8f9fa;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.service-label:hover {
    background: #e9ecef;
    transform: translateY(-2px);
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.service-label input[type="radio"] {
    margin-right: 10px;
}
.service-name {
    font-size: 14px;
    color: #495057;
}

/* Selected state */
.service-label input[type="radio"]:checked + .service-name {
    color: #28a745;
    font-weight: 500;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .services-options {
        grid-template-columns: 1fr;
        padding: 10px;
    }
    
    .service-label {
        max-width: 100%;
    }
}
    </style>

    <script>
        // JavaScript to ensure only one radio button can be selected at a time
        // (This is actually handled automatically by the browser for radio buttons)
        const serviceCheckboxes = document.querySelectorAll('.service-checkbox');
        serviceCheckboxes.forEach(radio => {
            radio.addEventListener('change', () => {
                serviceCheckboxes.forEach(r => {
                    r.closest('label').classList.remove('selected');
                });
                if (radio.checked) {
                    radio.closest('label').classList.add('selected');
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
        <input type="hidden" name="contact" value="<?php echo htmlspecialchars($_SESSION['contact'] ?? ''); ?>">

        <input type="hidden" name="last_dental_visit" value="<?php echo htmlspecialchars($_POST['last_dental_visit'] ?? ''); ?>">
        <input type="hidden" name="services_id" value="<?php echo htmlspecialchars($_POST['services_id'] ?? ''); ?>">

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

  .disabled {
    opacity: 0.7;
    cursor: not-allowed;
}

.notice {
    background-color: #fff3cd;
    border: 1px solid #ffeeba;
    color: #856404;
    padding: 10px;
    margin-bottom: 15px;
    border-radius: 4px;
}
  }

  .disabled {
    opacity: 0.7;
    cursor: not-allowed;
    background-color: #f8f9fa;
}

.disabled input[type="checkbox"] {
    pointer-events: none;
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