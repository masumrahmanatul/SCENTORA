<?php require __DIR__ . "/header.php"; ?>

<section class="narrow panel">
    <p class="kicker">SCENTORA · scentora_db</p>
    <h1>Database check</h1>
    <p><?=$tableCount?> of 14 tables found · <?=e($links)?> foreign keys (17 expected for SCENTORA)</p>
    <?php if ($checked) { ?><p>PHP checked the syntax of <?=$checked?> files.</p><?php } ?>
    <?php foreach ($issues as $issue) { ?><p class="danger"><?=e($issue)?></p><?php } ?>
    <?php if ($ready) { ?>
        <div id="pageChecks" class="stack">
            <button type="button" class="light" id="runChecks">Test store pages</button>
            <div id="checkResult" aria-live="polite"></div>
        </div>
        <div class="row"><a class="btn" href="home.php">Open store</a><a class="btn light" href="../Auth.php">Log in</a></div>
    <?php } else { ?>
        <a class="btn" href="../update.php">Review update</a>
    <?php } ?>
    <table><thead><tr><th>Table</th><th>Rows</th></tr></thead><tbody>
    <?php foreach ($counts as $name => $count) { ?>
        <tr><td><?=e($name)?></td><td><?=e($count)?></td></tr>
    <?php } ?>
    </tbody></table>
</section>

<?php require __DIR__ . "/footer.php"; ?>
