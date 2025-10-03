<?php
// ---------------- CONFIG ---------------- //
$brandName = "EGATOR";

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

$footerLinks = [
    "Categories" => ["Art", "Wild Life", "Travel", "Science & Technology", "Food", "Music"],
    "Support"    => ["Online Support", "Call Numbers", "Emails", "Social Support", "Location"],
    "Blog"       => ["Safety", "Repair", "Recent", "Popular", "Categories"],
    "Permalinks" => ["Home", "Blog", "About", "Services", "Contact"]
];

// ---------------- FORM LOGIC ---------------- //
$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $fname   = trim($_POST["fname"]);
    $lname   = trim($_POST["lname"]);
    $username= trim($_POST["username"]);
    $email   = trim($_POST["email"]);
    $pass    = $_POST["password"];
    $cpass   = $_POST["cpassword"];
    $role    = $_POST["role"];

    if (!$fname || !$lname || !$username || !$email || !$pass || !$cpass) {
        $message = "All fields are required.";
        $messageType = "error";
    } elseif ($pass !== $cpass) {
        $message = "Passwords do not match.";
        $messageType = "error";
    } else {
        // 👉 Here you could save user to database, handle file upload etc.
        $message = "User <strong>$username</strong> added successfully!";
        $messageType = "success";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $brandName ?> | Add User</title>
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.2.0/css/line.css">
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
        <div class="avatar"><img src="images/avatar1.jpg" alt="Profile"></div>
        <ul>
          <?php foreach ($profileMenu as $p): ?>
            <li><a href="<?= $p[1] ?>"><?= $p[0] ?></a></li>
          <?php endforeach; ?>
        </ul>
      </li>
    </ul>
  </div>
</nav>

<!-- ================= FORM ================= -->
<section class="form__section">
  <div class="container form__section-container">
    <h2>Add User</h2>
    
    <?php if($message): ?>
      <div class="alert__message <?= $messageType ?>">
        <p><?= $message ?></p>
      </div>
    <?php endif; ?>

    <form action="" method="post" enctype="multipart/form-data">
      <input type="text" name="fname" placeholder="First Name" value="<?= $_POST['fname'] ?? '' ?>">
      <input type="text" name="lname" placeholder="Last Name" value="<?= $_POST['lname'] ?? '' ?>">
      <input type="text" name="username" placeholder="Username" value="<?= $_POST['username'] ?? '' ?>">
      <input type="email" name="email" placeholder="Email" value="<?= $_POST['email'] ?? '' ?>">
      <input type="password" name="password" placeholder="Create Password">
      <input type="password" name="cpassword" placeholder="Confirm Password">
      <select name="role">
        <option value="0">Author</option>
        <option value="1">Admin</option>
      </select>
      <div class="form__control">
        <label for="avatar">User Avatar</label>
        <input type="file" id="avatar" name="avatar">
      </div>
      <button type="submit" class="btn">Add User</button>
    </form>
  </div>
</section>

<!-- ================= FOOTER ================= -->
<footer>
  <div class="container footer__container">
    <?php foreach ($footerLinks as $section => $links): ?>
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
