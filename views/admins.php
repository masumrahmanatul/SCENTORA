<?php require __DIR__ . "/header.php"; ?>

<?php require __DIR__ . "/adminNav.php"; ?>

<div class="section-head">
    <h1>Administrators</h1>
    <a class="btn" href="addAdmin.php">Add Admin</a>
</div>

<p>Each admin signs in from the store login page using their own email and password.</p>

<div class="admin-accounts">
    <?php foreach ($admins as $row) { ?>
        <div class="panel admin-account">
            <div>
                <h3><?=e($row["full_name"])?></h3>
                <p class="muted"><?=e($row["email"])?></p>
            </div>

            <?php if ($row["id"] == $uid) { ?>
                <a class="under" href="changepass.php">Change my password</a>
            <?php } else if ($row["needsReset"]) { ?>
                <div>
                    <small class="danger">This account needs a new password.</small>
                    <a class="btn light" href="resetAdmin.php?id=<?=$row["id"]?>">Reset password</a>
                </div>
            <?php } else { ?>
                <span class="muted">Admin</span>
            <?php } ?>
        </div>
    <?php } ?>
</div>

<?php require __DIR__ . "/footer.php"; ?>
