<?php require __DIR__ . "/header.php"; ?>

<?php require __DIR__ . "/adminNav.php"; ?>
<div class="section-head"><h1>Store overview</h1><form method="post" action="logout.php"><?php csrf(); ?><button class="light">Log out</button></form></div>
<div class="stats">
    <a href="orders.php?staff=1&amp;status=Processing"><span>Processing orders</span><strong><?=$totals["pending"]?></strong></a>
    <a href="manage.php?section=perfumes"><span>Active perfumes</span><strong><?=$totals["perfumes"]?></strong></a>
    <a href="manage.php?section=customers"><span>Customers</span><strong><?=$totals["customers"]?></strong></a>
    <a href="manage.php?section=sizes"><span>Sizes with 3 or fewer left</span><strong><?=$totals["low_stock"]?></strong></a>
</div>
<div class="pair top">
    <section class="panel">
        <div class="section-head"><h2>Recent orders</h2><a class="more" href="orders.php?staff=1">View all →</a></div>
        <?php if (!$recent) { ?><p>No orders yet.</p><?php } ?>
        <?php foreach ($recent as $item) { ?>
        <a class="order-row" href="orders.php?staff=1&amp;show=<?=$item["id"]?>"><b>SC-<?=$item["id"]?></b><span><?=$item["status"]?></span><span><?=cash($item["total"])?></span></a>
        <?php } ?>
    </section>
    <section class="panel">
        <div class="section-head"><h2>Low stock</h2><a class="more" href="manage.php?section=sizes">Stock →</a></div>
        <?php if (!$low) { ?><p>All active sizes have more than three units.</p><?php } ?>
        <?php foreach ($low as $item) { ?>
        <a class="order-row" href="edit.php?section=sizes&amp;id=<?=$item["id"]?>"><b><?=e($item["name"])?></b><span><?=$item["volume_ml"]?> ml</span><span><?=$item["stock_qty"]?> left</span></a>
        <?php } ?>
    </section>
</div>

<?php require __DIR__ . "/footer.php"; ?>
