<?php
$servername = "localhost";
$username = "root";
$password = ""; // leave empty for XAMPP
$dbname = "parking_db";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
?>
