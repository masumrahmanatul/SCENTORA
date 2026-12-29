<?php require __DIR__ . "/header.php"; ?>

<h1>Fragrance feed</h1>
<form method="get" action="feed.php" data-ajax="journal" data-live="yes" class="row picks feed-filter">
    <label><input name="category" type="radio" value="0" <?=$category==0 ? 'checked' : ''?>><span>All stories</span></label>
    <?php foreach ($categories as $item) { ?>
        <label><input name="category" type="radio" value="<?=$item["id"]?>" <?=$category==$item["id"] ? 'checked' : ''?>><span><?=e($item["name"])?></span></label>
    <?php } ?>
    <noscript><button>Filter</button></noscript>
</form>
<section id="journal" aria-live="polite"><?php require __DIR__ . "/stories.php"; ?></section>

<?php require __DIR__ . "/footer.php"; ?>
