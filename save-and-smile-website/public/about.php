<?php
$title = "About Us";
ob_start();
?>
<link rel="stylesheet" href="./assets/styles/about.css">

<section>
  <h2>Our Mission, Vision & Goals</h2>
  <p>Providing quality healthcare to our community.</p>
</section>
<section>
  <h2>Meet Our Staff</h2>
  <p>Our dedicated team of doctors and healthcare professionals.</p>
</section>
<section>
  <h2>Clinic Hours</h2>
  <p>Monday - Friday: 9 AM - 5 PM</p>
</section>
<section>
  <h2>Location & Contacts</h2>
  <p>Find us at: 123 Clinic St, City</p>
  <p>Phone: (123) 456-7890</p>
  <p>Follow us on social media!</p>
</section>

<?php
$content = ob_get_clean();
include './assets/templates/template.php';
?>
