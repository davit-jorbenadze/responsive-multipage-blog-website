<?php
// ----------------- CONFIG DATA -----------------
$siteTitle = "Responsive Multipage Blog Website";
$logoText  = "EGATOR";

// Navigation Menu
$menuItems = [
    "Blog" => "blog.php",
    "About" => "about.php",
    "Services" => "services.php",
    "Contact" => "contact.php",
    "Signin" => "signin.php"
];

// Blog Posts
$posts = [
    [
        "thumbnail" => "./images/blog2.jpg",
        "category"  => "Wild Life",
        "title"     => "Lorem ipsum dolor sit, amet consectetur adipisicing elit. Excepturi, quas.",
        "link"      => "post.php",
        "excerpt"   => "Lorem ipsum dolor sit amet, consectetur adipisicing elit. Sunt possimus aperiam repudiandae animi asperiores iure necessitatibus.",
        "authorImg" => "./images/avatar3.jpg",
        "author"    => "John Mills",
        "date"      => "September 30, 2025 - 7:23"
    ],
    [
        "thumbnail" => "./images/blog3.jpg",
        "category"  => "Wild Life",
        "title"     => "Another Sample Blog Post",
        "link"      => "post.php",
        "excerpt"   => "Possimus aperiam repudiandae animi asperiores iure necessitatibus in eius omnis officia.",
        "authorImg" => "./images/avatar4.jpg",
        "author"    => "Jane Doe",
        "date"      => "September 28, 2025 - 6:15"
    ],
    // ➡️ Add more posts here as needed
];

// Categories
$categories = ["Art", "Wild Life", "Travel", "Science & Technology", "Food", "Music"];

// Footer sections
$footerLinks = [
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
    <title><?= $siteTitle ?></title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.2.0/css/line.css">
    <link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@300..700&family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
</head>
<body>
    <!-- NAVIGATION -->
    <nav>
        <div class="container nav__container">
            <a href="index.php" class="nav__logo"><?= $logoText ?></a>
            <ul class="nav__items">
                <?php foreach ($menuItems as $name => $url): ?>
                    <li><a href="<?= $url ?>"><?= $name ?></a></li>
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

    <!-- HEADER -->
    <header class="categoty__title">
        <h2>Category Title</h2>
    </header>

    <!-- POSTS -->
    <section class="posts">
        <div class="container post__container">
            <?php foreach ($posts as $post): ?>
                <article class="post">
                    <div class="post__thumbnail">
                        <img src="<?= $post['thumbnail'] ?>" alt="">
                    </div>
                    <div class="post__info">
                        <a href="category-post.php" class="category__button"><?= $post['category'] ?></a>
                        <h3 class="post__title"><a href="<?= $post['link'] ?>"><?= $post['title'] ?></a></h3>
                        <p class="post__body"><?= $post['excerpt'] ?></p>
                        <div class="post__author">
                            <div class="post__author-avatar">
                                <img src="<?= $post['authorImg'] ?>" alt="">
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

    <!-- CATEGORY BUTTONS -->
    <section class="category__buttons">
        <div class="container category__buttons-container">
            <?php foreach ($categories as $cat): ?>
                <a href="category.php?name=<?= urlencode($cat) ?>" class="category__button"><?= $cat ?></a>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- FOOTER -->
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
            <small>Copyright &copy; <?= $logoText ?></small>
        </div>
    </footer>

    <script src="./main.js"></script>
</body>
</html>
