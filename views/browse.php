<?php require __DIR__ . "/header.php"; ?>

<div class="section-head">
    <h1><?=e($title)?></h1>
    <div class="switch"><a href="browse.php" class="<?=$format=='Bottle' ? 'chosen' : ''?>">Bottles</a><a href="browse.php?format=Decant" class="<?=$format=='Decant' ? 'chosen' : ''?>">Decants</a></div>
</div>
<div class="shop-grid">
    <form action="browse.php" method="get" id="filters" data-live="yes" data-ajax="results">
        <input type="hidden" name="format" value="<?=e($format)?>">
        <label>Search<input name="q" type="search" value="<?=e($search)?>" placeholder="Perfume, brand or note"></label>
        <label>Sort by<select name="sort">
            <?php foreach (["new"=>"Newest first","low"=>"Price: low to high","high"=>"Price: high to low","rating"=>"Top rated"] as $key=>$label) { ?>
                <option value="<?=$key?>" <?=$sort==$key ? 'selected' : ''?>><?=$label?></option>
            <?php } ?>
        </select></label>
        <details open>
            <summary>Price in BDT</summary>
            <div class="pair"><input name="min" type="number" step="0.01" min="0" placeholder="Min" aria-label="Minimum price" value="<?=e($min)?>"><input name="max" type="number" step="0.01" min="0" placeholder="Max" aria-label="Maximum price" value="<?=e($max)?>"></div>
        </details>
        <?php foreach ($groups as $key => $options) { ?>
        <details <?=$key=="brand" ? "open" : ""?> class="facet">
            <summary><?=$key=="family" ? "Scent family" : ucfirst($key)?></summary>
            <?php foreach ($options as $value) { ?>
                <label class="inline"><input type="checkbox" name="<?=$key?>[]" value="<?=e($value)?>" <?=in_array($value,$filters[$key]) ? 'checked' : ''?>><?=e($value)?></label>
            <?php } ?>
        </details>
        <?php } ?>
        <div class="row"><button>Apply filters</button><a href="browse.php?format=<?=$format?>" class="under">Reset</a></div>
    </form>
    <div>
        <div id="compareBar" hidden><span id="compareTotal"></span><button type="button" id="compareNow">Compare</button><button type="button" id="clearCompare" class="light">Clear</button></div>
        <div id="results" aria-live="polite"><?php require __DIR__ . "/results.php"; ?></div>
    </div>
</div>

<?php require __DIR__ . "/footer.php"; ?>
