<?php
require __DIR__ . "/catalogue.php";
$selected = choices("items");
$collection = $perfumes->search();
$compare = [];
foreach (array_slice($selected, 0, 3) as $id) {
    if (isset($collection[$id])) {
        $entry = $collection[$id];
        $entry["Bottle"] = $perfumes->options($entry, "Bottle");
        $entry["Decant"] = $perfumes->options($entry, "Decant");
        $compare[] = $entry;
    }
}
$fields = ["brand" => "Brand","family" => "Family","gender" => "Gender","Top" => "Top notes",
    "Heart" => "Heart notes","Base" => "Base notes","longevity" => "Longevity","projection" => "Projection",
    "season" => "Season","occasion" => "Occasion","rating" => "Rating"];
$title = "Compare fragrances";
$view = "compare";
if ($isAjax) {
    require __DIR__ . "/../views/compareTable.php";
    exit();
}
require __DIR__ . "/../views/compare.php";
