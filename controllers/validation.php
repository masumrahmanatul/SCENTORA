<?php

function validName($name)
{
    if (strlen(str_replace(" ", "", $name)) < 3 || strlen($name) > 100 || !preg_match("/^[A-Za-z ]+$/", $name)) {
        return "Use at least three letters for the name. Enter English letters and spaces only.";
    }
    return "";
}

function validEmail($email)
{
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) {
        return "Enter a valid email address.";
    }
    return "";
}

function validPhone($phone)
{
    if (!preg_match("/^01[3-9][0-9]{8}$/", $phone)) {
        return "Use an 11-digit mobile number starting with 013 to 019.";
    }
    return "";
}

function validAccount($name, $email, $phone)
{
    $error = validName($name);
    if ($error == "") {
        $error = validEmail($email);
    }
    if ($error == "") {
        $error = validPhone($phone);
    }
    return $error;
}

function passwordError($password)
{
    if (strpos($password, chr(0)) !== false || strlen($password) < 8 || strlen($password) > 72 || !preg_match("/[A-Z]/", $password) || !preg_match("/[0-9]/", $password)) {
        return "Use 8 to 72 characters including a capital letter and a digit.";
    }
    return "";
}

function validPassword($password, $confirm)
{
    $error = passwordError($password);
    if ($error != "") {
        return $error;
    }
    if ($password !== $confirm) {
        return "The passwords do not match.";
    }
    return "";
}
