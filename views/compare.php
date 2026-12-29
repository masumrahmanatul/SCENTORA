<?php require __DIR__ . "/header.php"; ?>

<div class="section-head"><h1>Compare fragrances</h1><a href="compare.php" class="under">Clear selection</a></div>
<form method="get" action="compare.php" class="row panel" data-live="yes" data-ajax="compareTable">
    <?php for ($i=0; $i<3; $i++) { ?>
        <label>Perfume <?=$i+1?><?=$i==2 ? " (optional)" : ""?>
        <select name="items[]">
            <option value="">Choose a perfume</option>
            <?php foreach ($collection as $entry) { ?>
                <option value="<?=$entry["id"]?>" <?=($selected[$i] ?? 0) == $entry["id"] ? 'selected' : ''?>><?=e($entry["name"])?></option>
            <?php } ?>
        </select></label>
    <?php } ?>
    <button>Compare</button>
</form>
<section id="compareTable" aria-live="polite"><?php require __DIR__ . "/compareTable.php"; ?></section>

<?php require __DIR__ . "/footer.php"; ?>
