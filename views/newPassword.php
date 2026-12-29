<label>
    <?php if ($view == "addAdmin" || $view == "resetAdmin") { ?>
        New admin password
    <?php } else { ?>
        Password
    <?php } ?>
    <input type="password" name="password" autocomplete="new-password" minlength="8" maxlength="72" required>
    <small>At least 8 characters with one capital letter and one digit.</small>
    <?php if (!empty($passwordError)) { ?>
        <span class="danger" role="alert"><?=e($passwordError)?></span>
    <?php } ?>
</label>

<label>
    Confirm password
    <input type="password" name="confirmPassword" autocomplete="new-password" minlength="8" maxlength="72" required>
    <?php if (!empty($confirmError)) { ?>
        <span class="danger" role="alert"><?=e($confirmError)?></span>
    <?php } ?>
</label>
