<?php if ($story["image_path"]) { ?>
    <img class="photo" src="../<?=e($story["image_path"])?>" alt="">
<?php } else { ?>
    <div class="photo scene<?=1 + (($story["category_id"]-1)%4)?>"></div>
<?php } ?>
