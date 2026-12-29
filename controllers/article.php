<?php
require __DIR__ . "/common.php";
require_once __DIR__ . "/../models/Article.php";
$journal = new Article($conn);
$id = (int)field("id");
$story = $id > 0 ? ($journal->published(0, $id)[0] ?? null) : null;
if (!$story) {
    problem("This story isn’t available.", 404);
}
$title = $story["title"];
$view = "article";
require __DIR__ . "/../views/article.php";
