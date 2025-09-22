<?php
$host = "localhost";
$user = "root"; // XAMPP default username
$pass = "";     // XAMPP default password usually empty
$db   = "guvi_intern";

// Create connection
$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
