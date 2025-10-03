<?php
// ---------------- CONFIG DATA ---------------- //

// Site settings
$siteTitle = "Responsive Multipage Blog Website";
$brandName = "EGATOR";

// Navigation items
$navItems = [
    ["Blog", "blog.php"],
    ["About", "about.php"],
    ["Services", "services.php"],
    ["Contact", "contact.php"],
    ["Signin", "signin.php"],
];

// Profile menu
$profileMenu = [
    ["Dashboard", "dashboard.php"],
    ["Logout", "logout.php"],
];

// Blog posts (example data)
$posts = [
    [
        "thumbnail" => "images/blog2.jpg",
        "category" => "Wild Life",
        "title" => "Lorem ipsum dolor sit amet consectetur.",
        "link" => "post.php",
        "body" => "Lorem ipsum dolor sit amet, consectetur adipisicing elit. Sunt possimus aperiam repudiandae...",
        "author" => "John Mills",
        "avatar" => "images/avatar3.jpg",
        "date" => "September 30, 2025 - 7:23"
    ],
    [
        "thumbnail" => "images/blog3.jpg",
        "category" => "Wild Life",
        "title" => "Excepturi quas dolores rerum minima placeat.",
        "link" => "post.php",
        "body" => "Sunt possimus aperiam repudiandae animi asperiores iure necessitatibus in eius omnis officia...",
        "author" => "Jane Smith",
        "avatar" => "images/avatar4.jpg",
        "date" => "September 30, 2025 - 8:15"
    ],
    // Add more posts...
];

// Categories
$categories = ["Art", "Wild Life", "Travel", "Science & Technology", "Food", "Music"];

// Footer sections
$footer = [
    "Categories" => ["Art", "Wild Life", "Travel", "Science & Technology", "Food", "Music"],
    "Support" => ["Online Support", "Call Numbers", "Emails", "Social Support", "Location"],
    "Blog" => ["Safety", "Repair", "Recent", "Popular", "Categories"],
    "Permalinks" => ["Home", "Blog", "About", "Services", "Contact"],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $siteTitle ?></title>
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
                <?php foreach($navItems as $item): ?>
                    <li><a href="<?= $item[1] ?>"><?= $item[0] ?></a></li>
                <?php endforeach; ?>
                <li class="nav__profile">
                    <div class="avatar">
                        <img src="images/avatar1.jpg" alt="Profile">
                    </div>
                    <ul>
                        <?php foreach($profileMenu as $p): ?>
                            <li><a href="<?= $p[1] ?>"><?= $p[0] ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </li>
            </ul>
        </div>
    </nav>

    <!-- ================= SEARCH ================= -->
    <section class="search__bar">
        <form action="search.php" method="get" class="container search__bar-container">
            <div>
                <input type="search" name="q" placeholder="Search">
            </div>
            <button type="submit" class="btn">Go</button>
        </form>
    </section>

    <!-- ================= POSTS ================= -->
    <section class="posts">
        <div class="container post__container">
            <?php foreach($posts as $post): ?>
            <article class="post">
                <div class="post__thumbnail">
                    <img src="<?= $post['thumbnail'] ?>" alt="Post Image">
                </div>
                <div class="post__info">
                    <a href="#" class="category__button"><?= $post['category'] ?></a>
                    <h3 class="post__title"><a href="<?= $post['link'] ?>"><?= $post['title'] ?></a></h3>
                    <p class="post__body"><?= $post['body'] ?></p>
                    <div class="post__author">
                        <div class="post__author-avatar">
                            <img src="<?= $post['avatar'] ?>" alt="Author">
                        </div>
                        <div class="post__author-info">
                            <h5>By: <?= $post['author'] ?></h5>
                            <small><?= $post['date'] ?></small>
                        </div>
                    </div>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- ================= CATEGORY BUTTONS ================= -->
    <section class="category__buttons">
        <div class="container category__buttons-container">
            <?php foreach($categories as $cat): ?>
                <a href="category.php?name=<?= urlencode($cat) ?>" class="category__button"><?= $cat ?></a>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- ================= FOOTER ================= -->
    <footer>
        <div class="container footer__container">
            <?php foreach($footer as $section => $links): ?>
            <article>
                <h4><?= $section ?></h4>
                <ul>
                    <?php foreach($links as $link): ?>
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
