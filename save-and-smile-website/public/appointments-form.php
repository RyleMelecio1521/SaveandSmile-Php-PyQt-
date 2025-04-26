<?php
$title = "Appointment";
ob_start();
?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<style>
    body {
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
        background-color: #f4f4f4;
    }

    .form-container {
        width: 100%;
        max-width: 900px;
        margin: 20px auto;
        background: white;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }

    .form-section {
        display: none;
        padding: 20px;
        box-sizing: border-box;
    }

    .form-section.active {
        display: block;
    }

    h2, h3 {
        text-align: center;
    }

    label {
        display: block;
        margin: 10px 0;
    }

    input, select, button {
        width: 100%;
        padding: 10px;
        margin: 5px 0;
        border: 1px solid #ccc;
        border-radius: 4px;
        box-sizing: border-box;
    }

    button {
        background-color: #007BFF;
        color: white;
        border: none;
        cursor: pointer;
    }

    button:hover {
        background-color: #0056b3;
    }

    .button-group {
        display: flex;
        justify-content: space-between;
    }

    .services-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin: 20px 0;
    }

    .service-category {
        background: #f4f4f4;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        text-align: center;
    }

    .service-category h4 {
        margin-bottom: 10px;
        font-size: 1.2rem;
        color: #007BFF;
    }

    .service-category ul {
        list-style: none;
        padding: 0;
        margin: 0 0 10px 0;
    }

    .service-category ul li {
        margin: 5px 0;
        font-size: 0.9rem;
    }

    .service-category button {
        background-color: #007BFF;
        color: white;
        border: none;
        padding: 10px 15px;
        border-radius: 5px;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }

    .service-category button:hover {
        background-color: #0056b3;
    }
</style>
</head>
<body>
<<<<<<< HEAD
  <div class="form-container">
  <form id="appointment-form" action="./appointments-confirmation.php" method="POST">      <div id="form1" class="form-section active">
        <h3>Patient Information</h3>
        <label>First Name: <input type="text" name="first_name" required></label>
        <label>Last Name: <input type="text" name="last_name" required></label>
        <label>Middle Name: <input type="text" name="middle_name"></label>
        <label>Address: <input type="text" name="address" required></label>
        <label>Date of Birth: <input type="date" name="dob" required></label>
        <label>Contact Number: <input type="text" name="contact" required></label>
        <label>Email: <input type="email" name="email" required></label>
        <label>Marital Status:
          <select name="marital_status" required>
            <option value="single">Single</option>
            <option value="married">Married</option>
            <option value="divorced">Divorced</option>
            <option value="widowed">Widowed</option>
          </select>
        </label>
        <div class="button-group">
          <button type="button" onclick="goToForm(2)">Next</button>
        </div>
      </div>
=======
    <div class="form-container">
        <form id="appointment-form" action="./appointments-confirmation.php" method="POST">
            <!-- Patient Information Form -->
            <div id="form1" class="form-section active">
                <h3>Patient Information</h3>
                <label>First Name: <input type="text" name="first_name" required></label>
                <label>Last Name: <input type="text" name="last_name" required></label>
                <label>Middle Name: <input type="text" name="middle_name"></label>
                <label>Address: <input type="text" name="address" required></label>
                <label>Date of Birth: <input type="date" name="dob" required></label>
                <label>Contact Number: <input type="text" name="contact" required></label>
                <label>Email: <input type="email" name="email" required></label>
                <label>Marital Status:
                    <select name="marital_status" required>
                        <option value="single">Single</option>
                        <option value="married">Married</option>
                        <option value="divorced">Divorced</option>
                        <option value="widowed">Widowed</option>
                    </select>
                </label>
                <div class="button-group">
                    <button type="button" onclick="goToForm(2)">Next</button>
                </div>
            </div>
>>>>>>> 7cbf9d41bf7a0c1052895129eaae96a6cb322d81

            <!-- Medical History Form -->
            <div id="form2" class="form-section">
                <h3>Medical History</h3>
                <label><input type="checkbox" name="hospitalization"> Hospitalization</label>
                <label><input type="checkbox" name="cns_disorder"> CNS Disorder</label>
                <label><input type="checkbox" name="cvs_order"> CVS Disorder</label>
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
                <label><input type="checkbox" name="none" id="none-checkbox">None</label>
                
                <div class="button-group">
                    <button type="button" onclick="goToForm(1)">Back</button>
                    <button type="button" onclick="goToForm(3)">Next</button>
                </div>
            </div>

            <!-- Dental History Form -->
            <div id="form3" class="form-section">
                <h3>Dental History</h3>
                <label>Last Dental Visit: <input type="date" name="last_dental_visit"></label>
                <label><input type="checkbox" name="extraction"> Extraction</label>
                <label><input type="checkbox" name="arxn_to_anes"> ARXN to Anesthesia</label>
                <label><input type="checkbox" name="complication"> Complication</label>
                <label><input type="checkbox" name="swelling"> Swelling</label>
                <label><input type="checkbox" name="stain"> Stain</label>
                <label><input type="checkbox" name="plaque"> Plaque</label>
                <label><input type="checkbox" name="calculus"> Calculus</label>
                <label><input type="checkbox" name="gingivitis"> Gingivitis</label>
                <label><input type="checkbox" name="periodontal_disease"> Periodontal Disease</label>
                <div class="button-group">
                    <button type="button" onclick="goToForm(2)">Back</button>
                    <button type="button" onclick="goToForm(6)">Next</button>
                </div>
            </div>

            <!-- Services to Avail Form -->
            <div id="form6" class="form-section">
                <h3>Services to Avail</h3>
                <div class="services-container">

                    <div class="service-category">
                        <h4>Diagnostic Services</h4>
                        <ul>
                            <li>Oral Consultation</li>
                            <li>Dental X-ray</li>
                        </ul>
                        <label><input type="checkbox" name="services_availed[]" value="Diagnostic Services"> Avail</label>
                    </div>

                    <div class="service-category">
                        <h4>Preventive Care</h4>
                        <ul>
                            <li>Oral Prophylaxis (teeth cleaning)</li>
                            <li>Pediatric Dentistry</li>
                        </ul>
                        <label><input type="checkbox" name="services_availed[]" value="Preventive Care"> Avail</label>
                    </div>

                    <div class="service-category">
                        <h4>Restorative Dentistry</h4>
                        <ul>
                            <li>Restorative Treatment (e.g., fillings)</li>
                            <li>Tooth Extraction</li>
                            <li>Root Canal Treatment</li>
                            <li>Crowns/Veneers</li>
                            <li>Dentures</li>
                            <li>Dental Implants</li>
                        </ul>
                        <label><input type="checkbox" name="services_availed[]" value="Restorative Dentistry"> Avail</label>
                    </div>

                    <div class="service-category">
                        <h4>Orthodontics</h4>
                        <ul>
                            <li>Braces</li>
                        </ul>
                        <label><input type="checkbox" name="services_availed[]" value="Orthodontics"> Avail</label>
                    </div>

                    <div class="service-category">
                        <h4>Cosmetic Dentistry</h4>
                        <ul>
                            <li>Cosmetic Dentistry (general category)</li>
                            <li>Teeth Whitening</li>
                            <li>Veneers (also cosmetic)</li>
                        </ul>
                        <label><input type="checkbox" name="services_availed[]" value="Cosmetic Dentistry"> Avail</label>
                    </div>

                    <div class="service-category">
                        <h4>Surgical Procedures</h4>
                        <ul>
                            <li>Oral Surgery</li>
                            <li>Tooth Extraction (if surgical)</li>
                            <li>Dental Implants (also surgical)</li>
                        </ul>
                        <label><input type="checkbox" name="services_availed[]" value="Surgical Procedures"> Avail</label>
                    </div>

<<<<<<< HEAD
      <!-- Doctor Selection Form -->
      <div id="form5" class="form-section">
        <h3>Additional Concerns</h3>
        <label>
          <input type="text" name="remarks" placeholder="Remarks" required>
        </label>
        <div class="button-group">
          <button type="button" onclick="goToForm(4)">Back</button>
          <button type="submit" name="submit_form">Submit</button>
        </div>
      </div>
    </form>
  </div>
=======
                </div>
>>>>>>> 7cbf9d41bf7a0c1052895129eaae96a6cb322d81

                <div class="button-group">
                    <button type="button" onclick="goToForm(3)">Back</button>
                    <button type="button" onclick="goToForm(4)">Next</button>
                </div>
            </div>


            <!-- Appointment Schedule Form -->
            <div id="form4" class="form-section">
                <h3>Appointment Schedule</h3>
                <label>Pick a Date:
                    <input type="text" id="appointment-date" name="appointment_date" required>
                </label>
                <label>Pick a Time:
                    <select id="appointment-time" name="appointment_time" required>
                        <option value="9:30">9:30 AM</option>
                        <option value="10:30">10:30 AM</option>
                        <option value="11:30">11:30 AM</option>
                        <option value="12:30">12:30 PM</option>
                        <option value="1:30">1:30 PM</option>
                        <option value="2:30">2:30 PM</option>
                        <option value="3:30">3:30 PM</option>
                    </select>
                </label>
                <div class="button-group">
                    <button type="button" onclick="goToForm(6)">Back</button>
                    <button type="button" onclick="goToForm(5)">Next</button>
                </div>
            </div>

            <!-- Additional Concerns Form -->
            <div id="form5" class="form-section">
                <h3>Additional Concerns</h3>
                <label>
                    <input type="text" name="remarks" placeholder="Remarks" required>
                </label>
                <div class="button-group">
                    <button type="button" onclick="goToForm(4)">Back</button>
                    <button type="submit" name="submit_form">Submit</button>
                </div>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        function goToForm(formNumber) {
            document.querySelectorAll('.form-section').forEach(form => form.classList.remove('active'));
            document.getElementById(`form${formNumber}`).classList.add('active');
        }

        function selectService(service) {
            alert(`You have selected: ${service}`);
        }

        flatpickr("#appointment-date", {
            enableTime: false,
            dateFormat: "Y-m-d",
            disable: [
                function(date) {
                    const occupiedDates = ["2025-04-17", "2025-04-18"];
                    return occupiedDates.includes(flatpickr.formatDate(date, "Y-m-d"));
                }
            ],
            onChange: function(selectedDates, dateStr, instance) {
                const occupiedTimes = {
                    "2025-04-17": ["1:30"],
                    "2025-04-18": ["9:30", "10:30"]
                };
                const timeSelect = document.getElementById("appointment-time");
                Array.from(timeSelect.options).forEach(option => option.disabled = false);
                if (occupiedTimes[dateStr]) {
                    occupiedTimes[dateStr].forEach(time => {
                        Array.from(timeSelect.options).forEach(option => {
                            if (option.value === time) {
                                option.disabled = true;
                            }
                        });
                    });
                }
            }
        });
    </script>
</body>
<?php
$content = ob_get_clean();
include './assets/templates/template.php';
?>
