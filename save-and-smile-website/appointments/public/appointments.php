<?php
// Appointment booking page
require_once '../src/controllers/AppointmentController.php';

$appointmentController = new AppointmentController();
$appointmentController->handleAppointment();
?>