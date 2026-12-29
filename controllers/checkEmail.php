<?php
require __DIR__ . "/common.php";
requirePost();
$email = strtolower(field("email"));
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    jsonReply(["message" => "Enter a valid email."]);
}
jsonReply(["message" => $users->findByEmail($email) ? "Already registered. Try logging in." : "Email available."]);
