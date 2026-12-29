<?php
require __DIR__ . "/catalogue.php";
require_once __DIR__ . "/../models/Article.php";
$journal = new Article($conn);
$stories = array_slice($journal->published(), 0, 3);
$list = array_slice($perfumes->filter($perfumes->search(), [], "Bottle", "", "", "rating"), 0, 4);
$title = "Perfume discovery";
$view = "home";
require __DIR__ . "/../views/home.php";
