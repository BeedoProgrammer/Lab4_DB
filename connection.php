<?php
$servername = "localhost";
$username = "root";
$password = ""; // Blank for local setups aka XAMPP default (root, no password)
$dbname = "registration";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>