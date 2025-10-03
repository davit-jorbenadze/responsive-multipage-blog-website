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

// Categories (for dropdown)
$categories = ["Travel", "Art", "Science & Technology", "Wild Life", "Food", "Music"];

// Footer sections
$footer = [
    "Categories" => ["Art", "Wild Life", "Travel", "Science & Technology", "Food", "Music"],
    "Support"    => ["Online Support", "Call Numbers", "Emails", "Social Support", "Location"],
    "Blog"       => ["Safety", "Repair", "Recent", "Popular", "Categories"],
    "Permalinks" => ["Home", "Blog", "About", "Services", "Contact"]
];

// ================= FORM LOGIC ================= //
$message = "";
$messageType = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = trim($_POST["title"]);
    $body  = trim($_POST["body"]);
    $cat   = $_POST["category"] ?? "";
    $featured = isset($_POST["is_featured"]) ? 1 : 0;

    if (!$title || !$body) {
        $message = "Title and Body are required.";
        $messageType = "error";
    } else {
        // 👉 Here you’d insert into DB
        $message = "Category '<strong>$title</strong>' added successfully!";
        $messageType = "success";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $brandName ?> | Add Category</title>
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
        <div class="avatar"><img src="images/avatar1.jpg" alt=""></div>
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
    <h2>Add Category</h2>

    <?php if ($message): ?>
      <div class="alert__message <?= $messageType ?>">
        <p><?= $message ?></p>
      </div>
    <?php endif; ?>

    <form action="" method="post" enctype="multipart/form-data">
      <input type="text" name="title" placeholder="Title" value="<?= $_POST['title'] ?? '' ?>">

      <select name="category">
        <?php foreach ($categories as $cat): ?>
          <option value="<?= $cat ?>" <?= (($_POST['category'] ?? '') === $cat) ? 'selected' : '' ?>>
            <?= $cat ?>
          </option>
        <?php endforeach; ?>
      </select>

      <textarea name="body" rows="10" placeholder="Body"><?= $_POST['body'] ?? '' ?></textarea>

      <div class="form__control">
        <input type="checkbox" id="is_featured" name="is_featured" <?= isset($_POST['is_featured']) ? 'checked' : '' ?>>
        <label for="is_featured">Featured</label>
      </div>

      <div class="form__control">
        <label for="thumbnail">Add Thumbnail</label>
        <input type="file" id="thumbnail" name="thumbnail">
      </div>

      <button type="submit" class="btn">Add Category</button>
    </form>
  </div>
</section>

<!-- ================= FOOTER ================= -->
<footer>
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
