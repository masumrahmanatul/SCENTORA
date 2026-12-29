<?php
require_once __DIR__ . "/queries.php";

class Article
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function categories()
    {
        return getRows($this->conn, "SELECT * FROM article_categories ORDER BY name");
    }

    public function published($category = 0, $id = 0)
    {
        $sql = "SELECT a.*,c.name AS category FROM articles a
            JOIN article_categories c ON a.category_id=c.id WHERE a.published_at<=NOW()";
        $values = [];
        if ($category) {
            $sql .= " AND a.category_id=?";
            $values[] = $category;
        }
        if ($id) {
            $sql .= " AND a.id=?";
            $values[] = $id;
        }
        return getRows($this->conn, $sql . " ORDER BY a.published_at DESC,a.id DESC", $values);
    }
}
