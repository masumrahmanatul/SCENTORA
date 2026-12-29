<div data-cart-count="<?=$summary["count"]?>">
    <?php if (!$items) { ?>
        <div class="empty"><h2>Your cart is empty</h2><p>Explore a full bottle or try a decant.</p><a class="btn" href="browse.php">Shop perfumes</a></div>
    <?php } else { ?>
    <div class="split">
        <section>
        <?php foreach ($items as $item) { ?>
            <div class="cart-line">
                <img class="thumb" src="../<?=e($item["image_path"])?>" alt="">
                <div>
                    <p class="kicker"><?=e($item["brand"])?></p>
                    <h3><a href="detail.php?id=<?=$item["perfume_id"]?>&amp;size=<?=$item["size_id"]?>"><?=e($item["name"])?></a></h3>
                    <p><?=$item["volume_ml"]?> ml <?=e($item["format"])?> · <?=cash($item["price"])?> each</p>
                    <?php if (!$item["listed"] || !$item["available"] || !$item["stock_qty"]) { ?>
                        <p class="danger">Unavailable. Remove this item before checkout.</p>
                    <?php } else { ?>
                        <?php if ($item["quantity"] > $item["stock_qty"]) { ?><p class="danger">Only <?=$item["stock_qty"]?> left.</p><?php } ?>
                        <form method="post" action="cart.php" class="row" data-ajax="cartLines">
                            <?php csrf(); ?>
                            <input type="hidden" name="action" value="set"><input type="hidden" name="size" value="<?=$item["size_id"]?>">
                            <input class="qty" aria-label="Quantity for <?=e($item["name"])?>" name="quantity" type="number" min="1" max="<?=min(999,$item["stock_qty"])?>" value="<?=$item["quantity"]?>" required>
                            <button class="plain">Update</button>
                        </form>
                    <?php } ?>
                </div>
                <div><b><?=cash($item["quantity"]*$item["price"])?></b>
                    <form method="post" action="cart.php" data-ajax="cartLines">
                        <?php csrf(); ?><input type="hidden" name="action" value="remove"><input type="hidden" name="size" value="<?=$item["size_id"]?>">
                        <button class="plain danger">Remove</button>
                    </form>
                </div>
            </div>
        <?php } ?>
        </section>
        <aside class="panel stack">
            <h2>Order summary</h2>
            <?php require __DIR__ . "/totals.php"; ?>
            <?php if ($summary["available"]) { ?><a class="btn" href="checkout.php">Checkout →</a><?php } else { ?><p class="danger">Review the highlighted items first.</p><?php } ?>
        </aside>
    </div>
    <?php } ?>
</div>
