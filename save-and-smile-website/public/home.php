<?php
$title = "Home";
ob_start();
?>
<link rel="stylesheet" href="./assets/styles/home.css">

<section class="hero">
  <div class="hero-content">
    <h1>Dental Centre</h1>
    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Etiam sollicitudin euismod mi. In et eros eu ligula malesuada vulputate. Morbi sem purus, </p>
    <a href="#about-section" class="btn-readmore-home">Read More</a>
  </div>
</section>
    <div class="hero-img">
      <img src="./assets/images/save-and-smile-frontpage-img1.png" alt="About Us">
    </div>
<div id="about-section"></div>
<br>
<br>
<section class="about">
  <div class="about-content">
    <div class="about-text">
      <h4>Who are we ?</h4>
      <h1>About <span class="highlight-us">Us</span></h1>
      <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. </p>
      <p>Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>
      <a href="about.php" class="btn-secondary">Learn More</a>
      <section class="animated-images">
  <div class="freepik-character">
    <img src="./assets/images/freepik--character-2--inject-12.png" alt="Character 2">
  </div>
  <div class="freepik-character">
    <img src="./assets/images/freepik--character-3--inject-12.png" alt="Character 3">
  </div>
  <div class="freepik-character">
    <img src="./assets/images/freepik--character-4--inject-12.png" alt="Character 4">
  </div>
  <div class="freepik-character">
    <img src="./assets/images/freepik--character-5--inject-12.png" alt="Character 5">
  </div>
  <div class="freepik-character">
    <img src="./assets/images/freepik--character-6--inject-12.png" alt="Character 6">
  </div>
  <div class="freepik-character">
    <img src="./assets/images/freepik--character-7--inject-12.png" alt="Character 7">
  </div>
</section>

  </div>
</section>

<section class="services">
  <h2>Our Services</h2>
  <div class="service-list">
    <div class="service-item">
      <img src="./assets/images/dentistry.jpg" alt="General Dentistry">
      <h3>General Dentistry</h3>
      <p>Comprehensive dental care for all ages.</p>
    </div>
    <div class="service-item">
      <img src="./assets/images/checkup.jpg" alt="Medical Checkups">
      <h3>Medical Checkups</h3>
      <p>Regular health checkups to keep you healthy.</p>
    </div>
    <div class="service-item">
      <img src="./assets/images/specialized-care.jpg" alt="Specialized Care">
      <h3>Specialized Care</h3>
      <p>Expert care tailored to your specific needs.</p>
    </div>
  </div>
</section>

<section class="appointment">
  <div class="appointment-content">
    <div class="appointment-text">
      <h2>Book an Appointment</h2>
      <p>Schedule a visit with our experienced doctors today.</p>
      <a href="appointments-index.php" class="btn-primary">Book Now</a>
    </div>
    <div class="appointment-image">
      <img src="./assets/images/appointment.jpg" alt="Book Appointment">
    </div>
  </div>
</section>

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

<script>
  document.addEventListener("DOMContentLoaded", () => {
    const animatedElements = document.querySelectorAll(".freepik-character, .freepik-red-cross");

    const observerOptions = {
      threshold: 0.5, // Trigger when 50% of the element is visible
    };

    const observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          // Add the 'animate' class when the element enters the viewport
          entry.target.classList.add("animate");
        } else {
          // Remove the 'animate' class when the element leaves the viewport
          entry.target.classList.remove("animate");
        }
      });
    }, observerOptions);

    // Observe all animated elements
    animatedElements.forEach((element) => observer.observe(element));
  });
</script>