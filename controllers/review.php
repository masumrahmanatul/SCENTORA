<?php
require __DIR__ . "/catalogue.php";
require_once __DIR__ . "/../models/Review.php";
requireUser();
requirePost();
$reviews = new Review($conn);
$pid = (int)field("id");
if (!$perfumes->find($pid)) {
    problem("This perfume is no longer available.");
}
if (field("action") == "remove") {
    $reviews->remove($uid, $pid);
    $message = "Review removed.";
} else {
    $comment = field("comment");
    $rating = field("rating");
    if (!preg_match("/^[1-5]$/", $rating) || $comment === "" || strlen($comment) > 3000) {
        problem("Choose a rating and enter a short review.");
    }
    $reviews->save($uid, $pid, $rating, $comment);
    $message = "Your review is saved.";
}
if ($isAjax) {
    $comments = $reviews->forPerfume($pid);
    $product = $perfumes->find($pid);
    $myReview = [];
    foreach ($comments as $comment) {
        if ($comment["user_id"] == $uid) {
            $myReview = $comment;
        }
    }
    require __DIR__ . "/../views/reviews.php";
    exit();
}
go("detail.php?id=" . $pid . "#reviews", $message);
