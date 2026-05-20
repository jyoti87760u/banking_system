<?php
// Establish connection
$link = mysqli_connect("localhost", "root", "", "bankingdb");

// Check connection
if (!$link) {
    die("Connection failed: " . mysqli_connect_error());
}

// Optional: set charset (important for encoding special characters)
mysqli_set_charset($link, "utf8");
?>
