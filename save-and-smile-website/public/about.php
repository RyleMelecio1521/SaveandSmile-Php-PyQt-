<?php
$title = "About Us";
ob_start();
?>
<link rel="stylesheet" href="./assets/styles/about.css">

<div class="navbar-section">
    <div class="navbar-image">
        <img src="./assets/images/services-header-img.png" alt="Navbar Image">
        <div class="header-text">
            <h1>ABOUT US</h1>
        </div>
    </div>
</div>

<!-- Introduction Section -->
<section class="introduction">
  <h2> <span class="highlight-purple">Mission </span> and <span class="highlight-green">Vision</span></h2>
  <p><i class="fas fa-info-circle"></i> In this section, discover our mission and vision—core values that shape our approach to dental care. These statements capture our dedication to providing high-quality, compassionate, and personalized services, ensuring that every patient enjoys a healthy, confident smile.</p>
</section>

<!-- Mission & Vision Section -->
<section class="mission-vision">
  <div class="mission">
    <h2><i class="fas fa-bullseye"></i> MISSION</h2>
    <p> Our mission is to provide comprehensive dental care that protects and enhances every smile. We are dedicated to delivering patient-focused services that prioritize prevention, comfort, and education. Our team is committed to making each visit a positive experience, with treatments tailored to individual needs and delivered with empathy and professionalism.</p>
  </div>
  <div class="vision">
    <h2><i class="fas fa-eye"></i> VISION</h2>
    <p> We aspire to be a trusted leader in dental healthcare, recognized for our commitment to excellence, patient satisfaction, and community well-being. Our vision is to create a healthier, happier community by making exceptional dental care accessible to all, fostering a culture of integrity, innovation, and continuous improvement.</p>
  </div>
</section>

<section class="clinic-hours">
  <h2><i class="fas fa-clock"></i> Clinic Hours</h2>
  <p><i class="fas fa-info-circle"></i> We are here to serve you! Our team is dedicated to providing the best dental care possible. If you have any questions or need to schedule an appointment, please don't hesitate to reach out.</p>
</section>

<div class="clinic-hours-container">
    <div class="hours-content">
        <div class="hours-container-popup">
            <div class="hours-header">
                <i class="fas fa-business-time"></i>
                <h2>Clinic Operating Hours:</h2>
            </div>
            <div class="hours-text-popup">
                <p><i class="fas fa-calendar-week"></i> Monday to Friday: <strong>8:00 AM - 5:00 PM</strong></p>
                <p><i class="fas fa-calendar-day"></i> Saturday: <strong>9:00 AM - 2:00 PM</strong></p>
                <p><i class="fas fa-calendar-xmark"></i> Sunday: <span class="closed-button">Closed</span></p>
            </div>
            <div class="holidays-header">
                <i class="fas fa-calendar-star"></i>
                <h2>Holidays & Special Hours:</h2>
            </div>
            <div class="holidays-text">
                <p><i class="fas fa-bell"></i> We may have different hours during holidays. Check our announcements for updates.</p>
            </div>
        </div>
    </div>
    <div class="hours-image">
        <img src="./assets/images/about-us-ad-img.png" alt="Clinic Hours" class="clinic-hours-img">
    </div>
</div>

<section class="location-contacts">
  <h2><i class="fas fa-address-card"></i> Contact Us</h2>
  <div>
    <p><i class="fas fa-location-dot"></i> Find us at: 1830 South I.T Bldg. Arcenas Estate, Banawa, Cebu City, Cebu, Philippines</p>
    <p><i class="fas fa-phone"></i> Phone: <a href="tel:09391311248">0939 131 1248</a></p>
    <p><i class="fas fa-envelope"></i> Email: <a href="mailto:saveandsmile88@yahoo.com">saveandsmile88@yahoo.com</a></p>
    <p><i class="fas fa-calendar-check"></i> Book your appointment today!</p>
   
    <button class="continue-application">
      <div>
        <div class="pencil"></div>
        <div class="folder">
          <div class="top">
            <svg viewBox="0 0 24 27">
              <path d="M1,0 L23,0 C23.5522847,-1.01453063e-16 24,0.44771525 24,1 L24,8.17157288 C24,8.70200585 23.7892863,9.21071368 23.4142136,9.58578644 L20.5857864,12.4142136 C20.2107137,12.7892863 20,13.2979941 20,13.8284271 L20,26 C20,26.5522847 19.5522847,27 19,27 L1,27 C0.44771525,27 6.76353751e-17,26.5522847 0,26 L0,1 C-6.76353751e-17,0.44771525 0.44771525,1.01453063e-16 1,0 Z"></path>
            </svg>
          </div>
          <div class="paper"></div>
        </div>
      </div>
      Book an Appointment
    </button>
  </div>
  <iframe src="https://www.google.com/maps/embed?pb=!1m24!1m12!1m3!1d453.5919638051051!2d123.87411275011539!3d10.309250088986913!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!4m9!3e9!4m3!3m2!1d10.3043304!2d123.91924429999999!4m3!3m2!1d10.3092509!2d123.87474089999999!5e1!3m2!1sen!2sph!4v1747335022651!5m2!1sen!2sph"
          width="100%" height="300"
          style="border:0;"
          allowfullscreen=""
          loading="lazy"
          referrerpolicy="no-referrer-when-downgrade"></iframe>
</section>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" integrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

<script>
  document.querySelector('.continue-application').addEventListener('click', () => {
    window.location.href = 'appointments-index.php';
});
</script>

<?php
$content = ob_get_clean();
include './assets/templates/template.php';
?>