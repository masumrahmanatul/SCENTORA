<?php if (count($compare) < 2) { ?>
    <p class="empty">Select two or three different perfumes to see their notes, prices and performance side by side.</p>
<?php } else { ?>
<div class="scroll">
    <table class="compare"><thead><tr><th>Perfume</th>
    <?php foreach ($compare as $entry) { ?>
        <th><a href="detail.php?id=<?=$entry['id']?>"><img class="thumb" src="../<?=e($entry["image_path"])?>" alt=""><?=e($entry["name"])?></a></th>
    <?php } ?>
    </tr></thead>
    <tbody>
    <?php foreach (["Bottle","Decant"] as $kind) { ?>
        <tr><th><?=$kind?>s</th>
        <?php foreach ($compare as $entry) { ?>
            <td>
            <?php foreach ($entry[$kind] as $option) { ?>
                <a href="detail.php?id=<?=$entry["id"]?>&amp;size=<?=$option["id"]?>"><?=$option["volume_ml"]?> ml · <?=cash($option["price"])?><?=$option["stock_qty"] ? "" : " (sold out)"?></a><br>
            <?php } ?>
            </td>
        <?php } ?>
        </tr>
    <?php } ?>
    <?php foreach ($fields as $field => $label) { ?>
        <tr><th><?=$label?></th>
        <?php foreach ($compare as $entry) { ?>
            <td><?=e(isset($entry["layers"][$field]) ? implode(", ", $entry["layers"][$field]) : ($entry[$field] ?? "Unrated"))?></td>
        <?php } ?>
        </tr>
    <?php } ?>
    <tr><th>Shop</th>
    <?php foreach ($compare as $entry) {
        $offer = $entry["Bottle"][0] ?? null;
    ?>
        <td>
            <?php if ($offer && $offer["stock_qty"]) { ?>
            <form action="cart.php" method="post" data-ajax="json">
                <?php csrf(); ?><input type="hidden" name="size" value="<?=$offer["id"]?>"><input type="hidden" name="action" value="add">
                <button>Add <?=$offer["volume_ml"]?> ml</button>
            </form>
            <?php } ?>
            <a class="under" href="detail.php?id=<?=$entry["id"]?>">View perfume</a>
        </td>
    <?php } ?>
    </tr>
    </tbody></table>
</div>
<?php } ?>
