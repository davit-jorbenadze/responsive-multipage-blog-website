<?php
// Start session (for login state, profile, etc.)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Example: check if user is logged in
$isLoggedIn = isset($_SESSION['user']);
$username   = $_SESSION['user']['username'] ?? "Guest";
$avatar     = $_SESSION['user']['avatar'] ?? "./images/avatar1.jpg";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $pageTitle ?? "Blog Website" ?></title>
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.2.0/css/line.css">
  <link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@300..700&family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
</head>
<body>
<nav>
  <div class="container nav__container">
    <a href="index.php" class="nav__logo">EGATOR</a>
    <ul class="nav__items">
      <li><a href="blog.php">Blog</a></li>
      <li><a href="about.php">About</a></li>
      <li><a href="services.php">Services</a></li>
      <li><a href="contact.php">Contact</a></li>
      <?php if (!$isLoggedIn): ?>
        <li><a href="signin.php">Sign In</a></li>
      <?php else: ?>
        <li class="nav__profile">
          <div class="avatar">
            <img src="<?= $avatar ?>" alt="profile">
          </div>
          <ul>
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="logout.php">Logout</a></li>
          </ul>
        </li>
      <?php endif; ?>
    </ul>
    <!-- Mobile Nav Buttons -->
    <button id="open__nav-btn">☰</button>
    <button id="close__nav-btn">✖</button>
  </div>
</nav>
