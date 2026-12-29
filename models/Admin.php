<?php
require_once __DIR__ . "/queries.php";

class Admin
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public $sections = [
        "customers"=>"Customers", "perfumes"=>"Perfumes", "brands"=>"Brands",
        "notes"=>"Notes", "sizes"=>"Sizes & stock", "articles"=>"Articles",
        "categories"=>"Feed categories", "reviews"=>"Reviews"
    ];
    public $tables = [
        "customers"=>"users", "perfumes"=>"perfumes", "brands"=>"brands", "notes"=>"notes",
        "sizes"=>"perfume_sizes", "articles"=>"articles", "categories"=>"article_categories",
        "reviews"=>"reviews"
    ];

    public function lowStock()
    {
        $sql = "SELECT s.*, p.name FROM perfume_sizes s
                JOIN perfumes p ON p.id = s.perfume_id
                WHERE s.stock_qty <= 3 AND s.is_active = 1
                ORDER BY s.stock_qty LIMIT 6";
        return getRows($this->conn, $sql);
    }

    public function perfumeNotes($id)
    {
        $sql = "SELECT * FROM perfume_notes WHERE perfume_id = ?";
        return getRows($this->conn, $sql, [$id]);
    }

    public function perfumeList()
    {
        $sql = "SELECT p.id, CONCAT(b.name,' · ',p.name) AS name FROM perfumes p
                JOIN brands b ON b.id = p.brand_id ORDER BY p.name";
        return getRows($this->conn, $sql);
    }

    public function totals()
    {
        return getRow($this->conn, "SELECT
            (SELECT COUNT(*) FROM users WHERE user_role='customer') AS customers,
            (SELECT COUNT(*) FROM perfumes WHERE is_active=1) AS perfumes,
            (SELECT COUNT(*) FROM orders WHERE status='Processing') AS pending,
            (SELECT COUNT(*) FROM perfume_sizes WHERE stock_qty<=3 AND is_active=1) AS low_stock");
    }

    public function search($section, $search, $pid = 0)
    {
        $queries = [
            "customers"=>"SELECT id,full_name AS label,email AS detail,phone AS extra FROM users WHERE user_role='customer'",
            "perfumes"=>"SELECT p.id,p.name AS label,b.name AS detail,IF(p.is_active=1,'Listed','Hidden') AS extra
                FROM perfumes p JOIN brands b ON b.id=p.brand_id",
            "sizes"=>"SELECT s.id,p.name AS label,CONCAT(s.volume_ml,' ml ',s.format,' · BDT ',s.price) AS detail,
                CONCAT(s.stock_qty,' units',IF(s.is_active=1,'',' · Retired')) AS extra
                FROM perfume_sizes s JOIN perfumes p ON p.id=s.perfume_id",
            "articles"=>"SELECT a.id,a.title AS label,c.name AS detail,
                IF(a.published_at IS NULL,'Draft','Published') AS extra FROM articles a JOIN article_categories c ON c.id=a.category_id",
            "reviews"=>"SELECT r.perfume_id AS id,r.user_id,p.name AS label,r.comment AS detail,
                CONCAT(u.full_name,' · ',r.rating,'/5') AS extra FROM reviews r JOIN perfumes p ON r.perfume_id=p.id JOIN users u ON u.id=r.user_id",
            "notes"=>"SELECT id,name AS label,'' AS detail,'' AS extra FROM notes",
            "categories"=>"SELECT id,name AS label,'' AS detail,'' AS extra FROM article_categories",
            "brands"=>"SELECT id,name AS label,'' AS detail,'' AS extra FROM brands"
        ];
        $sql = $queries[$section];
        $params = [];
        if ($section == "sizes" && $pid) {
            $sql .= " WHERE s.perfume_id=?";
            $params[] = $pid;
        }
        $sql = "SELECT * FROM (" . $sql . ") AS records WHERE
            label LIKE ? OR detail LIKE ? OR extra LIKE ? OR id LIKE ? ORDER BY id DESC";
        for ($i=0; $i<4; $i++) {
            $params[] = "%" . $search . "%";
        }
        return selectQuery($this->conn, $sql, $params);
    }

    public function getRow($section, $id)
    {
        if ($section == "customers") {
            return getRow($this->conn, "SELECT id,email,full_name,phone FROM users WHERE id=? AND user_role='customer'", [$id]);
        }
        $table = $this->tables[$section];
        return getRow($this->conn, "SELECT * FROM " . $table . " WHERE id=?", [$id]);
    }

    public function saveLabel($section, $id, $name)
    {
        $table = $this->tables[$section];
        if ($id) {
            saveQuery($this->conn, "UPDATE " . $table . " SET name=? WHERE id=?", [$name,$id]);
        } else {
            saveQuery($this->conn, "INSERT INTO " . $table . " (name) VALUES (?)", [$name]);
        }
    }

    public function savePerfume($id, $values, $notes)
    {
        mysqli_begin_transaction($this->conn);
        if ($id) {
            $values[] = $id;
            saveQuery($this->conn, "UPDATE perfumes SET brand_id=?,name=?,family=?,gender=?,season=?,occasion=?,
                projection=?,longevity=?,description=?,image_path=?,is_active=? WHERE id=?", $values);
        } else {
            saveQuery($this->conn, "INSERT INTO perfumes (brand_id,name,family,gender,season,occasion,projection,longevity,description,image_path,is_active)
                VALUES (?,?,?,?,?,?,?,?,?,?,?)", $values);
            $id = mysqli_insert_id($this->conn);
        }
        saveQuery($this->conn, "DELETE FROM perfume_notes WHERE perfume_id=?", [$id]);
        foreach ($notes as $layer => $ids) {
            foreach ($ids as $note) {
                saveQuery($this->conn, "INSERT INTO perfume_notes (perfume_id,note_id,layer) VALUES (?,?,?)", [$id,$note,$layer]);
            }
        }
        mysqli_commit($this->conn);
        return $id;
    }

    public function saveSize($id, $values)
    {
        if ($id) {
            $old = getRow($this->conn, "SELECT * FROM perfume_sizes WHERE id=?", [$id]);
            if ($values[0] != $old["perfume_id"] || $values[1] != $old["format"] || $values[2] != $old["volume_ml"]) {
                if (getRow($this->conn, "SELECT size_id FROM order_items WHERE size_id=? LIMIT 1", [$id])) {
                    return "An order uses this size. Retire it and add the new size separately.";
                }
            }
            $values[] = $id;
            saveQuery($this->conn, "UPDATE perfume_sizes SET perfume_id=?,format=?,volume_ml=?,price=?,stock_qty=?,is_active=? WHERE id=?", $values);
        } else {
            saveQuery($this->conn, "INSERT INTO perfume_sizes (perfume_id,format,volume_ml,price,stock_qty,is_active) VALUES (?,?,?,?,?,?)", $values);
        }
        return "";
    }

    public function saveArticle($id, $author, $values)
    {
        if ($id) {
            $values[] = $id;
            saveQuery($this->conn, "UPDATE articles SET category_id=?,title=?,summary=?,body=?,image_path=?,published_at=? WHERE id=?", $values);
        } else {
            $values[] = $author;
            saveQuery($this->conn, "INSERT INTO articles (category_id,title,summary,body,image_path,published_at,author_id) VALUES (?,?,?,?,?,?,?)", $values);
        }
    }

    public function remove($section, $id, $user)
    {
        if ($section == "customers") {
            return saveQuery($this->conn, "DELETE FROM users WHERE id=? AND user_role='customer'", [$id]);
        }
        if ($section == "reviews") {
            return saveQuery($this->conn, "DELETE FROM reviews WHERE perfume_id=? AND user_id=?", [$id,$user]);
        }
        $table = $this->tables[$section];
        return saveQuery($this->conn, "DELETE FROM " . $table . " WHERE id=?", [$id]);
    }
}
