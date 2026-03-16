<?php
$servername = "localhost";
$username = "root";  // Change for production
$password = "";      // Change for production
$dbname = "shree_ab_academy";
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>