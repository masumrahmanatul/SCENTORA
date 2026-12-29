<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <base href="<?=e($base)?>">
    <title><?=e($title)?> · SCENTORA</title>
    <link rel="stylesheet" href="../css/style.css?v=6">
    <script src="../js/ajax.js?v=6" defer></script>
    <script src="../js/shop.js?v=6" defer></script>
</head>
<body>
<?php if (!defined("DATABASE_UPDATE")) { ?>
<header class="site">
    <div class="wrap head">
        <a class="logo" href="home.php">SCENTORA</a>
        <nav class="links" aria-label="Main menu" id="menu">
            <?php
            $menu = ["browse.php"=>"Shop","browse.php?format=Decant"=>"Decants","suggest.php"=>"By notes","quiz.php"=>"Scent quiz","feed.php"=>"Fragrance feed","compare.php"=>"Compare"];
            foreach ($menu as $path => $text) {
                $current = $view . ".php" == $path;
                if ($view == "browse" && $format == "Decant") {
                    $current = $path == "browse.php?format=Decant";
                }
            ?>
            <a href="<?=e($path)?>" class="<?=$current ? 'current' : ''?>"><?=e($text)?></a>
            <?php } ?>
        </nav>
        <div class="head-actions">
            <?php if ($me && $me["user_role"] == "admin") { ?><a href="dashboard.php" class="staff-link">Admin</a><?php } ?>
            <a href="<?=$uid ? '../Profile.php' : '../Auth.php'?>"><?=$uid ? 'Profile' : 'Log in'?></a>
            <a href="cart.php" class="bag">Cart <span id="cartCount"><?=$cartCount?></span></a>
            <button id="toggleMenu" type="button" class="plain" aria-controls="menu" aria-expanded="false">Menu</button>
        </div>
    </div>
</header>
<?php } ?>
<main class="<?=$view == 'home' ? 'home' : 'wrap inside'?>">
    <?php if (!empty($_SESSION["notice"])) {
        $message = $_SESSION["notice"];
        unset($_SESSION["notice"]);
    } ?>
    <?php if ($message) { ?><p class="notice" role="status"><?=e($message)?></p><?php } ?>
    <?php if ($error) { ?><p class="notice error" role="alert"><?=e($error)?></p><?php } ?>
    <?php if ($view != "home" && !defined("DATABASE_UPDATE")) { ?>
    <div class="crumb"><a id="backLink" href="home.php">← Back</a> / <a href="home.php">Home</a> / <?php if ($view == "detail" || $view == "compare") { ?><a href="browse.php">Shop</a> / <?php } ?><?=e($title)?></div>
    <?php } ?>
