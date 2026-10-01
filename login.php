<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "parking_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

session_start();

$email = $_POST['lemail'];
$pass = $_POST['lpassword'];

$sql = "SELECT * FROM users WHERE eMail='$email' AND password='$pass'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  $row = $result->fetch_assoc();
  $_SESSION['user_id'] = $row['id']; // store user id in session
  echo "success";
} else {
  echo "error";
}

$conn->close();
?>
