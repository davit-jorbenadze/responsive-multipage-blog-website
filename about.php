<?php
// ================= CONFIG ================= //
$brandName = "EGATOR";

// Navigation
$navItems = [
    ["Blog", "blog.php"],
    ["About", "about.php"],
    ["Services", "services.php"],
    ["Contact", "contact.php"],
    ["Signin", "signin.php"]
];

$profileMenu = [
    ["Dashboard", "dashboard.php"],
    ["Logout", "logout.php"]
];

// Footer sections
$footer = [
    "Categories" => ["Art", "Wild Life", "Travel", "Science & Technology", "Food", "Music"],
    "Support"    => ["Online Support", "Call Numbers", "Emails", "Social Support", "Location"],
    "Blog"       => ["Safety", "Repair", "Recent", "Popular", "Categories"],
    "Permalinks" => ["Home", "Blog", "About", "Services", "Contact"]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $brandName ?> | About Us</title>
  <!-- stylesheet -->
  <link rel="stylesheet" href="style.css">
  <!-- icons -->
  <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.2.0/css/line.css">
  <!-- fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@300..700&family=Montserrat:wght@400;700&display=swap" rel="stylesheet">
</head>
<body>

<!-- ================= NAV ================= -->
<nav>
  <div class="container nav__container">
    <a href="index.php" class="nav__logo"><?= $brandName ?></a>
    <ul class="nav__items">
      <?php foreach ($navItems as $item): ?>
        <li><a href="<?= $item[1] ?>"><?= $item[0] ?></a></li>
      <?php endforeach; ?>
      <li class="nav__profile">
        <div class="avatar"><img src="images/avatar1.jpg" alt=""></div>
        <ul>
          <?php foreach ($profileMenu as $p): ?>
            <li><a href="<?= $p[1] ?>"><?= $p[0] ?></a></li>
          <?php endforeach; ?>
        </ul>
      </li>
    </ul>
    <!-- nav buttons -->
    <button id="open__nav-btn">☰</button>
    <button id="close__nav-btn">✖</button>
  </div>
</nav>

<!-- ================= ABOUT PAGE ================= -->
<section class="empty__page">
  <h1>About Us</h1>
</section>

<!-- ================= FOOTER ================= -->
<footer>
  <div class="footer__social">
    <!-- You can replace # with real links -->
    <a href="#"><i class="uil uil-youtube"></i></a>
    <a href="#"><i class="uil uil-facebook"></i></a>
    <a href="#"><i class="uil uil-instagram"></i></a>
    <a href="#"><i class="uil uil-linkedin"></i></a>
    <a href="#"><i class="uil uil-twitter"></i></a>
  </div>

  <div class="container footer__container">
    <?php foreach ($footer as $section => $links): ?>
      <article>
        <h4><?= $section ?></h4>
        <ul>
          <?php foreach ($links as $link): ?>
            <li><a href="#"><?= $link ?></a></li>
          <?php endforeach; ?>
        </ul>
      </article>
    <?php endforeach; ?>
  </div>

  <div class="footer__copyright">
    <small>&copy; <?= date("Y") ?> <?= $brandName ?></small>
  </div>
</footer>

<script src="main.js"></script>
</body>
</html>
