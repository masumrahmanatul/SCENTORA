<?php
require __DIR__ . "/common.php";
requireUser();
$name = field("fullName", $me["full_name"]);
$email = strtolower(field("email", $me["email"]));
$phone = field("phone", $me["phone"]);
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $error = validAccount($name, $email, $phone);
    $other = $users->findByEmail($email);
    if ($other && $other["id"] != $uid) {
        $error = "This email belongs to another account.";
    }
    if (!$error) {
        $users->edit($uid, $name, $email, $phone);
        if (isset($_COOKIE["scentora_email"])) {
            setcookie("scentora_email", $email, time()+604800, $folder . "/", "", false, true);
        }
        go("../Profile.php", "Profile updated.");
    }
    if ($isAjax) {
        problem($error);
    }
}
$title = "Edit profile";
$view = "editprofile";
require __DIR__ . "/../views/editprofile.php";
