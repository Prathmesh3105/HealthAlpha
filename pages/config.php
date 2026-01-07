<?php
$servername = "localhost";
$username = "root";        // XAMPP default - NOT 'harsh'
$password = "";            // XAMPP default - EMPTY password
$dbname = "healthalpha";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>
