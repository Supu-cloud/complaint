<?php
$servername = "localhost:3307";
$username = "root"; // default in XAMPP
$password = "root";     // default no password
$dbname = "test";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
