<?php
$title = "Appointment";
ob_start();
?>

<style>
  body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    background-color: rgba(0, 0, 0, 0.5);
  }
  .modal {
    background: white;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    width: 90%;
    max-width: 500px;
    text-align: center;
  }
  .modal h2 {
    margin-top: 0;
  }
  .modal button {
    margin-top: 10px;
  }
</style>
</head>
<body>
  <div class="modal">
    <h2>Terms and Conditions</h2>
    <p>Please read and agree to the terms and conditions before proceeding.</p>
    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST"> <!-- Use current file for form action -->
      <label>
        <input type="checkbox" name="agree_terms" required> I agree to the Terms and Conditions
      </label><br>
      <button type="submit">Proceed to Appointment Form</button>
    </form>
  </div>

<?php
$content = ob_get_clean();
include './assets/templates/template.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['agree_terms'])) {
  // Redirect to the appointment form
  header('Location: ./appointments-form.php'); // Corrected path
  exit;
} else if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // If the checkbox is not checked, show an error message
  echo "<script>alert('You must agree to the terms and conditions to proceed.');</script>";
}
?>