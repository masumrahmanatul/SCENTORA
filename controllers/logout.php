<?php
require __DIR__ . "/common.php";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $_SESSION = [];
    setcookie(session_name(), "", time()-3600, "/");
    session_destroy();
    go("../Auth.php?loggedout=1");
}
requireUser();
$title = "Log out";
$view = "logout";
require __DIR__ . "/../views/logout.php";
