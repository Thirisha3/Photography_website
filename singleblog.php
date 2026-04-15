<?php


$blogs = [
    'wedding-photography-tips' => 'blogs/blog1.php',
    'madurai-candid-photography' => 'blogs/blog2.php',
];


$slug = $_GET['slug'] ?? '';


if (!empty($slug) && array_key_exists($slug, $blogs)) {

    $blogPath = $blogs[$slug];

    if (file_exists($blogPath)) {
        include $blogPath;
    } else {
        echo "<div class='container py-5 text-center'><h2>Blog File Missing</h2></div>";
    }
} else {
    echo "<div class='container py-5 text-center'><h2>Blog Not Found</h2></div>";
}
