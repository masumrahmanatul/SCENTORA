<?php if ($submitted && !$error) { ?>
    <div class="section-head top"><h2>Your fragrance matches</h2><a href="quiz.php" class="under">Retake quiz</a></div>
    <p><?=e($tips[$quiz["season"]])?></p>
    <p class="muted">Each matching answer adds 20%. Budget is one of the five factors, so some matches can cost more than your budget.</p>
    <?php if ($list) { require __DIR__ . "/cards.php"; } else { ?><p>No sizes are currently in stock.</p><?php } ?>
<?php } ?>
