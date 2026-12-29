<?php

require_once __DIR__ . "/queries.php";

class User
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function findById($id)
    {
        $sql = "SELECT id, full_name, email, phone, user_role, created_at
                FROM users WHERE id = ?";
        return getRow($this->conn, $sql, [$id]);
    }

    public function findByEmail($email)
    {
        $sql = "SELECT * FROM users WHERE email = ? LIMIT 1";
        $stmt = mysqli_prepare($this->conn, $sql);
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        mysqli_stmt_close($stmt);

        return mysqli_fetch_assoc($result);
    }

    public function login($email, $password)
    {
        $row = $this->findByEmail($email);

        if ($row && password_verify($password, $row["password"])) {
            unset($row["password"]);
            return $row;
        }

        return null;
    }

    private function insert($name, $email, $phone, $password, $role)
    {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (full_name, email, phone, password, user_role)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($this->conn, $sql);
        mysqli_stmt_bind_param($stmt, "sssss", $name, $email, $phone, $hash, $role);
        mysqli_stmt_execute($stmt);
        $id = mysqli_insert_id($this->conn);
        mysqli_stmt_close($stmt);

        return $id;
    }

    public function register($name, $email, $phone, $password)
    {
        return $this->insert($name, $email, $phone, $password, "customer");
    }

    public function addAdmin($name, $email, $phone, $password)
    {
        return $this->insert($name, $email, $phone, $password, "admin");
    }

    public function firstAdmin()
    {
        $sql = "SELECT id FROM users WHERE user_role = 'admin' ORDER BY id LIMIT 1";
        return getRow($this->conn, $sql);
    }

    public function storeReady()
    {
        $sql = "SELECT COUNT(*) AS total FROM information_schema.tables
                WHERE table_schema = DATABASE()
                AND table_name IN ('order_items','articles','cart','wishlist','perfumes','users')";
        $row = getRow($this->conn, $sql);

        return $row["total"] == 6 && $this->firstAdmin();
    }

    public function getAdmins()
    {
        $sql = "SELECT id, full_name, email, password FROM users
                WHERE user_role = 'admin' ORDER BY id";
        $result = mysqli_query($this->conn, $sql);
        $admins = [];

        while ($row = mysqli_fetch_assoc($result)) {
            $info = password_get_info($row["password"]);
            $row["needsReset"] = $info["algoName"] == "unknown";
            unset($row["password"]);
            $admins[] = $row;
        }

        return $admins;
    }

    public function resetAdminPassword($id, $password)
    {
        $sql = "SELECT password FROM users WHERE id = ? AND user_role = 'admin'";
        $row = getRow($this->conn, $sql, [$id]);

        if (!$row || password_get_info($row["password"])["algoName"] != "unknown") {
            return false;
        }

        if (hash_equals($row["password"], $password)) {
            return false;
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $sql = "UPDATE users SET password = ?
                WHERE id = ? AND user_role = 'admin' AND BINARY password = ?";

        return saveQuery($this->conn, $sql, [$hash, $id, $row["password"]]) == 1;
    }

    public function edit($id, $name, $email, $phone)
    {
        $sql = "UPDATE users SET full_name = ?, email = ?, phone = ? WHERE id = ?";
        return saveQuery($this->conn, $sql, [$name, $email, $phone, $id]);
    }

    public function changePassword($id, $password)
    {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $sql = "UPDATE users SET password = ? WHERE id = ?";
        return saveQuery($this->conn, $sql, [$hash, $id]);
    }

    public function cartCount($id)
    {
        $sql = "SELECT SUM(quantity) AS total FROM cart WHERE user_id = ?";
        $row = getRow($this->conn, $sql, [$id]);
        return (int)$row["total"];
    }

    public function savedNotes($id)
    {
        return getRows($this->conn, "SELECT n.id,n.name FROM notes n JOIN preferences p ON p.note_id=n.id
            WHERE p.user_id=? ORDER BY n.name", [$id]);
    }

    public function saveNotes($id, $notes)
    {
        mysqli_begin_transaction($this->conn);
        saveQuery($this->conn, "DELETE FROM preferences WHERE user_id=?", [$id]);
        foreach ($notes as $note) {
            saveQuery($this->conn, "INSERT INTO preferences (user_id,note_id) VALUES (?,?)", [$id,$note]);
        }
        mysqli_commit($this->conn);
    }

    public function wishlist($id)
    {
        $rows = getRows($this->conn, "SELECT perfume_id FROM wishlist WHERE user_id=? ORDER BY saved_at DESC", [$id]);
        return array_column($rows, "perfume_id");
    }

    public function changeWishlist($id, $perfume, $save)
    {
        if ($save) {
            saveQuery($this->conn, "INSERT INTO wishlist (user_id,perfume_id) VALUES (?,?)
                ON DUPLICATE KEY UPDATE saved_at=CURRENT_TIMESTAMP", [$id,$perfume]);
        } else {
            saveQuery($this->conn, "DELETE FROM wishlist WHERE user_id=? AND perfume_id=?", [$id,$perfume]);
        }
    }
}
