<?php require __DIR__ . "/header.php"; ?>

<?php if ($staff) { require __DIR__ . "/adminNav.php"; } ?>
<div class="section-head"><h1><?=e($title)?></h1>
    <?php if (!$staff) { ?><a href="../Profile.php" class="more">My profile →</a><?php } ?>
</div>
<form method="get" action="orders.php" class="row filter" data-live="yes" data-ajax="orderList" id="orderFilter">
    <input type="hidden" name="staff" value="<?=$staff ? 1 : 0?>">
    <input type="search" name="q" value="<?=e($search)?>" aria-label="Search orders" placeholder="Order number or recipient">
    <select name="status" aria-label="Order status"><option value="">All statuses</option>
    <?php foreach (array_keys($next) as $state) { ?>
        <option <?=$status==$state ? "selected" : ""?>><?=$state?></option>
    <?php } ?>
    </select>
    <button>Search</button>
</form>
<section id="orderList" aria-live="polite"><?php require __DIR__ . "/orderList.php"; ?></section>

<?php require __DIR__ . "/footer.php"; ?>
