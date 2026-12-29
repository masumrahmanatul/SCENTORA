<?php $saved = in_array($product["id"], $wishes); ?>
<?php if ($me) { ?>
    <form action="wishlist.php" method="post" data-ajax="json" class="wish">
        <?php csrf(); ?>
        <input type="hidden" name="id" value="<?=$product['id']?>">
        <input type="hidden" name="save" value="<?=$saved ? 0 : 1?>">
        <button aria-label="<?=$saved ? 'Remove from wishlist' : 'Save to wishlist'?>" aria-pressed="<?=$saved ? 'true' : 'false'?>"><?=$saved ? '♥' : '♡'?></button>
    </form>
<?php } else { ?>
    <a class="wish" href="../Auth.php" aria-label="Log in to save to wishlist">♡</a>
<?php } ?>
