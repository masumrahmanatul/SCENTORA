<?php require __DIR__ . "/header.php"; ?>

<section class="account panel">
    <div class="cover"></div>
    <form action="registration.php" method="post" class="stack" id="registration">
        <?php csrf(); ?>
        <h1>Create account</h1>
        <?php require __DIR__ . "/accountFields.php"; ?>
        <button name="register" value="1">Register</button>
        <p>Already registered? <a class="under" href="../Auth.php">Log in</a></p>
    </form>
</section>

<?php require __DIR__ . "/footer.php"; ?>
