<?php
$title = "Appointment";
ob_start();
?>
<style>
  body {
    margin: 0;
    font-family: Arial, sans-serif;
    background-color: #f4f4f4;
    color: #333;
  }

  .container {
    max-width: 800px;
    margin: 40px auto;
    background: white;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
  }

  h1 {
    color: #007BFF;
    margin-bottom: 20px;
  }

  p {
    font-size: 1.1rem;
    margin-bottom: 20px;
  }

  .button-group {
    display: flex;
    justify-content: center;
    gap: 20px;
  }

  button {
    background-color: #007BFF;
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 5px;
    font-size: 1rem;
    cursor: pointer;
    transition: background-color 0.3s ease;
  }

  button:hover {
    background-color: #0056b3;
  }

  button.secondary {
    background-color: #6c757d;
  }

  button.secondary:hover {
    background-color: #5a6268;
  }

  /* Modal styles */
  .modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    justify-content: center;
    align-items: center;
  }

  .modal-content {
    background: white;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    width: 90%;
    max-width: 500px;
    text-align: center;
  }

  .modal-content h2 {
    margin-top: 0;
  }

  .modal-content button {
    margin-top: 10px;
  }
</style>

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
      <button onclick="redirectToExistingPatient()">New Patient</button>
      <button onclick="redirectToNewPatient()">Existing Patient</button>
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
    window.location.href = 'new-patient-form.php';
  }

  function redirectToExistingPatient() {
    window.location.href = 'appointments-form.php';
  }
</script>

<?php
$content = ob_get_clean();
include './assets/templates/template.php';
?>