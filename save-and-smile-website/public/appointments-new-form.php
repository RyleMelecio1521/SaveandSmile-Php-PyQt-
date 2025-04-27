<?php
$title = "New Appointment";
$step = isset($_POST['step']) ? (int)$_POST['step'] : 1;

// Collect all form data across steps
$data = $_POST;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['back'])) {
        $step = max(1, $step - 1);
    } elseif ($step == 5 && isset($_POST['submit_form'])) {
        // Final submission, redirect to confirmation with data
        session_start();
        $_SESSION['appointment_data'] = $data;
        header('Location: appointments-confirmation.php');
        exit();
    } else {
        $step++;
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
    <form method="POST">
        <input type="hidden" name="step" value="2">
        <?php foreach ($data as $key => $value): ?>
            <?php if (is_array($value)): ?>
                <?php foreach ($value as $v): ?>
                    <input type="hidden" name="<?php echo htmlspecialchars($key); ?>[]" value="<?php echo htmlspecialchars($v); ?>">
                <?php endforeach; ?>
            <?php else: ?>
                <input type="hidden" name="<?php echo htmlspecialchars($key); ?>" value="<?php echo htmlspecialchars($value); ?>">
            <?php endif; ?>
        <?php endforeach; ?>

        <!-- Medical History -->
        <label><input type="checkbox" name="medical_history[]" value="none" id="none-checkbox" onclick="toggleNone(this)"> None</label><br>
        <label><input type="checkbox" name="medical_history[]" value="hospitalization" class="medical-checkbox"> Hospitalization</label><br>
        <label><input type="checkbox" name="medical_history[]" value="cns disorder" class="medical-checkbox"> CNS Disorder</label><br>
        <label><input type="checkbox" name="medical_history[]" value="cvs disorder" class="medical-checkbox"> CVS Disorder</label><br>
        <label><input type="checkbox" name="medical_history[]" value="lung disorder" class="medical-checkbox"> Lung/Respiratory Disorder</label><br>
        <!-- (add other checkboxes here as needed) -->

        <div class="button-group">
            <button type="submit" name="back">Back</button>
            <button type="submit">Next</button>
        </div>
    </form>

    <script>
      function toggleNone(checkbox) {
        const checkboxes = document.querySelectorAll('.medical-checkbox');
        if (checkbox.checked) {
          checkboxes.forEach(cb => cb.checked = false);
        }
      }
      document.querySelectorAll('.medical-checkbox').forEach(cb => {
        cb.addEventListener('change', () => {
          document.getElementById('none-checkbox').checked = false;
        });
      });
    </script>

<?php elseif ($step == 3): ?>
    <h1>Dental History</h1>
    <form method="POST">
        <input type="hidden" name="step" value="3">
        <?php foreach ($data as $key => $value): ?>
            <?php if (is_array($value)): ?>
                <?php foreach ($value as $v): ?>
                    <input type="hidden" name="<?php echo htmlspecialchars($key); ?>[]" value="<?php echo htmlspecialchars($v); ?>">
                <?php endforeach; ?>
            <?php else: ?>
                <input type="hidden" name="<?php echo htmlspecialchars($key); ?>" value="<?php echo htmlspecialchars($value); ?>">
            <?php endif; ?>
        <?php endforeach; ?>

        <label for="last_dental_visit">Last Dental Visit:</label>
        <input type="date" id="last_dental_visit" name="last_dental_visit"><br>

        <label><input type="checkbox" name="dental_history[]" value="extraction"> Extraction</label><br>
        <label><input type="checkbox" name="dental_history[]" value="swelling"> Swelling</label><br>
        <label><input type="checkbox" name="dental_history[]" value="plaque"> Plaque</label><br>
        <!-- (add other dental checkboxes here) -->

        <div class="button-group">
            <button type="submit" name="back">Back</button>
            <button type="submit">Next</button>
        </div>
    </form>

<?php elseif ($step == 4): ?>
    <h1>Services to Avail</h1>
    <form method="POST">
        <input type="hidden" name="step" value="4">
        <?php foreach ($data as $key => $value): ?>
            <?php if (is_array($value)): ?>
                <?php foreach ($value as $v): ?>
                    <input type="hidden" name="<?php echo htmlspecialchars($key); ?>[]" value="<?php echo htmlspecialchars($v); ?>">
                <?php endforeach; ?>
            <?php else: ?>
                <input type="hidden" name="<?php echo htmlspecialchars($key); ?>" value="<?php echo htmlspecialchars($value); ?>">
            <?php endif; ?>
        <?php endforeach; ?>

        <label><input type="checkbox" name="services_availed[]" value="diagnostic services"> Diagnostic Services</label><br>
        <label><input type="checkbox" name="services_availed[]" value="restorative dentistry"> Restorative Dentistry</label><br>
        <label><input type="checkbox" name="services_availed[]" value="orthodontics"> Orthodontics</label><br>
        <!-- (add other service checkboxes here) -->

        <div class="button-group">
            <button type="submit" name="back">Back</button>
            <button type="submit">Next</button>
        </div>
    </form>

<?php elseif ($step == 5): ?>
    <h1>Appointment Schedule</h1>
    <form method="POST">
        <input type="hidden" name="step" value="5">
        <?php foreach ($data as $key => $value): ?>
            <?php if (is_array($value)): ?>
                <?php foreach ($value as $v): ?>
                    <input type="hidden" name="<?php echo htmlspecialchars($key); ?>[]" value="<?php echo htmlspecialchars($v); ?>">
                <?php endforeach; ?>
            <?php else: ?>
                <input type="hidden" name="<?php echo htmlspecialchars($key); ?>" value="<?php echo htmlspecialchars($value); ?>">
            <?php endif; ?>
        <?php endforeach; ?>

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

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        flatpickr("#appointment_date", {
            minDate: "today",
            dateFormat: "Y-m-d",
            disable: [
                function(date) {
                    return (date.getDay() === 0 || date.getDay() === 6);
                }
            ]
        });
    </script>
<?php endif; ?>
</div>

<?php
$content = ob_get_clean();
include './assets/templates/template.php';
?>
