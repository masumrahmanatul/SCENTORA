<?php require __DIR__ . "/header.php"; ?>

<form class="narrow panel" action="logout.php" method="post">
    <h1>Log out?</h1>
    <?php csrf(); ?>
    <button>Log out</button> <a href="../Profile.php" class="btn light">Cancel</a>
</form>

<?php require __DIR__ . "/footer.php"; ?>
