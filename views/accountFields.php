<label>
    Full name
    <input type="text" name="fullName" value="<?=e($name)?>" autocomplete="name" maxlength="100" required>
    <?php if (!empty($nameError)) { ?>
        <span class="danger" role="alert"><?=e($nameError)?></span>
    <?php } ?>
</label>

<label>
    Email
    <input type="email" name="email" value="<?=e($email)?>" autocomplete="email" maxlength="150" required>
    <?php if (!empty($emailError)) { ?>
        <span class="danger" role="alert"><?=e($emailError)?></span>
    <?php } ?>
    <?php if ($view == "registration") { ?>
        <span id="emailStatus" aria-live="polite"></span>
    <?php } ?>
</label>

<label>
    Mobile number
    <input type="tel" name="phone" value="<?=e($phone)?>" autocomplete="tel" placeholder="01XXXXXXXXX" pattern="01[3-9][0-9]{8}" maxlength="11" required>
    <?php if (!empty($phoneError)) { ?>
        <span class="danger" role="alert"><?=e($phoneError)?></span>
    <?php } ?>
</label>

<?php
if (in_array($view, ["registration", "addAdmin", "update"]) || ($view == "edit" && !$id)) {
    require __DIR__ . "/newPassword.php";
}
?>
