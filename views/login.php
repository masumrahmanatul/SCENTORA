<?php require __DIR__ . "/header.php"; ?>

<section class="account panel">
    <div class="cover"></div>
    <form action="../Auth.php" method="post" class="stack">
        <?php csrf(); ?>
        <p class="kicker">My account</p>
        <h1>Welcome back</h1>
        <label>Email<input type="email" name="loginEmail" autocomplete="email" maxlength="150" value="<?=e($email)?>" required></label>
        <label>Password<input type="password" name="loginPassword" autocomplete="current-password" required></label>
        <label class="inline"><input name="remember" type="checkbox" <?=isset($_COOKIE["scentora_email"]) ? 'checked' : ''?>> Remember my email for 7 days</label>
        <button name="login" value="1">Log in</button>
        <p>New to SCENTORA? <a class="under" href="registration.php">Create an account</a></p>
    </form>
</section>

<?php require __DIR__ . "/footer.php"; ?>
