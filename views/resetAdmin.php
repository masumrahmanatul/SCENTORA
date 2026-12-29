<?php require __DIR__ . "/header.php"; ?>

<?php require __DIR__ . "/adminNav.php"; ?>

<form class="narrow panel stack" action="resetAdmin.php" method="post" autocomplete="off">
    <?php csrf(); ?>
    <input type="hidden" name="id" value="<?=$id?>">

    <h1>Reset admin password</h1>
    <p>Choose a new password for <strong><?=e($target["email"])?></strong>. Keep the existing account and its records.</p>

    <?php require __DIR__ . "/newPassword.php"; ?>
    <?php require __DIR__ . "/confirmAdmin.php"; ?>

    <div class="row">
        <button type="submit" name="reset">Reset password</button>
        <a href="admins.php">Cancel</a>
    </div>
</form>

<?php require __DIR__ . "/footer.php"; ?>
