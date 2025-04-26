<?php
$title = "Appointment";
ob_start();
?>
<link rel="stylesheet" href="./assets/styles/appointments.css">

<div class="container">
  <h1>Book Your Appointment</h1>
  <p>Welcome to the appointment page. Please click the button below to proceed with booking your appointment.</p>
  <div class="button-group">
    <button id="proceed-button">Proceed to Booking</button>
    <button class="secondary" onclick="history.back()">Go Back</button>
  </div>
</div>

<div class="modal" id="patient-type-modal">
  <div class="modal-content">
    <h2>Are you a new or existing patient?</h2>
    <div class="button-group">
      <button onclick="redirectToNewPatient()">New Patient</button>
      <button onclick="redirectToExistingPatient()">Existing Patient</button>
    </div>
    <button onclick="closePatientTypeModal()">Cancel</button>
  </div>
</div>

<script>
  // JavaScript to handle modal display
  const proceedButton = document.getElementById('proceed-button');
  const patientTypeModal = document.getElementById('patient-type-modal');

  proceedButton.addEventListener('click', () => {
    patientTypeModal.style.display = 'flex';
  });

  function closePatientTypeModal() {
    patientTypeModal.style.display = 'none';
  }

  function redirectToNewPatient() {
    window.location.href = 'appointments-new-form.php';
  }

  function redirectToExistingPatient() {
    window.location.href = 'appointments-exist-form.php';
  }
</script>

<?php
$content = ob_get_clean();
include './assets/templates/template.php';
?>