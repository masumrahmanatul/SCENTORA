<?php

require_once __DIR__ . "/common.php";

if ($me) {
    go("../Profile.php");
}

$name = "";
$email = "";
$phone = "";

$nameError = "";
$emailError = "";
$phoneError = "";
$passwordError = "";
$confirmError = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = field("fullName");
    $email = strtolower(field("email"));
    $phone = field("phone");
    $password = secret("password");
    $confirmPassword = secret("confirmPassword");

    $nameError = validName($name);
    $emailError = validEmail($email);
    $phoneError = validPhone($phone);
    $passwordError = passwordError($password);

    if ($password !== $confirmPassword) {
        $confirmError = "The passwords do not match.";
    }

    if ($nameError == "" && $emailError == "" && $phoneError == "" &&
        $passwordError == "" && $confirmError == "") {

        if ($users->findByEmail($email)) {
            $emailError = "This email already has an account. Please log in.";
        } else {
            $users->register($name, $email, $phone, $password);
            $_SESSION["newEmail"] = $email;
            go("../Auth.php", "Account created successfully. You can now log in.");
        }
    }
}

$title = "Create account";
$view = "registration";
require __DIR__ . "/../views/registration.php";
