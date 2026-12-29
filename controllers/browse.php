<?php
require __DIR__ . "/catalogue.php";
$format = field("format") == "Decant" ? "Decant" : "Bottle";
$brands = array_column($perfumes->brands(), "name");
$groups = ["brand" => $brands,"family" => $families,"gender" => $genders,"season" => $seasons];
$filters = [];
foreach ($groups as $key => $options) {
    $filters[$key] = choices($key);
}
$search = field("q");
$sort = field("sort");
$min = field("min");
$max = field("max");
if (($min !== "" && (!is_numeric($min) || $min < 0)) || ($max !== "" && (!is_numeric($max) || $max < 0)) ||
    ($min !== "" && $max !== "" && $min > $max)) {
    problem("Check the minimum and maximum prices.");
}
$compareMode = true;
$list = $perfumes->filter($perfumes->search($search), $filters, $format, $min, $max, $sort);
$title = $format == "Bottle" ? "Shop perfumes" : "Shop decants";
$view = "browse";
if ($isAjax) {
    require __DIR__ . "/../views/results.php";
    exit();
}
require __DIR__ . "/../views/browse.php";
