<?php
require __DIR__ . "/common.php";
require_once __DIR__ . "/../models/Article.php";
$journal = new Article($conn);
$category = (int)field("category");
$categories = $journal->categories();
$stories = $journal->published($category);
$title = "Fragrance feed";
$view = "feed";
if ($isAjax) {
    require __DIR__ . "/../views/stories.php";
    exit();
}
require __DIR__ . "/../views/feed.php";
