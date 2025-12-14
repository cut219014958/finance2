<?php
$servername = "localhost";  // or 127.0.0.1
$username = "root";         // Laragon default
$password = "";             // Laragon default is empty
$database = "finance2_db"; // replace with your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
// echo "Connected successfully";
?>
