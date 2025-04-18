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
</style>

  <div class="container">
    <h1>Book Your Appointment</h1>
    <p>Welcome to the appointment page. Please click the button below to proceed with booking your appointment.</p>
    <div class="button-group">
      <form action="appointments-terms.php" method="GET">
        <button type="submit">Proceed to Booking</button>
      </form>
      <button class="secondary" onclick="history.back()">Go Back</button>
    </div>
  </div>

<?php
$content = ob_get_clean();
include './assets/templates/template.php';
?>