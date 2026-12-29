<?php
require __DIR__ . "/common.php";
requireUser();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $account = $users->findByEmail($me["email"]);
    if (!password_verify(secret("currentPassword"), $account["password"])) {
        $error = "Check your current password.";
    } elseif (secret("currentPassword") === secret("password")) {
        $error = "Choose a different password.";
    } else {
        $error = validPassword(secret("password"), secret("confirmPassword"));
    }
    if (!$error) {
        $users->changePassword($uid, secret("password"));
        session_regenerate_id(true);
        $_SESSION["token"] = bin2hex(random_bytes(32));
        go("../Profile.php", "Password changed.");
    }
}
$title = "Change password";
$view = "changepass";
require __DIR__ . "/../views/changepass.php";
