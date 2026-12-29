<?php
require __DIR__ . "/catalogue.php";
requireUser();
requirePost();
$pid = (int)field("id");
$save = field("save") === "1";
if ($save && !$perfumes->find($pid)) {
    problem("This item is no longer available.");
}
$users->changeWishlist($uid, $pid, $save);
$message = $save ? "Added to your wishlist." : "Removed from your wishlist.";
if ($isAjax) {
    jsonReply(["saved" => $save, "message" => $message, "id" => $pid]);
}
go("../Profile.php#wishlist", $message);
