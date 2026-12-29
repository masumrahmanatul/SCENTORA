<?php require __DIR__ . "/header.php"; ?>

<form class="narrow panel stack" method="post" action="editprofile.php" data-ajax="json">
    <?php csrf(); ?>
    <h1>Edit profile</h1>
    <?php require __DIR__ . "/accountFields.php"; ?>
    <div class="row"><button>Save changes</button><a href="../Profile.php">Cancel</a></div>
</form>

<?php require __DIR__ . "/footer.php"; ?>
