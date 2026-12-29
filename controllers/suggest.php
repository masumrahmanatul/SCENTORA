<?php
require __DIR__ . "/catalogue.php";
$notes = $perfumes->allNotes();
$chosen = choices("notes");
if (!$isPost && !isset($_GET["match"]) && $uid) {
    $chosen = array_column($users->savedNotes($uid), "id");
}
$chosen = array_values(array_intersect(array_column($notes, "id"), $chosen));
$list = $chosen ? $perfumes->recommendations($chosen, []) : [];
$title = "Find by notes";
$view = "suggest";
if ($isAjax) {
    require __DIR__ . "/../views/matches.php";
    exit();
}
require __DIR__ . "/../views/suggest.php";
