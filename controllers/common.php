<?php
date_default_timezone_set("Asia/Dhaka");
session_name("SCENTORASESSID");
session_start();
header("Cache-Control: no-store");
header("X-Content-Type-Options: nosniff");
require_once __DIR__ . "/../models/User.php";
$users = new User($conn);
$folder = str_replace("\\", "/", dirname($_SERVER["SCRIPT_NAME"]));
if (basename($folder) == "controllers") {
    $folder = dirname($folder);
}
$base = rtrim($folder, "/") . "/controllers/";
$isPost = $_SERVER["REQUEST_METHOD"] == "POST";
$isAjax = ($_SERVER["HTTP_X_REQUESTED_WITH"] ?? "") == "XMLHttpRequest";
if (empty($_SESSION["token"])) {
    $_SESSION["token"] = bin2hex(random_bytes(32));
}
$token = $_SESSION["token"];
$error = "";
$message = "";

function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

function field($name, $default = "")
{
    global $isPost;
    $source = $isPost ? $_POST : $_GET;
    return isset($source[$name]) && is_string($source[$name]) ? trim($source[$name]) : $default;
}

function secret($name)
{
    return isset($_POST[$name]) && is_string($_POST[$name]) ? $_POST[$name] : "";
}

function choices($key)
{
    global $isPost;
    $list = $isPost ? ($_POST[$key] ?? []) : ($_GET[$key] ?? []);
    $values = [];
    if (is_array($list)) {
        foreach ($list as $value) {
            if (is_string($value) && $value !== "" && !in_array($value, $values, true)) {
                $values[] = $value;
            }
        }
    }
    return $values;
}

function cash($price)
{
    return "BDT " . number_format($price, round($price, 2) == (int)$price ? 0 : 2);
}

function csrf()
{
    global $token;
    echo '<input type="hidden" name="token" value="' . e($token) . '">';
}

function jsonReply($data, $code = 200)
{
    http_response_code($code);
    header("Content-Type: application/json; charset=utf-8");
    echo json_encode($data);
    exit();
}

function go($page, $message = "")
{
    global $base, $isAjax, $folder;
    if ($message !== "") {
        $_SESSION["notice"] = $message;
    }
    if (strpos($page, "../") === 0) {
        $location = rtrim($folder, "/") . "/" . substr($page, 3);
    } else {
        $location = $base . $page;
    }
    if ($isAjax) {
        jsonReply(["redirect" => $location]);
    }
    header("Location: " . $location, true, 303);
    exit();
}

function problem($message, $code = 422)
{
    global $isAjax, $base;
    if ($isAjax) {
        jsonReply(["error" => $message], $code);
    }
    http_response_code($code);
    require __DIR__ . "/../views/problem.php";
    exit();
}

function requirePost()
{
    global $isPost;
    if (!$isPost) {
        problem("Use the form on the previous page.", 405);
    }
}

function requireUser()
{
    global $me;
    if (!isset($_SESSION["id"]) || !$me) {
        go("../Auth.php", "Please log in to continue.");
    }
}

function requireAdmin()
{
    global $me;
    requireUser();
    if ($me["user_role"] !== "admin") {
        problem("An administrator account is required.", 403);
    }
}

require_once __DIR__ . "/validation.php";

function localOnly()
{
    if (!in_array($_SERVER["REMOTE_ADDR"], ["127.0.0.1","::1","::ffff:127.0.0.1"], true)) {
        problem("Open this page through localhost on the XAMPP computer.", 403);
    }
}

set_exception_handler(function ($ex) {
    global $conn;
    mysqli_rollback($conn);
    error_log($ex->getMessage());
    if ($ex->getCode() == 1062) {
        problem("That entry already exists. Choose another value.");
    }
    if ($ex->getCode() == 1451) {
        problem("This entry is still in use. Keep it for the linked records or hide it instead.");
    }
    problem("The operation could not be completed. Check the database using backend_check.php.", 500);
});

if ($isPost && empty($_POST) && empty($_FILES) && !empty($_SERVER["CONTENT_LENGTH"])) {
    problem("The submitted form is too large. Use a JPEG or PNG up to 2 MB.", 413);
}

if ($isPost && !hash_equals($token, secret("token"))) {
    problem("Your session changed. Reload the page and try again.", 403);
}

$me = null;
$uid = 0;
$wishes = [];
$cartCount = 0;
if (!defined("DATABASE_UPDATE")) {
    if (!$users->storeReady()) {
        go("../update.php");
    }
    if (isset($_SESSION["id"])) {
        $me = $users->findById($_SESSION["id"]);
        if ($me) {
            $uid = (int)$me["id"];
            $wishes = $users->wishlist($uid);
            $cartCount = $users->cartCount($uid);
        } else {
            unset($_SESSION["id"]);
        }
    }
}
