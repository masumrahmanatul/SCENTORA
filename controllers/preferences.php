<?php
require __DIR__ . "/catalogue.php";
requirePost();
requireUser();
$selected = array_intersect(array_column($perfumes->allNotes(), "id"), choices("notes"));
$users->saveNotes($uid, $selected);
$message = count($selected) ? "Your favourite notes are saved." : "Saved notes cleared.";
if ($isAjax) {
    jsonReply(["message" => $message]);
}
go("../Profile.php", $message);
