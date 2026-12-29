<?php if (!$stories) { ?><p class="empty">No published stories here yet.</p><?php } ?>
<div class="stories">
    <?php foreach ($stories as $story) { ?>
        <a href="article.php?id=<?=$story['id']?>" class="story">
            <?php require __DIR__ . "/storyImage.php"; ?>
            <div class="byline"><span><?=e($story["category"])?></span><time><?=date("j M Y",strtotime($story["published_at"]))?></time></div>
            <h3><?=e($story["title"])?></h3><p><?=e($story["summary"])?></p>
        </a>
    <?php } ?>
</div>
