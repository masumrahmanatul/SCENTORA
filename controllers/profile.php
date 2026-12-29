<?php
require __DIR__ . "/catalogue.php";
requireUser();
require_once __DIR__ . "/../models/Order.php";
$orderModel = new Order($conn);
$lastOrders = array_slice($orderModel->history($uid), 0, 3);
$notes = $users->savedNotes($uid);
$list = [];
$collection = $perfumes->search();
foreach ($wishes as $id) {
    if (isset($collection[$id])) {
        $item = $collection[$id];
        $options = $perfumes->options($item, "Bottle");
        $item["offer"] = $options[0] ?? ($item["sizes"][0] ?? null);
        $list[] = $item;
    }
}
$personalList = true;
$title = "My profile";
$view = "profile";
require __DIR__ . "/../views/profile.php";
