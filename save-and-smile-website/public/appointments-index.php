<?php
$title = "Terms and Conditions";
ob_start();
?>

<link rel="stylesheet" href="./assets/styles/appointment-index.css">

<div class="appointments-index-page">
  <div class="container">
    <!-- Title Section -->
    <div class="terms-title">
      <h1>Terms and Conditions</h1>
    </div>

    <!-- Terms and Conditions Body Section -->
    <div class="terms-content">
      <p class="content-subheader">By filling up these appointment forms, you agree to the following terms and conditions. Please read them carefully.</p>
      <ol>
        <li><strong>Appointment Booking</strong>
          <ul>
            <li>Appointments must be booked using the provided online form.</li>
            <li>Booking an appointment does not guarantee a specific doctor or exact time unless confirmed by our staff.</li>
            <li>You will receive a confirmation via call, text, or email after submitting your appointment request.</li>
          </ul>
        </li>
        <li><strong>Patient Information</strong>
          <ul>
            <li>You agree to provide accurate and complete information when booking your appointment.</li>
            <li>Any false or incomplete information may result in the cancellation of your appointment.</li>
          </ul>
        </li>
        <li><strong>Appointment Changes and Cancellations</strong>
          <ul>
            <li>If you need to cancel or reschedule your appointment, please contact us at least 24 hours before your scheduled time.</li>
            <li>Save&Smile Clinic reserves the right to reschedule or cancel appointments when necessary (e.g., emergencies, doctor availability).</li>
          </ul>
        </li>
        <li><strong>Arrival and Late Policy</strong>
          <ul>
            <li>Please arrive at least 10 minutes before your scheduled appointment.</li>
            <li>Late arrivals may lead to rescheduling, depending on the clinic’s schedule.</li>
          </ul>
        </li>
        <li><strong>Privacy and Data Protection</strong>
          <ul>
            <li>All personal information you provide will be handled in accordance with our Privacy Policy.</li>
            <li>We will not share your information with third parties without your consent, except where required by law.</li>
          </ul>
        </li>
        <li><strong>Service Limitations</strong>
          <ul>
            <li>The online appointment system is available for general consultation requests.</li>
            <li>Some services may require special arrangements or an in-person visit for proper assessment.</li>
          </ul>
        </li>
        <li><strong>Health Disclaimer</strong>
          <ul>
            <li>Save&Smile Clinic’s online system is for booking appointments only.</li>
            <li>Any medical advice, diagnosis, or treatment will be provided by a licensed healthcare professional during your actual visit.</li>
          </ul>
        </li>
        <li><strong>Changes to These Terms</strong>
          <ul>
            <li>Save&Smile Clinic reserves the right to update or modify these Terms and Conditions at any time without prior notice.</li>
            <li>Continued use of the appointment page after changes means you accept the updated terms.</li>
          </ul>
        </li>
      </ol>
      <p class="terms-conditions-footer">By using the Save-and-Smile Clinic Appointment page, you agree to our Terms and Conditions.</p>
    </div>

    <!-- Checkbox Section -->
    <div class="terms-checkbox">
      <form id="terms-form">
        <label class="checkbox-label">
          <input type="checkbox" id="agree-checkbox" required>
          <span>I agree to the Terms and Conditions</span>
        </label>
        <div class="button-group-terms">
          <button type="button" id="accept-button">Accept</button>
          <button type="button" class="secondary" onclick="history.back()">Cancel</button>
        </div>
      </form>
    </div>
  </div>

  <div class="modal" id="patient-type-modal">
    <div class="modal-content">
      <h2><i class="fas fa-user-circle"></i> Patient Type</h2>
      <div class="button-group">
        <button onclick="redirectToNewPatient()">
          <i class="fas fa-user-plus"></i> New Patient
        </button>
        <button onclick="redirectToExistingPatient()">
          <i class="fas fa-user-check"></i> Existing Patient
        </button>
      </div>
      <button class="cancel-btn" onclick="closePatientTypeModal()">
        <i class="fas fa-times"></i> Cancel
      </button>
    </div>
</div>
</div>

<script>
  const acceptButton = document.getElementById('accept-button');
  const agreeCheckbox = document.getElementById('agree-checkbox');
  const patientTypeModal = document.getElementById('patient-type-modal');

  // Initially disable the accept button
  acceptButton.disabled = true;
  
  // Listen for checkbox changes
  agreeCheckbox.addEventListener('change', () => {
    acceptButton.disabled = !agreeCheckbox.checked;
    if (agreeCheckbox.checked) {
      acceptButton.classList.add('enabled');
    } else {
      acceptButton.classList.remove('enabled');
    }
  });

  acceptButton.addEventListener('click', () => {
    if (agreeCheckbox.checked) {
      patientTypeModal.style.display = 'flex';
    }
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

<style>
  #accept-button {
    padding: 10px 20px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 16px;
    transition: all 0.3s ease;
    background-color: #ccc;
    color: #666;
}

#accept-button:disabled {
    cursor: not-allowed;
    opacity: 0.7;
}

#accept-button.enabled {
    background-color: #28a745;
    color: white;
}

#accept-button.enabled:hover {
    background-color: #218838;
    transform: translateY(-1px);
}
</style>

<?php
$content = ob_get_clean();
include './assets/templates/template.php';
?>