<?php
$title = "Services";
ob_start();
?>

<section>
  <h2>Our Services</h2>
  <ul>
    <li>General Checkup <a href="/public/appointments/public/index.php">Avail</a></li>
    <li>Dental Care <a href="/public/appointments/public/index.php">Avail</a></li>
    <li>Pediatrics <a href="/public/appointments/public/index.php">Avail</a></li>
  </ul>
</section>

<?php
$content = ob_get_clean();
include './assets/templates/template.php';
?>
