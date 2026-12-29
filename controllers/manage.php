<?php
require __DIR__ . "/adminCommon.php";
$search = field("q");
$result = $admin->search($section, $search, $pid);
$parent = $pid ? $admin->getRow("perfumes", $pid) : null;
$title = $admin->sections[$section];
$view = "manage";
if ($isAjax) {
    require __DIR__ . "/../views/manageList.php";
    exit();
}
require __DIR__ . "/../views/manage.php";
