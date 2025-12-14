<?php
// Choose a strong password
$password = 'admin123';

// Generate the hash
$hash = password_hash($password, PASSWORD_DEFAULT);

// Display the hash
echo "Your password is: " . $password . "<br>";
echo "Copy this hash into your SQL query: <br><br>";
echo "<strong>" . $hash . "</strong>";
?>