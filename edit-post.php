<?php
// ================= Dynamic Data =================
$brand_name = "EGATOR";

$nav_items = [
    ["title" => "Blog", "url" => "blog.php"],
    ["title" => "About", "url" => "about.php"],
    ["title" => "Services", "url" => "services.php"],
    ["title" => "Contact", "url" => "contact.php"],
    ["title" => "Signin", "url" => "signin.php"]
];

$post_categories = [
    "Travel", "Art", "Science & Technology", "Food", "Music"
];

$footer_links = [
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
  <title>Responsive Multipage Blog Website</title>
  <!-- custom stylesheet -->
  <link rel="stylesheet" href="style.css">
  <!-- icon scout cdn -->
  <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.2.0/css/line.css">
  <!-- google fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@300..700&family=Montserrat:wght@100..900&display=swap" rel="stylesheet">
</head>
<body>

<!-- ================= NAV ================= -->
<nav>
  <div class="container nav__container">
    <a href="index.php" class="nav__logo"><?= $brand_name ?></a>
    <ul class="nav__items">
      <?php foreach ($nav_items as $item): ?>
        <li><a href="<?= $item['url'] ?>"><?= $item['title'] ?></a></li>
      <?php endforeach; ?>
      <li class="nav__profile">
        <div class="avatar">
          <img src="./images/avatar1.jpg" alt="">
        </div>
        <ul>
          <li><a href="dashboard.php">Dashboard</a></li>
          <li><a href="logout.php">Logout</a></li>
        </ul>
      </li>
    </ul>
    <button id="open__nav-btn">☰</button>
    <button id="close__nav-btn">✖</button>
  </div>
</nav>

<!-- ================= FORM SECTION ================= -->
<section class="form__section">
  <div class="container form__section-container">
    <h2>Edit Posts</h2>
    <form action="update-post.php" method="POST" enctype="multipart/form-data">
      <input type="text" name="title" placeholder="Title" required>
      <select name="category" required>
        <?php foreach ($post_categories as $cat): ?>
          <option value="<?= strtolower(str_replace(' ', '_', $cat)) ?>"><?= $cat ?></option>
        <?php endforeach; ?>
      </select>
      <textarea rows="10" name="body" placeholder="Body" required></textarea>
      <div class="form__control inline">
        <input type="checkbox" id="is_featured" name="is_featured" checked>
        <label for="is_featured">Featured</label>
      </div>
      <div class="form__control">
        <label for="thumbnail">Change Thumbnail</label>
        <input type="file" id="thumbnail" name="thumbnail">
      </div>
      <button type="submit" class="btn">Update Post</button>
    </form>
  </div>
</section>

<!-- ================= FOOTER ================= -->
<footer>
  <div class="footer__social">
    <a href="#"><img src="icons/youtube.svg" alt="YouTube"></a>
    <a href="#"><img src="icons/facebook.svg" alt="Facebook"></a>
    <a href="#"><img src="icons/instagram.svg" alt="Instagram"></a>
    <a href="#"><img src="icons/linkedin.svg" alt="LinkedIn"></a>
    <a href="#"><img src="icons/twitter.svg" alt="Twitter"></a>
  </div>

  <div class="container footer__container">
    <?php foreach ($footer_links as $section => $links): ?>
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
    <small>Copyright &copy; <?= $brand_name ?></small>
  </div>
</footer>

</body>
</html>
