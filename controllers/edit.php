<?php
require __DIR__ . "/adminCommon.php";
require_once __DIR__ . "/../models/Article.php";
$id = (int)field("id");
if ($section == "reviews") {
    go($back);
}
$old = $id ? $admin->getRow($section, $id) : [];
if ($id && !$old) {
    problem("This entry no longer exists.", 404);
}
function valueOf($key, $default = "")
{
    global $old, $isPost;
    return $isPost ? field($key) : ($old[$key] ?? $default);
}

function picture($existing, $articleCover = false)
{
    if (!isset($_FILES["photo"]) || $_FILES["photo"]["error"] == UPLOAD_ERR_NO_FILE) {
        return $existing;
    }
    $file = $_FILES["photo"];
    if ($file["error"] != UPLOAD_ERR_OK || $file["size"] > 2000000) {
        problem("Select a JPEG or PNG image under 2 MB.");
    }
    $info = @getimagesize($file["tmp_name"]);
    if (!$info || !in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG])) {
        problem("Choose a valid JPEG or PNG image.");
    }
    if ($articleCover && ($info[0] > 6000 || $info[1] > 6000)) {
        problem("Article covers can be up to 6,000 pixels per side.");
    }
    $ext = $info[2] == IMAGETYPE_JPEG ? ".jpg" : ".png";
    $path = "images/uploads/" . bin2hex(random_bytes(16)) . $ext;
    if (!move_uploaded_file($file["tmp_name"], __DIR__ . "/../" . $path)) {
        problem("Could not save the image. Check the images/uploads folder.");
    }
    return $path;
}

$name = valueOf("name");
$active = $isPost ? (int)isset($_POST["is_active"]) : ($old["is_active"] ?? 1);
$published = $isPost ? isset($_POST["publish"]) : !empty($old["published_at"]);
if ($section == "customers") {
    $name = $isPost ? field("fullName") : ($old["full_name"] ?? "");
    $email = strtolower(valueOf("email"));
    $phone = valueOf("phone");
}
if ($section == "perfumes") {
    $brands = $perfumes->brands();
    $notes = $perfumes->allNotes();
    $layers = ["Top"=>[], "Heart"=>[], "Base"=>[]];
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        foreach ($layers as $layer => $ids) {
            $layers[$layer] = array_intersect(array_column($notes, "id"), choices($layer));
        }
    } elseif ($id) {
        foreach ($admin->perfumeNotes($id) as $entry) {
            $layers[$entry["layer"]][] = $entry["note_id"];
        }
    }
}
if ($section == "sizes") {
    $products = $admin->perfumeList();
}
if ($section == "articles") {
    $journal = new Article($conn);
    $categories = $journal->categories();
}
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if ($section == "customers") {
        $error = validAccount($name, $email, $phone);
        $other = $users->findByEmail($email);
        if ($other && $other["id"] != $id) {
            $error = "An account already uses that email.";
        }
        if (!$id && !$error) {
            $error = validPassword(secret("password"), secret("confirmPassword"));
        }
        if (!$error) {
            if ($id) {
                $users->edit($id, $name, $email, $phone);
            } else {
                $users->register($name, $email, $phone, secret("password"));
            }
        }
    } elseif (in_array($section, ["brands","notes","categories"])) {
        if ($name === "" || strlen($name) > ($section == "brands" ? 100 : 80)) {
            $error = "Enter a valid name.";
        } else {
            $admin->saveLabel($section, $id, $name);
        }
    } elseif ($section == "perfumes") {
        $brand = (int)field("brand_id");
        if (!in_array($brand, array_column($brands, "id")) || $name === "" || strlen($name)>150 ||
            !in_array(field("family"), $families) || !in_array(field("gender"), $genders) ||
            !in_array(field("season"), $seasons) || !in_array(field("occasion"), $occasions) ||
            !in_array(field("projection"), $strengths) || field("longevity")==="" || strlen(field("longevity"))>60 ||
            field("description")==="" || strlen(field("description"))>12000) {
            $error = "Complete the perfume details and choose a valid brand.";
        } else {
            $path = picture($old["image_path"] ?? "");
            if (!$path) {
                $error = "Choose an image for this perfume.";
            } else {
                $values = [$brand,$name,field("family"),field("gender"),field("season"),field("occasion"),
                    field("projection"),field("longevity"),field("description"),$path,$active];
                $newId = $admin->savePerfume($id, $values, $layers);
                if (!$id) {
                    go("edit.php?section=sizes&perfume=" . $newId, "Perfume created. Add a size, price and stock to list it in the shop.");
                }
            }
        }
    } elseif ($section == "sizes") {
        $productId = (int)field("perfume_id");
        $volume = field("volume_ml");
        $stock = field("stock_qty");
        $price = field("price");
        if (!in_array($productId, array_column($products,"id")) || !in_array(field("format"), ["Bottle","Decant"]) ||
            !ctype_digit($volume) || $volume < 1 || $volume > 65535 ||
            !ctype_digit($stock) || $stock > 1000000 || !preg_match('/^[0-9]{1,8}([.][0-9]{1,2})?$/',$price) || $price <= 0) {
            $error = "Choose a perfume and enter a positive volume, a price and the available units.";
        } else {
            $error = $admin->saveSize($id, [$productId,field("format"),$volume,$price,$stock,$active]);
        }
    } elseif ($section == "articles") {
        $category = (int)field("category_id");
        if (!in_array($category, array_column($categories,"id")) || field("title")==="" || strlen(field("title"))>200 ||
            field("summary")==="" || strlen(field("summary"))>2000 || field("body")==="" || strlen(field("body"))>60000) {
            $error = "Complete the title, category, summary and article text.";
        } else {
            $path = picture($old["image_path"] ?? null, true);
            $date = $published ? ($old["published_at"] ?? date("Y-m-d H:i:s")) : null;
            $admin->saveArticle($id, $uid, [$category,field("title"),field("summary"),field("body"),$path,$date]);
        }
    }
    if (!$error) {
        go($back, "Changes saved.");
    }
}
$labels = ["customers"=>"customer","categories"=>"category","perfumes"=>"perfume","brands"=>"brand",
    "notes"=>"note","articles"=>"article","sizes"=>"size"];
$title = ($id ? "Edit " : "Add ") . $labels[$section];
$view = "edit";
require __DIR__ . "/../views/edit.php";
