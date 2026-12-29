<?php
require __DIR__ . "/common.php";
requireUser();
require_once __DIR__ . "/../models/Order.php";
$orderModel = new Order($conn);
$staff = field("staff") == "1";
if ($staff) {
    requireAdmin();
    require_once __DIR__ . "/../models/Admin.php";
    $admin = new Admin($conn);
    $sections = $admin->sections;
}
$search = field("q");
$status = field("status");
$show = (int)field("show");
$orders = $orderModel->history($staff ? 0 : $uid, $status, $search);
$next = $orderModel->next;
$lines = [];
foreach ($orders as $order) {
    $lines[$order["id"]] = $orderModel->lines($order["id"]);
}

$title = $staff ? "Manage orders" : "My orders";
$view = "orders";
if ($isAjax) {
    require __DIR__ . "/../views/orderList.php";
    exit();
}
require __DIR__ . "/../views/orders.php";
