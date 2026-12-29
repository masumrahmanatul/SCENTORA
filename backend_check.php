<?php
define("DATABASE_UPDATE", true);
require __DIR__ . "/controllers/common.php";
localOnly();
require __DIR__ . "/controllers/checkFiles.php";
require_once __DIR__ . "/models/Upgrade.php";
$upgrade = new Upgrade($conn);
$tables = $upgrade->tableNames();
$ready = !$upgrade->checkUsers() && $upgrade->ready();
$counts = [];
foreach ($upgrade->tables as $table) {
    $counts[$table] = in_array($table, $tables) ? $upgrade->countRecords($table) : "Missing";
}
$links = $upgrade->countLinks();
$tableCount = count(array_intersect($tables, $upgrade->tables));
if (!is_writable(__DIR__ . "/images/uploads")) {
    $issues[] = "Image upload folder is not writable.";
}
if ($ready) {
    foreach ($upgrade->perfumeImages() as $image) {
        if (!is_file(__DIR__ . "/" . $image["image_path"])) {
            $issues[] = "Missing " . $image["image_path"];
        }
    }
}
$title = "Database check";
$view = "check";
require __DIR__ . "/views/check.php";
