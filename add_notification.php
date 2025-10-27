<?php
include 'send_email.php';

$conn = new mysqli("localhost", "root", "", "library_db");

$title = $_POST['title'];
$message = $_POST['message'];
$type = $_POST['type'];
$email = $_POST['email'];
$date = date('Y-m-d');

$sql = "INSERT INTO notifications (title, message, date, type) VALUES ('$title', '$message', '$date', '$type')";
if ($conn->query($sql) === TRUE) {
  sendEmail($email, $title, $message);
  echo "<script>alert('✅ Notification added & email sent!');
  window.location.href='dashboard.php';</script>";
} else {
  echo "❌ Error: " . $conn->error;
}
$conn->close();
?>
