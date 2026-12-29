<?php

require_once __DIR__ . "/adminCommon.php";

$admins = $users->getAdmins();

$title = "Administrators";
$view = "admins";
require __DIR__ . "/../views/admins.php";
