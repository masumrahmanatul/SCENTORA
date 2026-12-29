<?php
require __DIR__ . "/adminCommon.php";
requirePost();
$id = (int)field("id");
if (!$admin->remove($section, $id, (int)field("user"))) {
    problem("The item could not be removed.");
}
if ($isAjax) {
    jsonReply(["message"=>"Entry deleted.", "refresh"=>"adminFilter"]);
}
go($back, "Entry deleted.");
