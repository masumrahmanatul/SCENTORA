<?php
require __DIR__ . "/common.php";
requireUser();
require_once __DIR__ . "/../models/Cart.php";
$cart = new Cart($conn);
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $action = field("action");
    $size = (int)field("size");
    $quantity = field("quantity", "1");
    if (!in_array($action, ["add","set","remove"]) || !$size || !ctype_digit($quantity)) {
        problem("Choose the size and a whole quantity.");
    }
    $error = $cart->change($uid, $size, (int)$quantity, $action);
    if ($error) {
        problem($error);
    }
    if (!$isAjax) {
        go("cart.php", "Your cart is updated.");
    }
}
$items = $cart->items($uid);
$summary = $cart->summary($items);
$cartCount = $summary["count"];
$title = "Shopping cart";
$view = "cart";
if ($isAjax) {
    if ($isPost && $action == "add") {
        jsonReply(["message" => "Added to your cart.", "count" => $cartCount, "cart" => true]);
    }
    require __DIR__ . "/../views/cartLines.php";
    exit();
}
require __DIR__ . "/../views/cart.php";
