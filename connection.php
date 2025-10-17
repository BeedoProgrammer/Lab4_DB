<?php
// Database connection details
$servername = "localhost";
$username = "root";
$password = ""; // Use your password, often blank for local setups
$dbname = "registration";

// Create the connection using mysqli
$conn = new mysqli($servername, $username, $password, $dbname);

// Check for and handle connection errors
if ($conn->connect_error) {
    // Stop the script and show an error if the connection fails
    die("Connection failed: " . $conn->connect_error);
}
?>