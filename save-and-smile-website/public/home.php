<?php
$title = "Home";
ob_start();
?>
<link rel="stylesheet" href="./assets/styles/home.css">

<!-- Hero Section -->
<section class="hero">
  <div class="hero-content">
    <h1>Welcome to Save and Smile Clinic</h1>
    <p>Your trusted partner in healthcare and dental services.</p>
    <a href="about.php" class="btn-primary">Learn More</a>
  </div>
</section>

<!-- About Us Section -->
<section class="about">
  <div class="about-content">
    <div class="about-text">
      <h2>About Us</h2>
      <p>Discover our mission to provide exceptional healthcare and dental services to our community.</p>
      <a href="about.php" class="btn-secondary">See More</a>
    </div>
    <div class="about-image">
      <img src="./assets/images/about-us.jpg" alt="About Us"> <!-- Updated path -->
    </div>
  </div>
</section>

<!-- Services Section -->
<section class="services">
  <h2>Our Services</h2>
  <div class="service-list">
    <div class="service-item">
      <img src="./assets/images/dentistry.jpg" alt="General Dentistry"> <!-- Updated path -->
      <h3>General Dentistry</h3>
      <p>Comprehensive dental care for all ages.</p>
    </div>
    <div class="service-item">
      <img src="./assets/images/checkup.jpg" alt="Medical Checkups"> <!-- Updated path -->
      <h3>Medical Checkups</h3>
      <p>Regular health checkups to keep you healthy.</p>
    </div>
    <div class="service-item">
      <img src="./assets/images/specialized-care.jpg" alt="Specialized Care"> <!-- Updated path -->
      <h3>Specialized Care</h3>
      <p>Expert care tailored to your specific needs.</p>
    </div>
  </div>
</section>

<!-- Appointment Section -->
<section class="appointment">
  <div class="appointment-content">
    <div class="appointment-text">
      <h2>Book an Appointment</h2>
      <p>Schedule a visit with our experienced doctors today.</p>
      <a href="appointments-index.php" class="btn-primary">Book Now</a> <!-- Updated path -->
    </div>
    <div class="appointment-image">
      <img src="./assets/images/appointment.jpg" alt="Book Appointment"> <!-- Updated path -->
    </div>
  </div>
</section>

<!-- Testimonials Section -->
<section class="testimonials">
  <h2>What Our Clients Say</h2>
  <div class="testimonial-list">
    <blockquote>
      <p>"Save and Smile Clinic has been a lifesaver for my family. The staff is friendly, and the care is exceptional!"</p>
      <cite>- Jane Doe</cite>
    </blockquote>
    <blockquote>
      <p>"The dental services are top-notch. I always feel comfortable and well cared for."</p>
      <cite>- John Smith</cite>
    </blockquote>
  </div>
</section>

<?php
$content = ob_get_clean();
include './assets/templates/template.php';
?>