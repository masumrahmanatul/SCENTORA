<div class="section-head"><p><?=count($list)?> <?=count($list)==1 ? 'fragrance' : 'fragrances'?></p><small>Select 2 or 3 to compare</small></div>
<?php if ($list) { require __DIR__ . "/cards.php"; } else { ?>
<p class="empty">No perfumes match these filters. Try a different note or price.</p>
<?php } ?>
