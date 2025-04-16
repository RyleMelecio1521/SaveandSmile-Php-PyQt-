<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?= htmlspecialchars($title ?? "Clinic Website") ?></title>
  <link rel="stylesheet" href="../styles/template.css">
  <style>
    
  </style>
</head>
<body>
  <header>
    <nav class="navbar">
    <div class="Logo">
      <a href="../public/home.php">
        <img src="../images/sas-logo.svg" alt="Save and Smile Logo">
      </a>
    </div>
        <ul class="nav-links">
            <li><a href="../public/about.php">About Us</a></li>
            <li><a href="../public/services.php">Services</a></li>
            <li><a href="../appointments/public/appointments.php">Appointment</a></li>
        </ul>
    </nav>
  </header>

  <main>
    <?= $content ?>
  </main>

</body>
</html>
