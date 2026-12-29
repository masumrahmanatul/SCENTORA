<?php
require __DIR__ . "/catalogue.php";
require_once __DIR__ . "/../models/Review.php";
$reviews = new Review($conn);
$pid = (int)field("id");
$product = $perfumes->find($pid);
if (!$product) {
    problem("This perfume is no longer listed.", 404);
}
$formats = array_column($product["sizes"], "format");
$selected = null;
foreach ($product["sizes"] as $size) {
    if ($size["id"] == field("size") || !$selected || (!$selected["stock_qty"] && $size["stock_qty"])) {
        $selected = $size;
        if ($size["id"] == field("size")) {
            break;
        }
    }
}
$comments = $reviews->forPerfume($pid);
$myReview = [];
foreach ($comments as $comment) {
    if ($comment["user_id"] == $uid) {
        $myReview = $comment;
    }
}
$title = $product["name"];
$view = "detail";
require __DIR__ . "/../views/detail.php";
