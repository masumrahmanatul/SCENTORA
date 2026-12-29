<?php
require_once __DIR__ . "/queries.php";

class Order
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public $next = [
        "Processing" => ["Shipped","Cancelled"],
        "Shipped" => ["Delivered","Cancelled"],
        "Delivered" => [],
        "Cancelled" => []
    ];

    public function history($user, $status = "", $search = "")
    {
        $sql = "SELECT o.*,u.email,
            (SELECT SUM(quantity) FROM order_items WHERE order_id=o.id) AS units,
            o.delivery_fee + (SELECT SUM(unit_price*quantity) FROM order_items WHERE order_id=o.id) AS total
            FROM orders o JOIN users u ON o.user_id=u.id WHERE 1=1";
        $values = [];
        if ($user) {
            $sql .= " AND o.user_id=?";
            $values[] = $user;
        }
        if ($status != "") {
            $sql .= " AND o.status=?";
            $values[] = $status;
        }
        if ($search != "") {
            $like = "%" . $search . "%";
            $sql .= " AND (u.email LIKE ? OR o.recipient_name LIKE ? OR o.id LIKE ?)";
            $values[] = $like;
            $values[] = $like;
            $values[] = $like;
        }
        return getRows($this->conn, $sql . " ORDER BY o.id DESC", $values);
    }

    public function lines($order)
    {
        return getRows($this->conn, "SELECT i.*,s.volume_ml,s.format,p.name,p.image_path
            FROM order_items i JOIN perfume_sizes s ON s.id=i.size_id
            JOIN perfumes p ON p.id=s.perfume_id WHERE i.order_id=? ORDER BY i.size_id", [$order]);
    }

    public function setStatus($id, $status)
    {
        mysqli_begin_transaction($this->conn);
        $order = getRow($this->conn, "SELECT status FROM orders WHERE id=? FOR UPDATE", [$id]);
        if (!$order || !in_array($status, $this->next[$order["status"]], true)) {
            mysqli_rollback($this->conn);
            return false;
        }
        if ($status == "Cancelled") {
            foreach ($this->lines($id) as $line) {
                saveQuery($this->conn, "UPDATE perfume_sizes SET stock_qty=stock_qty+? WHERE id=?", [$line["quantity"],$line["size_id"]]);
            }
        }
        saveQuery($this->conn, "UPDATE orders SET status=? WHERE id=?", [$status,$id]);
        mysqli_commit($this->conn);
        return true;
    }
}
