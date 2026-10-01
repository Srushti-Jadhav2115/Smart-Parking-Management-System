<?php
include 'db_connect.php';

$fname = $_POST['firstName'];
$lname = $_POST['lastName'];
$email = $_POST['eMail'];
$pass = $_POST['password'];

// Check if email exists
$sql = "SELECT * FROM users WHERE email='$email'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  echo "exists";
} else {
  $insert = "INSERT INTO users (first_name, last_name, email, password)
             VALUES ('$fname', '$lname', '$email', '$pass')";
  if ($conn->query($insert) === TRUE) {
    echo "success";
  } else {
    echo "error: " . $conn->error;  // show real error
  }
}

$conn->close();
?>
