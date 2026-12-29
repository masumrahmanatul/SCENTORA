<?php
require __DIR__ . "/common.php";
requireUser();
require_once __DIR__ . "/../models/Cart.php";
$cart = new Cart($conn);
$items = $cart->items($uid);
$summary = $cart->summary($items);
if (!$summary["available"]) {
    go("cart.php", "Review your cart before checkout.");
}
$name = field("fullName", $me["full_name"]);
$phone = field("phone", $me["phone"]);
$address = field("address");
$methods = ["Cash on delivery","bKash (demo)","Card (demo)"];
$payment = field("payment", $methods[0]);
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (strlen($name) < 3 || strlen($name) > 100 || !preg_match("/^01[3-9][0-9]{8}$/", $phone)) {
        $error = "Enter a recipient name and a valid 11-digit mobile number.";
    } elseif (strlen($address) < 10 || strlen($address) > 255) {
        $error = "Enter the complete house, street, area and town.";
    } elseif (!in_array($payment, $methods, true)) {
        $error = "Select a payment method.";
    } else {
        $id = $cart->placeOrder($uid, $name, $phone, $address, $payment, field("version"));
        if (!$id) {
            go("cart.php", "Your cart, prices or stock changed. Check your items and try again.");
        }
        go("orders.php?show=" . $id, "Order SC-" . $id . " placed successfully.");
    }
}
$title = "Checkout";
$view = "checkout";
require __DIR__ . "/../views/checkout.php";
