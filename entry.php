<?php
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "parking_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

if (!isset($_SESSION['user_id'])) {
  echo "no_session";
  exit;
}

$user_id = $_SESSION['user_id'];
$licensePlate = $_POST['licensePlate'];
$entryTime = $_POST['entryTime'];

$sql = "INSERT INTO vehicle_entries (user_id, license_plate, entry_time)
        VALUES ('$user_id', '$licensePlate', '$entryTime')";

if ($conn->query($sql) === TRUE) {
  echo "success"; // keep success response for JS to handle navigation
} else {
  echo "error";
}

$conn->close();
?>
