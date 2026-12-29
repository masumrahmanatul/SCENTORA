<div class="section-head">
    <h2>Customer reviews</h2>
    <strong id="currentRating"><?=$product["rating"] ? "★ " . e($product["rating"]) . " · " . count($comments) . " reviews" : "Write a review"?></strong>
</div>
<div class="pair">
    <div>
        <?php if (!$comments) { ?><p>No reviews yet. Share your first impression.</p><?php } ?>
        <?php foreach ($comments as $entry) { ?>
            <article class="comment">
                <div class="section-head"><b><?=e($entry["full_name"])?></b><span>★ <?=$entry["rating"]?> / 5</span></div>
                <p><?=nl2br(e($entry["comment"]))?></p><small><?=date("j M Y", strtotime($entry["created_at"]))?></small>
            </article>
        <?php } ?>
    </div>
    <?php if ($uid) { ?>
        <div class="panel stack">
            <form class="stack" action="review.php" method="post" data-ajax="reviews">
                <?php csrf(); ?>
                <input type="hidden" name="id" value="<?=$pid?>">
                <label>Your rating<select name="rating" required>
                    <option value="">Choose a rating</option>
                    <?php for ($i=5; $i>=1; $i--) { ?>
                        <option value="<?=$i?>" <?=($myReview["rating"] ?? 0) == $i ? 'selected' : ''?>><?=$i?> out of 5</option>
                    <?php } ?>
                </select></label>
                <label>Your review<textarea name="comment" maxlength="1000" rows="4" required><?=e($myReview["comment"] ?? "")?></textarea></label>
                <button><?=$myReview ? "Update review" : "Submit review"?></button>
            </form>
            <?php if ($myReview) { ?>
            <form method="post" action="review.php" data-ajax="reviews" data-confirm="Remove your review?">
                <?php csrf(); ?><input type="hidden" name="id" value="<?=$pid?>"><input type="hidden" name="action" value="remove">
                <button class="plain danger">Delete review</button>
            </form>
            <?php } ?>
        </div>
    <?php } else { ?><a class="under" href="../Auth.php">Log in to review this perfume</a><?php } ?>
</div>
