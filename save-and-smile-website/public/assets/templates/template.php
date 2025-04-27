<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?= htmlspecialchars($title ?? "Clinic Website") ?></title>
  <link rel="stylesheet" href="./assets/styles/template.css"> <!-- Absolute path -->
</head>
<body>
  <header>
    <nav class="navbar">
      <div class="Logo">
        <a href="./home.php"> <!-- Absolute path -->
          <img src="./assets/images/sas-logo.svg" alt="Save and Smile Logo"> <!-- Absolute path -->
        </a>
      </div>
      <ul class="nav-links">
        <li><a href="./about.php">About Us</a></li> <!-- Absolute path -->
        <li><a href="./services.php">Services</a></li> <!-- Absolute path -->
        <li><a href="./appointments-index.php">Appointment</a></li> <!-- Absolute path -->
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
          <img src="/public/assets/images/facebook-icon.png" alt="Facebook" title="Facebook"> <!-- Absolute path -->
        </a>
      </li>
      <li>
        <a href="https://twitter.com" target="_blank">
          <img src="/public/assets/images/twitter-icon.png" alt="Twitter" title="Twitter"> <!-- Absolute path -->
        </a>
      </li>
      <li>
        <a href="https://instagram.com" target="_blank">
          <img src="/public/assets/images/instagram-icon.png" alt="Instagram" title="Instagram"> <!-- Absolute path -->
        </a>
      </li>
    </ul>
    <div class="footer-logo">
      <a href="./home.php">
        <img src="./assets/images/sas-logo.svg" alt="Save and Smile Logo"> <!-- Absolute path -->
      </a>
    </div>
  </footer>
</body>
</html>