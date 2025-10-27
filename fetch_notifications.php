<?php
$conn = new mysqli("localhost", "root", "", "library_db");
$sql = "SELECT * FROM notifications ORDER BY date DESC";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
    echo "<div class='notification'>
            <h3>{$row['title']}</h3>
            <p>{$row['message']}</p>
            <span>Date: {$row['date']} | Type: {$row['type']}</span>
          </div>";
  }
} else {
  echo "<p>No notifications available.</p>";
}
$conn->close();
?>
