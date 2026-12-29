<?php require __DIR__ . "/header.php"; ?>

<?php require __DIR__ . "/adminNav.php"; ?>
<div class="section-head"><h1><?=e($title)?></h1>
    <?php if ($section!="reviews") { ?>
        <a class="btn" href="edit.php?section=<?=$section?>&amp;perfume=<?=$pid?>">Add new</a>
    <?php } ?>
</div>
<?php if ($parent) { ?><p><?=e($parent["name"])?> · <a href="manage.php?section=sizes" class="under">All sizes</a></p><?php } ?>
<form action="manage.php" method="post" data-search="search.php" class="row filter" data-live="yes" data-ajax="adminList" id="adminFilter">
    <?php csrf(); ?>
    <input type="hidden" name="section" value="<?=$section?>">
    <input type="hidden" name="perfume" value="<?=$pid?>">
    <input type="search" name="q" aria-label="Search entries" placeholder="Search by ID or keyword" value="<?=e($search)?>">
    <button>Search</button>
</form>
<section id="adminList" aria-live="polite"><?php require __DIR__ . "/manageList.php"; ?></section>

<?php require __DIR__ . "/footer.php"; ?>
