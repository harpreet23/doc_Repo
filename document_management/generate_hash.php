<?php
$password = 'password123';
$hashed_password = password_hash($password, PASSWORD_BCRYPT);
echo "The hashed password for 'password123' is: <br>";
echo "<strong>" . $hashed_password . "</strong>";
?>