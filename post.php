<?php
$pageTitle = "Single Post | Blog Website";
include "header.php";

// Example post data (later can come from DB)
$post = [
    "title"   => "Lorem ipsum dolor sit amet consectetur adipisicing elit. Voluptate, autem!",
    "author"  => "Jane Doe",
    "date"    => "October 1, 2025 - 7:05",
    "avatar"  => "./images/avatar2.jpg",
    "image"   => "./images/blog33.jpg",
    "content" => [
        "Lorem ipsum dolor, sit amet consectetur adipisicing elit. Doloribus quis praesentium sed soluta amet eveniet nulla architecto quam libero rerum unde, id voluptatibus fugiat?",
        "Amet reprehenderit iure numquam. Veritatis odit doloribus praesentium optio accusamus ratione sed eos hic ut debitis!",
        "Lorem ipsum dolor sit amet, consectetur adipisicing elit. Fuga deserunt adipisci labore maxime aliquam cum!",
        "Accusantium, doloremque. Officia neque voluptatem vel illum? Fugiat, eos, numquam."
    ]
];
?>

<section class="singlepost">
    <div class="container singlepost__container">
        <h2><?= $post["title"] ?></h2>
        
        <div class="post__author">
            <div class="post__author-avatar">
                <img src="<?= $post["avatar"] ?>" alt="author">
            </div>
            <div class="post__author-info">
                <h5>By: <?= $post["author"] ?></h5>
                <small><?= $post["date"] ?></small>
            </div>
        </div>

        <div class="singlepost__thumbnail">
            <img src="<?= $post["image"] ?>" alt="post image">
        </div>

        <?php foreach ($post["content"] as $paragraph): ?>
            <p><?= $paragraph ?></p>
        <?php endforeach; ?>
    </div>
</section>

<?php include "footer.php"; ?>
