<?php
echo "<section>
    <h2>Book an Appointment</h2>
    <form method='POST' action='submit_appointment.php'>
        <label for='name'>Name:</label>
        <input type='text' id='name' name='name' required>
        <label for='email'>Email:</label>
        <input type='email' id='email' name='email' required>
        <label for='service'>Service:</label>
        <select id='service' name='service'>
            <option value='General Checkup'>General Checkup</option>
            <option value='Dental Care'>Dental Care</option>
            <option value='Pediatrics'>Pediatrics</option>
        </select>
        <label for='date'>Date:</label>
        <input type='date' id='date' name='date' required>
        <button type='submit'>Submit</button>
    </form>
</section>";
?>
