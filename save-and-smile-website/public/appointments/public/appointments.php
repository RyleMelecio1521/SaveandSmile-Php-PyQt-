<?php
$title = "Appointments";
ob_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['agree_terms'])) {
    // Show the appointment form
    include '../../../src/views/appointment-form.php'; // Corrected path
} else {
    // Redirect back to terms.php if accessed directly
    header('Location: ./terms.php'); // Corrected path
    exit;
}
?>

<?php
$content = ob_get_clean();
include '../../assets/templates/template.php'; // Corrected path
?>