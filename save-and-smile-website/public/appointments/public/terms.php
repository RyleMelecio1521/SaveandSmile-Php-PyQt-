<?php
// filepath: c:\Users\HP RYZEN 5000\Desktop\practicecode\SaveandSmile-Php-PyQt-\save-and-smile-website\appointments\public\terms.php
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Terms and Conditions</title>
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
    <form action="./appointments.php" method="POST"> <!-- Relative path -->
      <label>
        <input type="checkbox" name="agree_terms" required> I agree to the Terms and Conditions
      </label><br>
      <button type="submit">Proceed to Appointment Form</button>
    </form>
  </div>
</body>
</html>