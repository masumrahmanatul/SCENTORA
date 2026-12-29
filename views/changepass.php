<?php require __DIR__ . "/header.php"; ?>

<form class="narrow panel stack" method="post" action="changepass.php">
    <?php csrf(); ?>
    <h1>Change password</h1>
    <label>Current password<input name="currentPassword" type="password" autocomplete="current-password" required></label>
    <label>New password<input name="password" type="password" autocomplete="new-password" minlength="8" maxlength="72" required><small>Use a capital letter, a digit and at least 8 characters.</small></label>
    <label>Confirm new password<input name="confirmPassword" type="password" autocomplete="new-password" required></label>
    <div class="row"><button>Change password</button><a href="../Profile.php">Cancel</a></div>
</form>

<?php require __DIR__ . "/footer.php"; ?>
