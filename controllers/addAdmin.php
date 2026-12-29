<?php

require_once __DIR__ . "/adminCommon.php";

$name = "";
$email = "";
$phone = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = field("fullName");
    $email = strtolower(field("email"));
    $phone = field("phone");
    $password = secret("password");
    $confirmPassword = secret("confirmPassword");

    $error = validAccount($name, $email, $phone);

    if ($error == "") {
        $error = validPassword($password, $confirmPassword);
    }

    if ($error == "") {
        if (!$users->login($me["email"], secret("currentPassword"))) {
            $error = "Check your own admin password.";
        } else if ($users->findByEmail($email)) {
            $error = "This email already has an account. Use a different email.";
        } else {
            $users->addAdmin($name, $email, $phone, $password);
            go("admins.php", "Admin added. They can log in with their new email and password.");
        }
    }
}

$title = "Add Admin";
$view = "addAdmin";
require __DIR__ . "/../views/addAdmin.php";
