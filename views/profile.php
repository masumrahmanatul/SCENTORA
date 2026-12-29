<?php require __DIR__ . "/header.php"; ?>

<div class="section-head">
    <div><p class="kicker"><?=e($me["user_role"])?> account</p><h1><?=e($me["full_name"])?></h1></div>
    <form action="logout.php" method="post"><?php csrf(); ?><button class="light">Log out</button></form>
</div>
<div class="pair">
    <section class="panel stack">
        <h2>My details</h2>
        <p><?=e($me["email"])?><br><?=e($me["phone"])?></p>
        <div class="row">
            <a class="btn" href="editprofile.php">Edit profile</a>
            <a class="under" href="changepass.php">Change password</a>
        </div>
        <?php if ($me["user_role"] == "admin") { ?><a href="dashboard.php" class="more">Admin dashboard →</a><?php } ?>
    </section>
    <section class="panel stack">
        <h2>Favourite notes</h2>
        <div class="row tags">
            <?php foreach ($notes as $note) { ?><span><?=e($note["name"])?></span><?php } ?>
            <?php if (!$notes) { ?><p>Choose your favourite notes to find matching perfumes.</p><?php } ?>
        </div>
        <a href="suggest.php" class="more">Choose notes & see matches →</a>
    </section>
</div>
<section class="block" id="wishlist">
    <div class="section-head"><h2>My wishlist</h2><a class="more" href="browse.php">Browse collection →</a></div>
    <?php require __DIR__ . "/cards.php"; ?>
    <p id="noWishes" class="empty" <?=$list ? 'hidden' : ''?>>Your wishlist is empty. Select a heart to save a fragrance.</p>
</section>
<section>
    <div class="section-head"><h2>Recent orders</h2><a class="more" href="orders.php">Order history →</a></div>
    <?php if (!$lastOrders) { ?><p class="empty">No orders yet.</p><?php } ?>
    <?php foreach ($lastOrders as $order) { ?>
        <a class="order-row" href="orders.php?show=<?=$order['id']?>"><b>SC-<?=$order["id"]?></b><span><?=e($order["status"])?></span><strong><?=cash($order["total"])?> →</strong></a>
    <?php } ?>
</section>

<?php require __DIR__ . "/footer.php"; ?>
