<?php require __DIR__ . "/header.php"; ?>

<?php require __DIR__ . "/adminNav.php"; ?>
<div class="section-head"><h1><?=e($title)?></h1><a class="more" href="<?=e($back)?>">Back to list →</a></div>
<form method="post" enctype="multipart/form-data" action="edit.php" class="panel editor stack">
    <?php csrf(); ?>
    <input type="hidden" name="id" value="<?=$id?>">
    <input type="hidden" name="section" value="<?=$section?>">
    <input type="hidden" name="perfume" value="<?=$pid?>">
    <?php if ($section == "customers") { ?>
        <?php require __DIR__ . "/accountFields.php"; ?>
    <?php } elseif ($section == "perfumes") { ?>
        <div class="pair">
            <label>Perfume name<input name="name" value="<?=e($name)?>" maxlength="150" required></label>
            <label>Brand<select name="brand_id" required><option value="">Choose a brand</option>
            <?php foreach ($brands as $brand) { ?><option value="<?=$brand["id"]?>" <?=valueOf("brand_id")==$brand["id"] ? "selected" : ""?>><?=e($brand["name"])?></option><?php } ?>
            </select></label>
        </div>
        <div class="pair">
        <?php foreach (["family"=>$families,"gender"=>$genders,"season"=>$seasons,"occasion"=>$occasions,"projection"=>$strengths] as $key=>$options) { ?>
            <label><?=ucfirst($key)?><select name="<?=$key?>" required>
                <?php foreach ($options as $option) { ?><option <?=valueOf($key)==$option ? "selected" : ""?>><?=e($option)?></option><?php } ?>
            </select></label>
        <?php } ?>
        <label>Longevity<input name="longevity" maxlength="60" placeholder="6 to 8 hours" value="<?=e(valueOf('longevity'))?>" required></label>
        </div>
        <label>Description<textarea name="description" rows="4" required><?=e(valueOf("description"))?></textarea></label>
        <div class="triplet">
        <?php foreach ($layers as $layer=>$ids) { ?>
            <label><?=$layer?> notes
                <select name="<?=$layer?>[]" multiple size="8">
                    <?php foreach ($notes as $note) { ?><option value="<?=$note["id"]?>" <?=in_array($note["id"],$ids) ? "selected" : ""?>><?=e($note["name"])?></option><?php } ?>
                </select>
            </label>
        <?php } ?>
        </div>
        <small>Hold Ctrl to select several notes. Use Sizes &amp; stock to add bottles or decants.</small>
    <?php } elseif ($section == "sizes") { ?>
        <label>Perfume<select name="perfume_id" required><option value="">Choose a perfume</option>
        <?php foreach ($products as $item) { ?><option value="<?=$item["id"]?>" <?=valueOf("perfume_id",$pid)==$item["id"] ? "selected" : ""?>><?=e($item["name"])?></option><?php } ?>
        </select></label>
        <div class="pair">
            <label>Format<select name="format"><option>Bottle</option><option <?=valueOf("format")=="Decant" ? "selected" : ""?>>Decant</option></select></label>
            <label>Volume in ml<input name="volume_ml" type="number" min="1" max="65535" value="<?=e(valueOf('volume_ml'))?>" required></label>
            <label>Unit price in BDT<input name="price" type="number" min="0.01" max="99999999.99" step="0.01" value="<?=e(valueOf('price'))?>" required></label>
            <label>Stock in units<input name="stock_qty" type="number" min="0" max="1000000" value="<?=e(valueOf('stock_qty',0))?>" required></label>
        </div>
    <?php } elseif ($section == "articles") { ?>
        <label>Headline<input name="title" maxlength="200" value="<?=e(valueOf('title'))?>" required></label>
        <label>Category<select name="category_id" required>
        <?php foreach ($categories as $item) { ?><option value="<?=$item["id"]?>" <?=valueOf("category_id")==$item["id"] ? "selected" : ""?>><?=e($item["name"])?></option><?php } ?>
        </select></label>
        <label>Summary<textarea name="summary" rows="3" required><?=e(valueOf("summary"))?></textarea></label>
        <label>Article text<textarea name="body" rows="10" required><?=e(valueOf("body"))?></textarea></label>
        <label class="inline"><input type="checkbox" name="publish" <?=$published ? "checked" : ""?>> Publish on the feed</label>
    <?php } else { ?>
        <label>Name<input name="name" value="<?=e($name)?>" maxlength="<?=$section=='brands' ? 100 : 80?>" required></label>
    <?php } ?>
    <?php if ($section == "perfumes" || $section == "articles") { ?>
        <?php if (!empty($old["image_path"])) { ?><img src="../<?=e($old["image_path"])?>" class="thumb" alt="Current image"><?php } ?>
        <label>Image<input type="file" name="photo" accept="image/jpeg,image/png" <?=$section=="perfumes" && !$id ? "required" : ""?>><small>JPEG or PNG up to 2 MB. Leave blank to keep the current image.</small></label>
    <?php } ?>
    <?php if ($section == "perfumes" || $section == "sizes") { ?>
        <label class="inline"><input type="checkbox" name="is_active" <?=$active ? "checked" : ""?>> Active in the shop</label>
    <?php } ?>
    <div class="row"><button>Save changes</button><a href="<?=e($back)?>">Cancel</a></div>
</form>

<?php require __DIR__ . "/footer.php"; ?>
