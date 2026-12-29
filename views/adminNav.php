<nav class="admin-nav" aria-label="Admin">
    <a href="dashboard.php" class="<?=$view=='dashboard' ? 'selected' : ''?>">Dashboard</a>
    <a href="admins.php" class="<?=in_array($view, ["admins", "addAdmin", "resetAdmin"]) ? "selected" : ""?>">Admins</a>
    <a href="orders.php?staff=1" class="<?=$view=='orders' ? 'selected' : ''?>">Orders</a>
    <?php foreach ($sections as $key => $label) { ?>
        <a href="manage.php?section=<?=$key?>" class="<?=in_array($view, ['edit','manage']) && $key==$section ? 'selected' : ''?>"><?=e($label)?></a>
    <?php } ?>
</nav>
