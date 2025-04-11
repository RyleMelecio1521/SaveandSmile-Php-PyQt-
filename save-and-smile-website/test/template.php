<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?= $title ?? "Clinic Website" ?></title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <header>
    <h1>Save and Smile Clinic</h1>
    <nav>
      <a href="index.php">Home</a>
      <a href="doctors.php">Doctors</a>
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
