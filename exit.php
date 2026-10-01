<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "parking_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$license_plate = $_POST['licensePlateExit'];
$exit_time = $_POST['exitTime'];

$sql = "UPDATE vehicle_entries 
        SET exit_time = '$exit_time' 
        WHERE license_plate = '$license_plate' 
        AND exit_time IS NULL 
        ORDER BY id DESC 
        LIMIT 1";

if ($conn->query($sql) === TRUE) {
  echo "<script>alert('Vehicle exit recorded successfully!'); window.location.href='exit.html';</script>";
} else {
  echo "<script>alert('Error: Unable to update record.'); window.location.href='exit.html';</script>";
}

$conn->close();
?>
