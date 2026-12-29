<?php if (!$orders) { ?><p class="empty">No orders found.</p><?php } ?>
<?php foreach ($orders as $order) { ?>
<details class="order panel" <?=$order["id"]==$show ? "open" : ""?>>
    <summary>
        <strong>SC-<?=$order["id"]?></strong>
        <span><?=date("j M Y",strtotime($order["placed_at"]))?></span>
        <span class="state"><?=e($order["status"])?></span>
        <b><?=cash($order["total"])?></b>
    </summary>
    <div class="pair">
        <div>
            <?php foreach ($lines[$order["id"]] as $line) { ?>
                <div class="fact"><span><?=e($line["name"])?><br><small><?=$line["volume_ml"]?> ml <?=$line["format"]?> · <?=$line["quantity"]?> × <?=cash($line["unit_price"])?></small></span>
                <b><?=cash($line["unit_price"]*$line["quantity"])?></b></div>
            <?php } ?>
            <div class="fact">Delivery<b><?=cash($order["delivery_fee"])?></b></div>
        </div>
        <div class="stack">
            <p><b><?=e($order["recipient_name"])?></b><br><?=e($order["delivery_phone"])?><br><?=e($order["delivery_address"])?></p>
            <p><?=e($order["payment_method"])?></p>
            <?php if ($staff) { ?>
                <small>Account · <?=e($order["email"])?></small>
                <?php if ($next[$order["status"]]) { ?>
                <form action="orderStatus.php" method="post" data-ajax="json" class="row" data-confirm="Update this order? Cancellation returns the items to stock.">
                    <?php csrf(); ?><input type="hidden" name="id" value="<?=$order["id"]?>">
                    <select name="next" aria-label="New status" required><option value="">New status</option>
                    <?php foreach ($next[$order["status"]] as $option) { ?><option><?=$option?></option><?php } ?>
                    </select><button>Update</button>
                </form>
                <?php } ?>
            <?php } ?>
        </div>
    </div>
</details>
<?php } ?>
