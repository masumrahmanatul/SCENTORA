<?php

require_once __DIR__ . "/common.php";

if ($me) {
    go("../Profile.php");
}

$email = "";
$password = "";
$error = "";

if (isset($_SESSION["newEmail"])) {
    $email = $_SESSION["newEmail"];
    unset($_SESSION["newEmail"]);
} else if (isset($_COOKIE["scentora_email"]) && is_string($_COOKIE["scentora_email"])) {
    $email = $_COOKIE["scentora_email"];
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = strtolower(field("loginEmail"));
    $password = secret("loginPassword");

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === "") {
        $error = "Enter your email and password.";
    } else {
        $row = $users->login($email, $password);

        if ($row) {
            session_regenerate_id(true);
            $_SESSION["id"] = $row["id"];
            $_SESSION["token"] = bin2hex(random_bytes(32));

            if (isset($_POST["remember"])) {
                setcookie("scentora_email", $email, time() + 604800, $folder . "/", "", false, true);
            } else {
                setcookie("scentora_email", "", time() - 3600, $folder . "/", "", false, true);
            }

            if ($row["user_role"] == "admin") {
                go("dashboard.php");
            }

            go("../Profile.php");
        } else {
            $error = "Email or password is incorrect.";
        }
    }
} else if (isset($_GET["loggedout"])) {
    $message = "You have been logged out successfully.";
}

$title = "Log in";
$view = "login";
require __DIR__ . "/../views/login.php";
