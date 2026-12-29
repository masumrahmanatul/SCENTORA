<?php
require __DIR__ . "/common.php";
requireAdmin();
requirePost();
require_once __DIR__ . "/../models/Order.php";
$orderModel = new Order($conn);
$id = (int)field("id");
if (!$orderModel->setStatus($id, field("next"))) {
    problem("This order changed. Refresh the orders list before trying again.");
}
if ($isAjax) {
    jsonReply(["message" => "Order SC-" . $id . " updated.", "refresh" => "orderFilter"]);
}
go("orders.php?staff=1&show=" . $id, "Order updated.");
