<?php require __DIR__ . "/header.php"; ?>

<section class="product-detail">
    <div class="product-photo">
        <img src="../<?=e($product["image_path"])?>" alt="<?=e($title)?>">
        <?php require __DIR__ . "/wishButton.php"; ?>
    </div>
    <div class="stack">
        <p class="kicker"><?=e($product["brand"])?></p>
        <h1><?=e($product["name"])?></h1>
        <div class="row tags">
            <span><?=e($product["family"])?></span><span><?=e($product["gender"])?></span>
            <a class="under" href="detail.php?id=<?=$pid?>#reviews" id="ratingSummary"><?=$product["rating"] ? "★ " . e($product["rating"]) . " · " . $product["review_count"] . " reviews" : "Write a review"?></a>
        </div>
        <p><?=e($product["description"])?></p>
        <?php if ($selected) { ?>
        <form method="post" action="cart.php" data-ajax="json" id="buy" class="stack">
            <?php csrf(); ?>
            <input type="hidden" name="action" value="add">
            <?php foreach (["Bottle","Decant"] as $kind) {
                if (!in_array($kind, $formats)) { continue; }
            ?>
            <fieldset><legend><?=$kind == "Bottle" ? "Full bottle" : "Decant"?></legend>
                <div class="row picks">
                <?php foreach ($product["sizes"] as $size) {
                    if ($size["format"] != $kind) { continue; }
                ?>
                <label>
                    <input type="radio" name="size" value="<?=$size["id"]?>" data-price="<?=$size["price"]?>" data-stock="<?=$size["stock_qty"]?>" <?=$selected["id"] == $size["id"] ? "checked" : ""?>>
                    <span><?=$size["volume_ml"]?> ml · <?=cash($size["price"])?><?=$size["stock_qty"] ? "" : " · Sold out"?></span>
                </label>
                <?php } ?>
                </div>
            </fieldset>
            <?php } ?>
            <div class="row"><strong id="price"><?=cash($selected["price"])?></strong><small id="stock"><?=$selected["stock_qty"]?> in stock</small></div>
            <div class="row">
                <input type="number" name="quantity" min="1" max="999" value="1" class="qty" aria-label="Quantity" required>
                <button id="buyButton"><?=$me ? "Add to cart" : "Log in to add to cart"?></button>
                <a href="compare.php?items[]=<?=$pid?>" class="under">Compare</a>
            </div>
        </form>
        <?php } else { ?><p class="empty">No sizes are currently available.</p><?php } ?>
    </div>
</section>
<div class="pair block">
    <section class="panel"><h2>Fragrance notes</h2>
        <?php foreach ($product["layers"] as $layer => $names) { ?>
            <div class="fact"><b><?=$layer?></b><span><?=e(implode(", ", $names) ?: "Unlisted")?></span></div>
        <?php } ?>
    </section>
    <section class="panel"><h2>How it wears</h2>
        <?php foreach (["season","occasion","projection","longevity"] as $key) { ?>
            <div class="fact"><b><?=ucfirst($key)?></b><span><?=e($product[$key])?></span></div>
        <?php } ?>
    </section>
</div>
<section id="reviews" aria-live="polite"><?php require __DIR__ . "/reviews.php"; ?></section>

<?php require __DIR__ . "/footer.php"; ?>
