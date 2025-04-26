<?php
<<<<<<< HEAD
$title = "Appointment";
ob_start();
?>
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_form'])) {
    $name = htmlspecialchars($_POST['first_name'] . ' ' . $_POST['last_name']);
    $email = htmlspecialchars($_POST['email']);
    $contact = htmlspecialchars($_POST['contact']);
} else {
    // Redirect back to the form if accessed directly
    header('Location: appointments-form.php');
    exit;
}
?>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f4f4f4;
      margin: 0;
      padding: 0;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }
    .ticket {
      background: white;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
      text-align: center;
      max-width: 400px;
      width: 100%;
    }
    .ticket h2 {
      margin-bottom: 20px;
      color: #007BFF;
    }
    .ticket p {
      margin: 10px 0;
      font-size: 16px;
      color: #333;
    }
    .ticket button {
      margin-top: 20px;
      padding: 10px 20px;
      background-color: #007BFF;
      color: white;
      border: none;
      border-radius: 4px;
      cursor: pointer;
      font-size: 16px;
    }
    .ticket button:hover {
      background-color: #0056b3;
    }
  </style>
  <div class="ticket">
    <h2>Appointment Confirmed</h2>
    <p><strong>Name:</strong> <?php echo $name; ?></p>
    <p><strong>Email:</strong> <?php echo $email; ?></p>
    <p><strong>Contact:</strong> <?php echo $contact; ?></p>
    <p>Thank you for booking your appointment. We look forward to seeing you soon!</p>
    <form action="index.php" method="get">
      <button type="submit">Go to Homepage</button>
    </form>
  </div>
<?php
$content = ob_get_clean();
include './assets/templates/template.php';
?>
=======
$title = "Appointment Confirmation";
ob_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_form'])) {
    
    $first_name = htmlspecialchars($_POST['first_name']);
    $last_name = htmlspecialchars($_POST['last_name']);
    $email = htmlspecialchars($_POST['email']);
    $services = isset($_POST['services']) ? implode(', ', $_POST['services']) : 'None';
    $appointmentDate = htmlspecialchars($_POST['appointment_date']);
    $appointmentTime = htmlspecialchars($_POST['appointment_time']);
} else {
    // Redirect back to the form if accessed directly
    header('Location: new-patient-form.php');
    exit;
}
?>
<style>
  body {
    font-family: Arial, sans-serif;
    background-color: #f4f4f4;
    margin: 0;
    padding: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
  }
  .ticket {
    background: white;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    text-align: center;
    max-width: 400px;
    width: 100%;
  }
  .ticket h2 {
    margin-bottom: 20px;
    color: #007BFF;
  }
  .ticket p {
    margin: 10px 0;
    font-size: 16px;
    color: #333;
  }
  .ticket button {
    margin-top: 20px;
    padding: 10px 20px;
    background-color: #007BFF;
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 16px;
  }
  .ticket button:hover {
    background-color: #0056b3;
  }
</style>
<div class="ticket">
  <h2>Appointment Confirmed</h2>
  <p><strong>Name:</strong> <?php echo $name; ?></p>
  <p><strong>Email:</strong> <?php echo $email; ?></p>
  <p><strong>Services:</strong> <?php echo $services; ?></p>
  <p><strong>Date:</strong> <?php echo $appointmentDate; ?></p>
  <p><strong>Time:</strong> <?php echo $appointmentTime; ?></p>
  <p>Thank you for booking your appointment. We look forward to seeing you soon!</p>
  <form action="index.php" method="get">
    <button type="submit">Go to Homepage</button>
  </form>
</div>
<?php
$content = ob_get_clean();
include './assets/templates/template.php';
?>
>>>>>>> b093e763e06af37d3f5531088a49f0446fefa0ac
