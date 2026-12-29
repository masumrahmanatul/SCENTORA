<?php
require_once __DIR__ . "/queries.php";

class Perfume
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function allNotes()
    {
        return getRows($this->conn, "SELECT * FROM notes ORDER BY name");
    }

    public function brands()
    {
        return getRows($this->conn, "SELECT * FROM brands ORDER BY name");
    }

    public function search($text = "", $id = 0)
    {
        $sql = "SELECT p.*,b.name AS brand,
            (SELECT ROUND(AVG(rating),1) FROM reviews WHERE perfume_id=p.id) AS rating,
            (SELECT COUNT(*) FROM reviews WHERE perfume_id=p.id) AS review_count
            FROM perfumes p JOIN brands b ON b.id=p.brand_id WHERE p.is_active=1";
        $values = [];
        if ($text !== "") {
            $sql .= " AND (p.name LIKE ? OR b.name LIKE ? OR p.family LIKE ? OR p.id IN
                (SELECT pn.perfume_id FROM perfume_notes pn JOIN notes n ON n.id=pn.note_id WHERE n.name LIKE ?))";
            $like = "%" . $text . "%";
            $values = [$like,$like,$like,$like];
        }
        if ($id) {
            $sql .= " AND p.id=?";
            $values[] = $id;
        }
        $rows = getRows($this->conn, $sql . " ORDER BY p.id DESC", $values);
        $products = [];
        foreach ($rows as $row) {
            $row["sizes"] = [];
            $row["notes"] = [];
            $row["layers"] = ["Top" => [], "Heart" => [], "Base" => []];
            $products[$row["id"]] = $row;
        }
        $sizes = getRows($this->conn, "SELECT * FROM perfume_sizes WHERE is_active=1 ORDER BY format,volume_ml");
        foreach ($sizes as $size) {
            $key = $size["perfume_id"];
            if (isset($products[$key])) {
                $products[$key]["sizes"][] = $size;
            }
        }
        $notes = getRows($this->conn, "SELECT pn.*,n.name FROM perfume_notes pn JOIN notes n ON n.id=pn.note_id ORDER BY n.name");
        foreach ($notes as $note) {
            $key = $note["perfume_id"];
            if (isset($products[$key])) {
                $products[$key]["notes"][$note["note_id"]] = $note["name"];
                $products[$key]["layers"][$note["layer"]][] = $note["name"];
            }
        }
        return $products;
    }

    public function find($id)
    {
        if ($id < 1) {
            return null;
        }
        $items = $this->search("", $id);
        return $items[$id] ?? null;
    }

    public function options($product, $format, $min = "", $max = "")
    {
        $list = [];
        foreach ($product["sizes"] as $size) {
            if ($size["format"] != $format) {
                continue;
            }
            if (($min !== "" && $size["price"] < $min) || ($max !== "" && $size["price"] > $max)) {
                continue;
            }
            $list[] = $size;
        }
        usort($list, function ($a, $b) {
            if (($a["stock_qty"] > 0) != ($b["stock_qty"] > 0)) {
                return $a["stock_qty"] > 0 ? -1 : 1;
            }
            return $a["price"] <=> $b["price"];
        });
        return $list;
    }

    public function filter($products, $filters, $format, $min, $max, $sort)
    {
        $list = [];
        foreach ($products as $product) {
            $match = true;
            foreach ($filters as $field => $choices) {
                if (count($choices) && !in_array($product[$field], $choices)) {
                    if ($field != "gender" || $product["gender"] != "Unisex") {
                        $match = false;
                    }
                }
            }
            $options = $this->options($product, $format, $min, $max);
            if ($match && $options) {
                $product["offer"] = $options[0];
                $list[] = $product;
            }
        }
        if ($sort == "low" || $sort == "high") {
            usort($list, function ($a, $b) use ($sort) {
                $order = $a["offer"]["price"] <=> $b["offer"]["price"];
                return $sort == "low" ? $order : -$order;
            });
        }
        if ($sort == "rating") {
            usort($list, function ($a, $b) {
                return $b["rating"] <=> $a["rating"];
            });
        }
        return $list;
    }

    public function recommendations($picked, $quiz)
    {
        $list = [];
        foreach ($this->search() as $product) {
            $options = $this->options($product, "Bottle");
            if (!$options || !$options[0]["stock_qty"]) {
                $options = $this->options($product, "Decant");
            }
            if (!$options || !$options[0]["stock_qty"]) {
                continue;
            }
            $product["offer"] = $options[0];
            if (count($picked)) {
                $matches = array_intersect(array_keys($product["notes"]), $picked);
                if (!$matches) {
                    continue;
                }
                $names = [];
                foreach ($matches as $id) {
                    $names[] = $product["notes"][$id];
                }
                $product["matched"] = implode(", ", $names);
                $product["score"] = round(100 * count($matches) / count($picked));
            } else {
                $score = 0;
                foreach (["family","occasion","projection","season"] as $key) {
                    if ($product[$key] == $quiz[$key]) {
                        $score += 20;
                    }
                }
                if ($product["offer"]["price"] <= $quiz["budget"]) {
                    $score += 20;
                }
                $product["score"] = $score;
            }
            $list[] = $product;
        }
        usort($list, function ($a, $b) {
            if ($a["score"] == $b["score"]) {
                return $a["offer"]["price"] <=> $b["offer"]["price"];
            }
            return $b["score"] <=> $a["score"];
        });
        return $list;
    }
}
