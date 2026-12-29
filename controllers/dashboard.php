<?php
require __DIR__ . "/adminCommon.php";
require_once __DIR__ . "/../models/Order.php";
$totals = $admin->totals();
$orderModel = new Order($conn);
$recent = array_slice($orderModel->history(0), 0, 5);
$low = $admin->lowStock();
$title = "Admin dashboard";
$view = "dashboard";
require __DIR__ . "/../views/dashboard.php";
