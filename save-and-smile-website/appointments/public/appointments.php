<?php
// filepath: c:\Users\HP RYZEN 5000\Desktop\practicecode\SaveandSmile-Php-PyQt-\save-and-smile-website\appointments\public\appointments.php

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['agree_terms'])) {
    // Show the appointment form
    include '../src/views/appointment-form.php';
} else {
    // Redirect back to terms.php if accessed directly
    header('Location: terms.php');
    exit;
}
?>