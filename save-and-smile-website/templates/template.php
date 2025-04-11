<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?= htmlspecialchars($title ?? "Clinic Website") ?></title>
  <link rel="stylesheet" href="../styles/template.css">
</head>
<body>
  <header>
    <h1>Welcome to Our Clinic</h1>
    <nav>
      <ul>
        <a href="home.php">Home</a>
        <a href="about.php">About Us</a>
        <a href="services.php">Services</a>
        <a href="appointments.php">Appointment</a>
      </ul>
    </nav>
  </header>

  <main>
    <?= $content ?>
  </main>

  <footer>
    <p>&copy; <?= date("Y") ?> Save and Smile. All rights reserved.</p>
  </footer>
</body>
</html>
