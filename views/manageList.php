<?php if (mysqli_num_rows($result) == 0) { ?><p class="empty">No matching entries.</p><?php } else { ?>
<div class="scroll">
    <table>
        <thead><tr><th><?=$section == "reviews" ? "Perfume ID" : "ID"?></th><th>Entry</th>
        <?php $simple = in_array($section, ["categories","notes","brands"]); if (!$simple) { ?><th>Details</th><th>Information</th><?php } ?>
        <th>Actions</th></tr></thead>
        <tbody>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?=$row["id"]?></td><td><b><?=e($row["label"])?></b></td>
            <?php if (!$simple) { ?><td><?=e($row["detail"])?></td><td><?=e($row["extra"])?></td><?php } ?>
            <td><div class="row">
                <?php if ($section == "perfumes") { ?><a class="under" href="manage.php?section=sizes&amp;perfume=<?=$row["id"]?>">Sizes</a><?php } ?>
                <?php if ($section != "reviews") { ?><a class="under" href="edit.php?section=<?=$section?>&amp;id=<?=$row["id"]?>&amp;perfume=<?=$pid?>">Edit</a><?php } ?>
                <form action="delete.php" method="post" data-ajax="json" data-confirm="Delete <?=e($row['label'])?> from <?=e($title)?>? This also removes dependent saved entries. This cannot be undone.">
                    <?php csrf(); ?>
                    <input type="hidden" name="id" value="<?=$row["id"]?>">
                    <input type="hidden" name="section" value="<?=$section?>">
                    <input type="hidden" name="user" value="<?=$row["user_id"] ?? 0?>">
                    <input type="hidden" name="perfume" value="<?=$pid?>">
                    <button class="plain danger">Delete</button>
                </form>
            </div></td>
        </tr>
        <?php } ?>
        </tbody>
    </table>
</div>
<?php } ?>
