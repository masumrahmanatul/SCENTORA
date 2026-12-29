<?php require __DIR__ . "/header.php"; ?>

<section class="hero">
    <div class="wrap">
        <div class="hero-copy">
            <h1>Find your<br><em>signature scent.</em></h1>
            <p>Discover perfumes for the notes you love, the seasons you live in and the moments you want to remember.</p>
            <div class="row">
                <a class="btn" href="browse.php">Shop the collection <span>→</span></a>
                <a class="under" href="quiz.php">Take the quiz</a>
            </div>
        </div>
    </div>
</section>
<div class="wrap">
    <section class="block">
        <div class="section-head">
            <div><p class="kicker">Discover SCENTORA</p><h2>The collection</h2></div>
            <a class="more" href="browse.php">View all perfumes →</a>
        </div>
        <?php require __DIR__ . "/cards.php"; ?>
    </section>
    <section class="duo">
        <a href="suggest.php"><div class="photo scene1"></div><div><h3>Follow your notes</h3><p>From vanilla to bergamot, see what matches.</p><span class="under">Pick notes →</span></div></a>
        <a href="browse.php?format=Decant"><div class="photo scene2"></div><div><h3>Start with a decant</h3><p>Wear a scent for a few days before choosing a bottle.</p><span class="under">Shop decants →</span></div></a>
    </section>
    <section class="block">
        <div class="section-head"><h2>Fragrance feed</h2><a class="more" href="feed.php">All stories →</a></div>
        <?php require __DIR__ . "/stories.php"; ?>
    </section>
</div>

<?php require __DIR__ . "/footer.php"; ?>
