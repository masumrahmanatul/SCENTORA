<div class="products">
    <?php foreach ($list as $product) {
        $offer = $product["offer"] ?? null;
        $url = "detail.php?id=" . $product["id"];
        if ($offer) {
            $url .= "&size=" . $offer["id"];
        }
    ?>
    <article class="product">
        <div class="product-photo">
            <a href="<?=e($url)?>"><img src="../<?=e($product["image_path"])?>" alt="<?=e($product["name"])?>" loading="lazy"></a>
            <?php require __DIR__ . "/wishButton.php"; ?>
            <?php if (isset($product["score"])) { ?><span class="score"><?=$product["score"]?>% match</span><?php } ?>
        </div>
        <div class="byline"><span><?=e($product["brand"])?></span><?php if ($product["rating"]) { ?><span>★ <?=e($product["rating"])?></span><?php } ?></div>
        <h3><a href="<?=e($url)?>"><?=e($product["name"])?></a></h3>
        <p><?=e($product["family"])?> · <?=e($product["season"])?></p>
        <?php if (isset($product["matched"])) { ?><p class="matched">Matches <?=e($product["matched"])?></p><?php } ?>
        <?php if ($offer && $offer["stock_qty"]) { ?>
            <div class="cost"><b><?=cash($offer["price"])?></b> <small><?=$offer["volume_ml"]?> ml <?=strtolower($offer["format"])?></small></div>
        <?php } else { ?><div class="cost">Out of stock</div><?php } ?>
        <?php if (!empty($compareMode)) { ?>
            <label class="inline choose"><input type="checkbox" class="compare-choice" value="<?=$product["id"]?>"> Compare</label>
        <?php } ?>
    </article>
    <?php } ?>
</div>
