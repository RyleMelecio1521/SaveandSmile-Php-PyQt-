<?php
$title = "Home";
ob_start();
?>

<section>
  <h2>About Us</h2>
  <p>Learn more about our clinic's mission, vision, and goals.</p>
  <a href="about.php">See More</a>
</section>
<section>
  <h2>Our Services</h2>
  <p>Explore our healthcare services in detail.</p>
  <a href="services.php">See More</a>
</section>
<section>
  <h2>Book an Appointment</h2>
  <p>Schedule a visit with our doctors today.</p>
  <a href="appointments.php">See More</a>
</section>
<section>
  <h2>Client Feedback</h2>
  <p>Read testimonials from our satisfied patients.</p>
</section>

<?php
$content = ob_get_clean();
include '../templates/template.php';
?>
