<?php
$title = "Home";
ob_start();
?>
<link rel="stylesheet" href="./assets/styles/home.css">

<section class="hero">
  <div class="hero-content">
    <h1> Dental Centre</h1>
    <p> We offer a full range of preventive, cosmetic, and restorative treatments to help you maintain a healthy mouth and a confident smile—
      whether it's a routine checkup, teeth whitening, or repairing a damaged tooth, we're here to make your dental care easy and comfortable.</p>
    <a href="#about-section" class="btn-readmore-home">
      Read More <i class="fas fa-arrow-right"></i>
    </a>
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
      <h4> Who are we ?</h4>
      <h1><i class="fas fa-clinic-medical"></i> About <span class="highlight-us">Us</span></h1>
      <p> Since 2008, Save and Smile Dental Centre has provided professional, patient-focused dental care in Cebu. We specialize in preventive, cosmetic, and restorative treatments designed to protect your oral health and  </p>
      <p> enhance your smile. With modern technology, personalized service, and a commitment to clinical excellence, we help patients of all ages achieve lasting confidence—one smile at a time.</p>
      <a href="about.php" class="btn-secondary">
          <i class="fas fa-info-circle"></i> Learn More
          <div class="arrow-wrapper">
              <div class="arrow"></div>
          </div>
      </a>
      <div class="about-us-image">
        <img src="./assets/images/Health Professional Vector.svg" alt="Character" class="freepik-character">
      </div>
</section>

<style>
  .about-text h4 .fas {
    color: #157873;
    margin-right: 10px;
    font-size: 1.2em;
}

.about-text h1 .fas {
    color: #5b0563;
    margin-right: 10px;
    font-size: 1em;
}

.about-text p .fas {
    color: #157873;
    margin-right: 10px;
    font-size: 0.9em;
}

.btn-secondary .fas {
    margin-right: 8px;
    transition: transform 0.3s ease;
}

.btn-secondary:hover .fas {
    transform: translateX(2px);
}
</style>

      <section class="services">
  <h2><i class="fas fa-clipboard-list"></i> Our Services</h2>
  <div class="service-box">
    <div class="service-card">
      <img id="service-image" src="./assets/images/dentistry.jpg" alt="General Dentistry">
    </div>
    <div class="service-description">
      <h3 id="service-title">General Dentistry</h3>
      <p id="service-text">Comprehensive dental care for all ages.</p>
      <div class="button-group">
      <button id="prev-service" class="btn-secondary">
          <div class="arrow-wrapper">
            <div class="arrow"></div>
          </div>
          Back
        </button>
        <button id="next-service" class="btn-secondary">
          Next
          <div class="arrow-wrapper">
            <div class="arrow"></div>
          </div>
        </button>
      </div>
    </div>
  </div>
</section>

<script>
  document.addEventListener("DOMContentLoaded", () => {
    const services = [
      {
        image: "./assets/images/general_dentistry.png",
        title: "General Dentistry",
        text: "Comprehensive dental care for patients of all ages, including regular check-ups, cleanings, fillings, and preventive treatments to maintain your oral health."
      },
      {
        image: "./assets/images/oral_consultation.png",
        title: "Oral Consultation",
        text: "Professional oral health assessments and personalized advice to ensure your teeth and gums stay healthy. Perfect for first-time visitors or ongoing care."
      },
      {
        image: "./assets/images/dental_care.jpg",
        title: "Dental Care",
        text: "Expert dental treatments tailored to your needs, including restorative procedures, cosmetic dentistry, and advanced oral treatments to keep your smile bright."
      },
      {
        image: "./assets/images/visit_our_servicespage.png",
        title: "Explore Our Services",
        text: "Discover our full range of dental and healthcare services. Visit our Services page for complete details and find the perfect care for you.",
        button: {
          text: "See Services",
          link: "services.php"
        }
      }
    ];

    let currentIndex = 0;

    const serviceImage = document.getElementById("service-image");
    const serviceTitle = document.getElementById("service-title");
    const serviceText = document.getElementById("service-text");
    const nextButton = document.getElementById("next-service");
    const prevButton = document.getElementById("prev-service");

    const updateService = (index) => {
      const currentService = services[index];

      // Add smooth fade-out and fade-in effect
      const serviceBox = document.querySelector(".service-box");
      serviceBox.style.opacity = 0;

      setTimeout(() => {
        // Update the content
        serviceImage.src = currentService.image;
        serviceImage.alt = currentService.title;
        serviceTitle.textContent = currentService.title;
        serviceText.textContent = currentService.text;

        // Handle the button for the last service
        const buttonGroup = document.querySelector(".button-group");
        if (currentService.button) {
          buttonGroup.innerHTML = `
            <button id="prev-service" class="btn-secondary">
              <div class="arrow-wrapper">
                <div class="arrow"></div>
              </div>
              Back
            </button>
            <a href="${currentService.button.link}" class="btn-see-more">
              ${currentService.button.text}
              <div class="arrow-wrapper">
                <div class="arrow"></div>
              </div>
            </a>
          `;

          // Reattach the "Back" button event listener
          document.getElementById("prev-service").addEventListener("click", () => {
            currentIndex = (currentIndex - 1 + services.length) % services.length;
            updateService(currentIndex);
          });
        } else {
          // Restore the default buttons for other services
          buttonGroup.innerHTML = `
            <button id="prev-service" class="btn-secondary">
              <div class="arrow-wrapper">
                <div class="arrow"></div>
              </div>
              Back
            </button>
            <button id="next-service" class="btn-secondary">
              Next
              <div class="arrow-wrapper">
                <div class="arrow"></div>
              </div>
            </button>
          `;

          // Reattach event listeners
          document.getElementById("prev-service").addEventListener("click", () => {
            currentIndex = (currentIndex - 1 + services.length) % services.length;
            updateService(currentIndex);
          });

          document.getElementById("next-service").addEventListener("click", () => {
            currentIndex = (currentIndex + 1) % services.length;
            updateService(currentIndex);
          });
        }

        // Fade back in
        serviceBox.style.opacity = 1;
      }, 300); // Match the transition duration
    };

    // Initialize the first service on page load
    updateService(currentIndex);

    // Add event listeners for manual navigation
    nextButton.addEventListener("click", () => {
      currentIndex = (currentIndex + 1) % services.length; // Cycle forward
      updateService(currentIndex);
    });

    prevButton.addEventListener("click", () => {
      currentIndex = (currentIndex - 1 + services.length) % services.length; // Cycle backward
      updateService(currentIndex);
    });

    // Automatic slideshow
    setInterval(() => {
      currentIndex = (currentIndex + 1) % services.length; // Cycle forward
      updateService(currentIndex);
    }, 5000); // Change slide every 5 seconds
  });
</script>

<section class="appointment">
  <div class="appointment-content">
    <div class="appointment-text">
      <h1><i class="fas fa-calendar-check"></i> Book an Appointment</h1>
      <p><i class="fas fa-clock"></i> Schedule a visit with our expert doctors at your convenience.</p>
      <p><i class="fas fa-bell"></i> Choose your preferred date and time, and receive instant email updates from confirmations to reminders.</p>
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
        <i class="fas fa-calendar-plus"></i> BOOK AN APPOINTMENT
      </button>    
    </div>
    <div class="appointment-image">
      <img src="./assets/images/appointment_home_image2.svg" alt="Book Appointment">
    </div>
  </div>
</section>

<style>
  .appointment-text h1 .fas {
    color: #157873;
    margin-right: 10px;
    font-size: 1em;
}

.appointment-text p .fas {
    color: #5b0563;
    margin-right: 10px;
    font-size: 0.9em;
}

.continue-application .fas {
    margin-right: 8px;
    font-size: 1.1em;
    vertical-align: middle;
}

.continue-application:hover .fas {
    transform: scale(1.1);
    transition: transform 0.3s ease;
}

.appointment-text p {
    margin-bottom: 15px;
    line-height: 1.6;
}
</style>

<script>
  document.querySelector('.continue-application').addEventListener('click', () => {
    window.location.href = 'appointments-index.php';
});
</script>

<style>
  .fas, .far {
    margin-right: 8px;
    color: inherit;
}

.hero h1 .fas {
    color: #4299e1;
}

.about-text h4 .fas {
    color: #48bb78;
}

.services h2 .fas {
    color: #4299e1;
}

.appointment h1 .far {
    color: #48bb78;
}

.btn-readmore-home .fas {
    margin-left: 8px;
    transition: transform 0.3s ease;
}

.btn-readmore-home:hover .fas {
    transform: translateX(5px);
}

.btn-secondary .fas {
    margin-left: 8px;
    transition: transform 0.3s ease;
}

.btn-secondary:hover .fas {
    transform: translateX(5px);
}
</style>




<?php
$content = ob_get_clean();
include './assets/templates/template.php';
?>
