<?php
$title = "Services";
ob_start();
?>
<section>
  <h2>Our Services</h2>
  <ul>
    <li>General Checkup <a href="appointments.php">Avail</a></li>
    <li>Dental Care <a href="appointments.php">Avail</a></li>
    <li>Pediatrics <a href="appointments.php">Avail</a></li>
  </ul>
</section>
<?php
$content = ob_get_clean();
include '../templates/template.php';
?>
