<?php
session_start();
if (!isset($_SESSION['admin'])) {
  header("Location: admin_login.php");
  exit();
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Library Dashboard</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
  <h1>📚 Library Admin Dashboard</h1>
  <a href="logout.php" class="logout-btn">Logout</a>
</header>

<section class="add-notification">
  <h2>➕ Add New Notification</h2>
  <form action="add_notification.php" method="POST">
    <label>Title:</label>
    <input type="text" name="title" required>

    <label>Message:</label>
    <textarea name="message" rows="4" required></textarea>

    <label>Type:</label>
    <select name="type">
      <option value="New Arrival">New Arrival</option>
      <option value="Reminder">Reminder</option>
      <option value="Event">Event</option>
    </select>

    <label>Recipient Email:</label>
    <input type="email" name="email" required placeholder="student@example.com">

    <button type="submit">Add Notification</button>
  </form>
</section>

</body>
</html>
