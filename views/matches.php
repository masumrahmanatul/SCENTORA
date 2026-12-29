<?php if ($chosen) { ?>
    <div class="section-head top"><h2>Your matches</h2><span><?=count($chosen)?> notes selected</span></div>
    <?php if ($list) { require __DIR__ . "/cards.php"; } else { ?>
        <p class="empty">No available perfume matches these notes. Try another combination.</p>
    <?php } ?>
<?php } else { ?>
    <p class="empty">Choose a note to start matching.</p>
<?php } ?>
