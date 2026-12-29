<?php require __DIR__ . "/header.php"; ?>

<?php require __DIR__ . "/adminNav.php"; ?>

<form class="narrow panel stack" action="addAdmin.php" method="post" autocomplete="off">
    <?php csrf(); ?>

    <h1>Add Admin</h1>
    <p>This account will have full access to the dashboard. Use a new email address.</p>

    <?php require __DIR__ . "/accountFields.php"; ?>
    <?php require __DIR__ . "/confirmAdmin.php"; ?>

    <div class="row">
        <button type="submit" name="addAdmin">Add Admin</button>
        <a href="admins.php">Cancel</a>
    </div>
</form>

<?php require __DIR__ . "/footer.php"; ?>
