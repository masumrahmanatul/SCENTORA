<?php require __DIR__ . "/header.php"; ?>

<div class="section-head"><h1>Checkout</h1><a href="cart.php" class="more">Edit cart</a></div>
<div class="split">
    <form action="checkout.php" method="post" class="stack panel" id="checkout">
        <?php csrf(); ?>
        <input type="hidden" name="version" value="<?=$summary["version"]?>">
        <h2>Delivery details</h2>
        <label>Recipient name<input name="fullName" autocomplete="name" maxlength="100" value="<?=e($name)?>" required></label>
        <label>Phone<input type="tel" name="phone" autocomplete="tel" pattern="01[3-9][0-9]{8}" maxlength="11" value="<?=e($phone)?>" required></label>
        <label>Delivery address<textarea name="address" autocomplete="street-address" rows="3" minlength="10" maxlength="255" placeholder="House, road, area and town" required><?=e($address)?></textarea></label>
        <fieldset><legend>Payment</legend>
            <?php foreach ($methods as $method) { ?>
            <label class="inline"><input type="radio" name="payment" value="<?=e($method)?>" <?=$payment==$method ? "checked" : ""?>><?=e($method)?></label>
            <?php } ?>
            <small>Demo methods create an order without taking any payment.</small>
        </fieldset>
        <button>Place order · <?=cash($summary["total"])?></button>
    </form>
    <aside class="panel stack">
        <h2>Order summary</h2>
        <?php foreach ($items as $item) { ?>
            <div class="fact"><span><?=e($item["name"])?><br><small><?=$item["volume_ml"]?> ml <?=$item["format"]?> × <?=$item["quantity"]?></small></span><b><?=cash($item["price"]*$item["quantity"])?></b></div>
        <?php } ?>
        <?php require __DIR__ . "/totals.php"; ?>
    </aside>
</div>

<?php require __DIR__ . "/footer.php"; ?>
