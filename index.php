<?php
// ================= Dynamic Data =================

// Site settings
$site_title = "Responsive Multipage Blog Website";
$brand_name = "EGATOR";

// Navigation links
$nav_items = [
    ["title" => "Blog", "url" => "blog.php"],
    ["title" => "About", "url" => "about.php"],
    ["title" => "Services", "url" => "services.php"],
    ["title" => "Contact", "url" => "contact.php"],
    ["title" => "Signin", "url" => "signin.php"]
];

// Featured post
$featured = [
    "image" => "./images/blog1.jpg",
    "category" => "Wild Life",
    "title" => "Lorem ipsum, dolor sit amet consectetur adipisicing elit. Nesciunt!",
    "url" => "post.php",
    "body" => "Lorem ipsum dolor sit amet consectetur, adipisicing elit. Eum odio dolor eaque...",
    "author" => "Jane Doe",
    "author_img" => "./images/avatar2.jpg",
    "date" => "September 30, 2025 - 6:49"
];

// Blog posts
$posts = [
    [
        "image" => "./images/blog2.jpg",
        "category" => "Wild Life",
        "title" => "Lorem ipsum dolor sit amet consectetur.",
        "url" => "post.php",
        "body" => "Lorem ipsum dolor sit amet, consectetur adipisicing elit...",
        "author" => "John Mills",
        "author_img" => "./images/avatar3.jpg",
        "date" => "September 30, 2025 - 7:23"
    ],
    [
        "image" => "./images/blog3.jpg",
        "category" => "Wild Life",
        "title" => "Another sample blog post title.",
        "url" => "post.php",
        "body" => "Lorem ipsum dolor sit amet, consectetur adipisicing elit...",
        "author" => "John Mills",
        "author_img" => "./images/avatar4.jpg",
        "date" => "September 30, 2025 - 7:23"
    ],
    // ... add more posts as needed
];

// Categories
$categories = ["Art", "Wild Life", "Travel", "Science & Technology", "Food", "Music"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $site_title ?></title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.2.0/css/line.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@300..700&family=Montserrat:wght@100..900&display=swap" rel="stylesheet">
</head>
<body>

    <!-- Navigation -->
    <nav>
        <div class="container nav__container">
            <a href="index.php" class="nav__logo"><?= $brand_name ?></a>
            <ul class="nav__items">
                <?php foreach($nav_items as $item): ?>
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
        </div>
    </nav>

    <!-- Featured Post -->
    <section class="featured">
        <div class="container featured__container">
            <div class="post__thumbnail">
                <img src="<?= $featured['image'] ?>">
            </div>
            <div class="post__info">
                <a href="category-post.php" class="category__button"><?= $featured['category'] ?></a>
                <h2 class="post__title"><a href="<?= $featured['url'] ?>"><?= $featured['title'] ?></a></h2>
                <p class="post__body"><?= $featured['body'] ?></p>
                <div class="post__author">
                    <div class="post__author-avatar">
                        <img src="<?= $featured['author_img'] ?>">
                    </div>
                    <div class="post__author-info">
                        <h5>By: <?= $featured['author'] ?></h5>
                        <small><?= $featured['date'] ?></small>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Blog Posts -->
    <section class="posts">
        <div class="container post__container">
            <?php foreach($posts as $post): ?>
                <article class="post">
                    <div class="post__thumbnail">
                        <img src="<?= $post['image'] ?>">
                    </div>
                    <div class="post__info">
                        <a href="category-post.php" class="category__button"><?= $post['category'] ?></a>
                        <h3 class="post__title"><a href="<?= $post['url'] ?>"><?= $post['title'] ?></a></h3>
                        <p class="post__body"><?= $post['body'] ?></p>
                        <div class="post__author">
                            <div class="post__author-avatar">
                                <img src="<?= $post['author_img'] ?>">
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

    <!-- Categories -->
    <section class="category__buttons">
        <div class="container category__buttons-container">
            <?php foreach($categories as $cat): ?>
                <a href="category.php?name=<?= urlencode($cat) ?>" class="category__button"><?= $cat ?></a>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="footer__copyright">
            <small>Copyright &copy; <?= $brand_name ?></small>
        </div>
    </footer>

    <script src="./main.js"></script>
</body>
</html>
