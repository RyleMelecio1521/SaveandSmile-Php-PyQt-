<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($title ?? "Clinic Website") ?></title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"> <!-- Font Awesome -->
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
    <li><a href="./about.php">About Us</a></li>
    <li><a href="./services.php">Services</a></li>
      </ul>
        <button class="btn-53" onclick="window.location.href='./appointments-index.php'">
            <div class="original">Appointment</div>
            <div class="letters">
                <span>A</span>
                <span>P</span>
                <span>P</span>
                <span>O</span>
                <span>I</span>
                <span>N</span>
                <span>T</span>
                <span>M</span>
                <span>E</span>
                <span>N</span>
                <span>T</span>
                <span>S</span>
            </div>
        </button>
    </nav>
  </header>

  <main>
    <?= $content ?>
  </main>

  <footer class="footer">
  <div class="footer-container">
  <ul class="social-media">
  <li>
    <a href="https://facebook.com" target="_blank" class="facebook">
      <i class="fab fa-facebook-f" title="Facebook"></i>
    </a>
  </li>
  <li>
    <a href="https://twitter.com" target="_blank" class="twitter">
      <i class="fab fa-twitter" title="Twitter"></i>
    </a>
  </li>
  <li>
    <a href="https://instagram.com" target="_blank" class="instagram">
      <i class="fab fa-instagram" title="Instagram"></i>
    </a>
  </li>
</ul>
    <p>&copy; 2025 Save and Smile Clinic. All rights reserved.</p>
    <div class="footer-logo">
      <a href="./home.php">
        <img src="./assets/images/sas-logo.svg" alt="Save and Smile Logo">
      </a>
    </div>
  </div>
</footer>

</body>
</html>