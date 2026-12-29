<?php
require_once __DIR__ . "/common.php";
require_once __DIR__ . "/../models/Perfume.php";
$perfumes = new Perfume($conn);
$families = ["Floral","Woody","Citrus","Oriental","Gourmand","Aquatic"];
$seasons = ["Summer","Monsoon","Winter"];
$occasions = ["Daily","Office","Evening","Party"];
$strengths = ["Light","Moderate","Strong"];
$genders = ["Men","Women","Unisex"];
