<?php
require_once __DIR__ . "/queries.php";

class Review
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function forPerfume($pid)
    {
        return getRows($this->conn, "SELECT r.*,u.full_name FROM reviews r JOIN users u ON r.user_id=u.id
            WHERE r.perfume_id=? ORDER BY r.created_at DESC", [$pid]);
    }

    public function save($uid, $pid, $rating, $comment)
    {
        saveQuery($this->conn, "INSERT INTO reviews (user_id,perfume_id,rating,comment) VALUES (?,?,?,?)
            ON DUPLICATE KEY UPDATE rating=?,comment=?,created_at=NOW()",
            [$uid,$pid,$rating,$comment,$rating,$comment]);
    }

    public function remove($uid, $pid)
    {
        saveQuery($this->conn, "DELETE FROM reviews WHERE user_id=? AND perfume_id=?", [$uid,$pid]);
    }
}
