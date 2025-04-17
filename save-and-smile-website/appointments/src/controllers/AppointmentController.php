<?php
// filepath: c:\Users\HP RYZEN 5000\Desktop\practicecode\SaveandSmile-Php-PyQt-\save-and-smile-website\appointments\src\controllers\AppointmentController.php

class AppointmentController {
    public function handleAppointment() {
        // Check if the user has agreed to the terms
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['agree_terms'])) {
            // If the form is submitted, show the confirmation page
            if (isset($_POST['submit_form'])) {
                include __DIR__ . '/../views/confirmation.php';
            } else {
                // Show the appointment form
                include __DIR__ . '/../views/appointment-form.php';
            }
        } else {
            // Show the terms and conditions page
            include __DIR__ . '/../views/terms.php';
        }
    }
}
?>