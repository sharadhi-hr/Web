<?php
// Check if data is received from the AJAX request
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and validate input data
    $name = htmlspecialchars(trim($_POST['name']));
    $email = htmlspecialchars(trim($_POST['email']));
    $password = htmlspecialchars(trim($_POST['password']));
    $phone = htmlspecialchars(trim($_POST['phone']));
    $gender = htmlspecialchars(trim($_POST['gender']));

    // Create an associative array to hold the form data
    $formData = array(
        "Name" => $name,
        "Email" => $email,
        "Phone" => $phone,
        "Gender" => $gender
    );

    // Display the form data
    echo "<div class='container'>";
    echo "<h2>Form Submitted Successfully!</h2>";
    echo "<table border='1' cellpadding='10'>";
    echo "<tr><th>Field</th><th>Value</th></tr>";

    foreach ($formData as $field => $value) {
        echo "<tr><td>$field</td><td>$value</td></tr>";
    }

    echo "</table>";
    echo "</div>";
} else {
    echo "No data received.";
}
?>