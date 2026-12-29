<?php
require_once __DIR__ . "/catalogue.php";
requireAdmin();
require_once __DIR__ . "/../models/Admin.php";
$admin = new Admin($conn);
$sections = $admin->sections;
$section = field("section", "perfumes");
if (!isset($admin->sections[$section])) {
    problem("Unknown admin section.", 404);
}
$pid = $section == "sizes" ? (int)field("perfume") : 0;
$back = "manage.php?section=" . $section;
if ($pid) {
    $back .= "&perfume=" . $pid;
}
