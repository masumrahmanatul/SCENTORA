<?php

require_once __DIR__ . "/adminCommon.php";

$id = (int)field("id");
$target = $users->findById($id);
$error = "";

if (!$target || $target["user_role"] != "admin" || $id == $uid) {
    problem("Select an admin account that needs a password reset.", 404);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $password = secret("password");
    $confirmPassword = secret("confirmPassword");
    $error = validPassword($password, $confirmPassword);

    if ($error == "") {
        if (!$users->login($me["email"], secret("currentPassword"))) {
            $error = "Check your own admin password.";
        } else if ($users->resetAdminPassword($id, $password)) {
            go("admins.php", "Password reset. The admin can now log in with the new password.");
        } else {
            $error = "Choose a different password and check that this account still needs a reset.";
        }
    }
}

$title = "Reset admin password";
$view = "resetAdmin";
require __DIR__ . "/../views/resetAdmin.php";
