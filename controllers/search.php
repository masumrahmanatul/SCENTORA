<?php

require_once __DIR__ . "/adminCommon.php";
requirePost();

$value = field("q");
$title = $admin->sections[$section];
$result = $admin->search($section, $value, $pid);

require __DIR__ . "/../views/manageList.php";
