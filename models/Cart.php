<?php
require_once __DIR__ . "/queries.php";

class Cart
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public $delivery = 100;

    public function items($user, $lock = false)
    {
        $sql = "SELECT c.size_id,c.quantity,s.price,s.stock_qty,s.volume_ml,s.format,s.perfume_id,
            s.is_active AS available,p.is_active AS listed,p.name,p.image_path,b.name AS brand
            FROM cart c JOIN perfume_sizes s ON c.size_id=s.id
            JOIN perfumes p ON s.perfume_id=p.id JOIN brands b ON p.brand_id=b.id
            WHERE c.user_id=? ORDER BY c.size_id";
        if ($lock) {
            $sql .= " FOR UPDATE";
        }
        return getRows($this->conn, $sql, [$user]);
    }

    public function change($user, $size, $quantity, $action)
    {
        if ($action == "remove") {
            saveQuery($this->conn, "DELETE FROM cart WHERE user_id=? AND size_id=?", [$user,$size]);
            return "";
        }
        if ($quantity < 1 || $quantity > 999) {
            return "Choose a quantity between 1 and 999.";
        }
        mysqli_begin_transaction($this->conn);
        $option = getRow($this->conn, "SELECT s.stock_qty FROM perfume_sizes s JOIN perfumes p ON s.perfume_id=p.id
            WHERE s.id=? AND p.is_active=1 AND s.is_active=1 FOR UPDATE", [$size]);
        $row = getRow($this->conn, "SELECT quantity FROM cart WHERE user_id=? AND size_id=? FOR UPDATE", [$user,$size]);
        if ($action == "add" && $row) {
            $quantity += $row["quantity"];
        }
        if (!$option || $quantity > $option["stock_qty"] || $quantity > 999 || ($action == "set" && !$row)) {
            mysqli_rollback($this->conn);
            return "This quantity is unavailable. Check the stock and your cart.";
        }
        if ($row) {
            saveQuery($this->conn, "UPDATE cart SET quantity=? WHERE user_id=? AND size_id=?", [$quantity,$user,$size]);
        } else {
            saveQuery($this->conn, "INSERT INTO cart (user_id,size_id,quantity) VALUES (?,?,?)", [$user,$size,$quantity]);
        }
        mysqli_commit($this->conn);
        return "";
    }

    public function summary($items)
    {
        $subtotal = 0;
        $count = 0;
        $available = count($items) > 0;
        $details = [];
        foreach ($items as $item) {
            $count += $item["quantity"];
            $subtotal += round($item["price"] * 100) * $item["quantity"];
            if (!$item["listed"] || !$item["available"] || $item["quantity"] > $item["stock_qty"]) {
                $available = false;
            }
            $details[] = [$item["size_id"],$item["quantity"],$item["price"],$item["volume_ml"],$item["format"],$item["name"]];
        }
        return ["count"=>$count,"available"=>$available,"subtotal"=>$subtotal/100,
            "delivery"=>$this->delivery,"total"=>$subtotal/100 + $this->delivery,
            "version"=>hash("sha256", json_encode([$details,$this->delivery]))];
    }

    public function placeOrder($user, $name, $phone, $address, $payment, $version)
    {
        mysqli_begin_transaction($this->conn);
        $items = $this->items($user, true);
        $summary = $this->summary($items);
        if (!$summary["available"] || !hash_equals($summary["version"], $version)) {
            mysqli_rollback($this->conn);
            return 0;
        }
        saveQuery($this->conn, "INSERT INTO orders (user_id,recipient_name,delivery_phone,delivery_address,delivery_fee,payment_method)
            VALUES (?,?,?,?,?,?)", [$user,$name,$phone,$address,$this->delivery,$payment]);
        $id = mysqli_insert_id($this->conn);
        foreach ($items as $item) {
            $changed = saveQuery($this->conn, "UPDATE perfume_sizes SET stock_qty=stock_qty-?
                WHERE id=? AND stock_qty>=? AND is_active=1", [$item["quantity"],$item["size_id"],$item["quantity"]]);
            if ($changed != 1) {
                mysqli_rollback($this->conn);
                return 0;
            }
            saveQuery($this->conn, "INSERT INTO order_items (order_id,size_id,quantity,unit_price) VALUES (?,?,?,?)",
                [$id,$item["size_id"],$item["quantity"],$item["price"]]);
            saveQuery($this->conn, "DELETE FROM cart WHERE user_id=? AND size_id=?", [$user,$item["size_id"]]);
        }
        mysqli_commit($this->conn);
        return $id;
    }
}
