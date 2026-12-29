<?php
if (!defined("DATABASE_UPDATE")) {
    http_response_code(404);
    exit();
}

$issues = [];
$checked = 0;
$root = dirname(__DIR__);
if (function_exists("token_get_all") && defined("TOKEN_PARSE")) {
    foreach (["", "controllers/", "models/", "views/"] as $path) {
        foreach (glob($root . "/" . $path . "*.php") as $script) {
            try {
                token_get_all(file_get_contents($script), TOKEN_PARSE);
                $checked++;
            } catch (Throwable $ex) {
                $issues[] = $path . basename($script) . " at line " . $ex->getLine() . " - " . $ex->getMessage();
            }
        }
    }
}
foreach (["images/banner.png","images/feed.png","css/style.css","js/ajax.js","js/shop.js",
          "database/scentora.sql","database/catalogue.sql","images/uploads"] as $path) {
    if (!file_exists($root . "/" . $path)) {
        $issues[] = "Missing " . $path;
    }
}
if (!function_exists("mysqli_stmt_get_result")) {
    $issues[] = "Enable the MySQL native driver in XAMPP.";
}
