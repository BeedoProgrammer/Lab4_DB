<?php
session_start();

// $_SESSION is the special PHP variable that holds all the session data in an array
// I load it with an empty array to clear all session variable
// array() creates a brand new empty array and I am assigning it to $_SESSION variable
$_SESSION = array();

session_destroy();

header("location: login.php");
exit;
?>
