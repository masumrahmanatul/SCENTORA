<?php
define("DATABASE_UPDATE", true);
require __DIR__ . "/controllers/common.php";
localOnly();
require __DIR__ . "/controllers/checkFiles.php";
require_once __DIR__ . "/models/Upgrade.php";
$upgrade = new Upgrade($conn);
$error = $upgrade->checkUsers();
$ready = false;
$admin = null;
$name = field("fullName");
$email = strtolower(field("email"));
$phone = field("phone");
if ($error == "") {
    $ready = $upgrade->ready();
    $admin = $users->firstAdmin();
}
if ($issues) {
    $error = implode(" ", $issues);
}
$blocked = $error != "";
if ($isPost && !$ready && !$blocked) {
    if (!$admin) {
        $error = validAccount($name, $email, $phone);
        if (!$error) {
            $error = validPassword(secret("password"), secret("confirmPassword"));
        }
        if (!$error && $users->findByEmail($email)) {
            $error = "This email already belongs to a customer. Use a different email for the admin account.";
        }
    }
    if (!$error) {
        try {
            $error = $upgrade->install($name, $email, $phone, secret("password"));
            if (!$error) {
                unset($_SESSION["id"]);
                go("../backend_check.php", "Update complete. Your existing accounts are still available.");
            }
        } catch (Exception $ex) {
            mysqli_rollback($conn);
            $error = "Update stopped. MySQL reported: " . $ex->getMessage();
        }
    }
}
$title = "Update SCENTORA";
$view = "update";
require __DIR__ . "/views/update.php";
