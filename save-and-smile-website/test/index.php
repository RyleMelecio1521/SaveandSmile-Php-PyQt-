<?php
$title = "Home";
ob_start();
?>

<h2>Welcome to Save and Smile Clinic</h2>
<p>Your trusted partner in health and wellness.</p>

<?php
$content = ob_get_clean();
include 'template.php';
