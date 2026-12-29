<?php require __DIR__ . "/header.php"; ?>

<article class="reading">
    <p class="kicker"><?=e($story["category"])?> · <?=date("j M Y",strtotime($story["published_at"]))?></p>
    <h1><?=e($title)?></h1>
    <p class="intro"><?=e($story["summary"])?></p>
    <?php require __DIR__ . "/storyImage.php"; ?>
    <div class="prose"><?=nl2br(e($story["body"]))?></div>
    <a href="feed.php" class="more">← All stories</a>
</article>

<?php require __DIR__ . "/footer.php"; ?>
