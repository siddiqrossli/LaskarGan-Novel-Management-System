<?php
// Database connection for laskargandb
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "laskargandb";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>