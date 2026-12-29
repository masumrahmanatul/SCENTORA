<?php require __DIR__ . "/header.php"; ?>

<div class="section-head"><div><p class="kicker">By notes</p><h1>What do you love?</h1></div><a href="quiz.php" class="more">Try the quiz →</a></div>
<form id="noteForm" class="panel stack" method="post" action="suggest.php" data-live="yes" data-ajax="matches">
    <?php csrf(); ?><input type="hidden" name="match" value="1">
    <div class="section-head"><h3>Choose fragrance notes</h3><input type="search" id="findNotes" placeholder="Find a note" aria-label="Find a note"></div>
    <div class="row picks notes">
        <?php foreach ($notes as $note) { ?>
            <label><input type="checkbox" name="notes[]" value="<?=$note["id"]?>" <?=in_array($note["id"],$chosen) ? 'checked' : ''?>><span><?=e($note["name"])?></span></label>
        <?php } ?>
    </div>
    <div class="row">
        <button>Show matches</button>
        <?php if ($uid) { ?><button class="light" type="button" id="saveNotes">Save preferences</button><?php } else { ?><a href="../Auth.php" class="under">Log in to save notes</a><?php } ?>
        <button type="button" class="plain" id="clearNotes">Clear</button>
    </div>
</form>
<div id="matches" aria-live="polite"><?php require __DIR__ . "/matches.php"; ?></div>

<?php require __DIR__ . "/footer.php"; ?>
