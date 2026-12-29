<?php require __DIR__ . "/header.php"; ?>

<section class="narrow panel">
    <p class="kicker">SCENTORA · Store setup</p>
    <h1>Update your store</h1>
    <?php if ($ready) { ?>
        <p>The database is already set up. Your accounts and catalogue have been left unchanged.</p>
        <a class="btn" href="../backend_check.php">Check database</a>
        <a class="btn light" href="home.php">Open store</a>
    <?php } elseif (!$blocked) { ?>
        <p>This adds 13 tables to <strong>scentora_db</strong>, with eight perfumes and seven stories. Keep a backup of your database before continuing.</p>
        <form method="post" action="../update.php" class="stack">
            <?php csrf(); ?>
            <?php if (!$admin) { ?>
                <h2>Create your admin login</h2>
                <p>Use a different email from your customer accounts.</p>
                <?php require __DIR__ . "/accountFields.php"; ?>
            <?php } else { ?>
                <p>Your existing admin account will be kept.</p>
            <?php } ?>
            <button>Apply update</button>
        </form>
    <?php } ?>
</section>

<?php require __DIR__ . "/footer.php"; ?>
