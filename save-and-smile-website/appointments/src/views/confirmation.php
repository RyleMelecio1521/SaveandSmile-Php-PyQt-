<!-- filepath: c:\Users\HP RYZEN 5000\Desktop\practicecode\SaveandSmile-Php-PyQt-\save-and-smile-website\appointments\src\views\confirmation.php -->
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_form'])) {
    $name = htmlspecialchars($_POST['first_name'] . ' ' . $_POST['last_name']);
    $email = htmlspecialchars($_POST['email']);
    $contact = htmlspecialchars($_POST['contact']);
} else {
    // Redirect back to the form if accessed directly
    header('Location: appointment-form.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Appointment Confirmed</title>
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
</head>
<body>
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
</body>
</html>