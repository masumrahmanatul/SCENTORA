</main>
<div class="toast" role="status" hidden id="toast"></div>
<?php if (!defined("DATABASE_UPDATE")) { ?>
<footer>
    <div class="wrap foot">
        <div><a class="logo" href="home.php">SCENTORA</a></div>
        <div><a href="browse.php">Perfumes</a><a href="browse.php?format=Decant">Decants</a><a href="compare.php">Compare</a></div>
        <div><a href="quiz.php">Scent quiz</a><a href="suggest.php">Suggest by notes</a><a href="feed.php">Fragrance feed</a></div>
        <div><a href="../Profile.php">My account</a><a href="../Profile.php#wishlist">Wishlist</a><a href="orders.php">Order history</a></div>
    </div>
    <div class="wrap legal">© <?=date("Y")?> SCENTORA</div>
</footer>
<?php } ?>
</body>
</html>
