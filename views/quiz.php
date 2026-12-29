<?php require __DIR__ . "/header.php"; ?>

<div class="section-head"><div><p class="kicker">Fragrance discovery</p><h1>Find your signature scent</h1></div><a href="suggest.php" class="more">Choose by notes →</a></div>
<form method="get" action="quiz.php" class="quiz panel" data-ajax="quizResults">
    <?php foreach ($questions as $key => $question) { ?>
    <fieldset><legend><?=e($question[0])?></legend>
        <div class="row picks">
            <?php foreach ($question[1] as $answer) { ?>
            <label><input type="radio" name="<?=$key?>" value="<?=e($answer)?>" <?=($quiz[$key] ?? "") == $answer ? "checked" : ""?> required><span><?=e($answer)?></span></label>
            <?php } ?>
        </div>
    </fieldset>
    <?php } ?>
    <label>What’s your budget in BDT?
        <input type="number" name="budget" min="1000" step="1" value="<?=e($quiz['budget'] ?? '4000')?>" required>
    </label>
    <div class="row"><button>See my matches →</button><a href="quiz.php">Reset</a></div>
</form>
<div id="quizResults" aria-live="polite"><?php require __DIR__ . "/quizResults.php"; ?></div>

<?php require __DIR__ . "/footer.php"; ?>
