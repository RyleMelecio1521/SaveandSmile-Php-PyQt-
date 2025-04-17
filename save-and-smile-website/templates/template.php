<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?= htmlspecialchars($title ?? "Clinic Website") ?></title>
  <link rel="stylesheet" href="../styles/template.css">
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
        <li><a href="../appointments/public/index.php">Appointment</a></li>
      </ul>
    </nav>
  </header>

  <main>
    <?= $content ?>
  </main>

  <footer class="footer">
    <p>&copy; 2025 Save and Smile Clinic. All rights reserved.</p>
    <ul class="social-media">
  <li>
    <a href="https://facebook.com" target="_blank">
      <img src="../images/facebook-icon.png" alt="Facebook" title="Facebook">
    </a>
  </li>
  <li>
    <a href="https://twitter.com" target="_blank">
      <img src="../images/twitter-icon.png" alt="Twitter" title="Twitter">
    </a>
  </li>
  <li>
    <a href="https://instagram.com" target="_blank">
      <img src="../images/instagram-icon.png" alt="Instagram" title="Instagram">
    </a>
  </li>
</ul>
  </footer>
</body>
</html>