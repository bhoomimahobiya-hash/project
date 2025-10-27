<!DOCTYPE html>
<html>
<head>
  <title>Library Notifications</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
  <h1>📢 Library Notifications</h1>
  <a href="admin_login.php" class="admin-link">Admin Login</a>
</header>

<section class="notification-section">
  <?php include 'fetch_notifications.php'; ?>
</section>
</body>
</html>