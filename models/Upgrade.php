<?php
require_once __DIR__ . "/User.php";

class Upgrade
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public $tables = ["users","brands","notes","perfumes","perfume_notes","perfume_sizes",
        "preferences","wishlist","reviews","cart","orders","order_items","article_categories","articles"];

    public function countRecords($table)
    {
        if (!in_array($table, $this->tables, true)) {
            return 0;
        }
        $sql = "SELECT COUNT(*) AS total FROM " . $table;
        $row = getRow($this->conn, $sql);
        return $row["total"];
    }

    public function countLinks()
    {
        $sql = "SELECT COUNT(*) AS total FROM information_schema.KEY_COLUMN_USAGE
                WHERE TABLE_SCHEMA=DATABASE() AND REFERENCED_TABLE_NAME IS NOT NULL";
        $row = getRow($this->conn, $sql);
        return $row["total"];
    }

    public function perfumeImages()
    {
        return getRows($this->conn, "SELECT image_path FROM perfumes");
    }

    public function tableNames()
    {
        $list = [];
        $result = mysqli_query($this->conn, "SHOW TABLES");
        while ($row = mysqli_fetch_row($result)) {
            $list[] = $row[0];
        }
        return $list;
    }

    public function checkUsers()
    {
        if (!in_array("users", $this->tableNames())) {
            return "The R4 users table is missing in scentora_db. Check that you opened the correct XAMPP installation.";
        }
        $columns = getRows($this->conn, "SHOW COLUMNS FROM users");
        $names = array_column($columns, "Field");
        foreach (["id","full_name","email","phone","password","user_role","created_at"] as $column) {
            if (!in_array($column, $names)) {
                return "The existing users table is missing " . $column . ". Your data has not been changed.";
            }
        }
        $table = getRow($this->conn, "SHOW TABLE STATUS LIKE 'users'");
        if (strtolower($table["Engine"]) != "innodb") {
            return "The users table must use InnoDB to link the new tables.";
        }
        return "";
    }

    public function ready()
    {
        return count(array_diff($this->tables, $this->tableNames())) == 0
            && getRow($this->conn, "SELECT id FROM users WHERE user_role='admin' LIMIT 1")
            && (getRow($this->conn, "SELECT id FROM brands LIMIT 1") || getRow($this->conn, "SELECT id FROM article_categories LIMIT 1"));
    }

    public function install($name, $email, $phone, $password)
    {
        $old = $this->tableNames();
        foreach ($this->tables as $table) {
            if ($table != "users" && in_array($table, $old) && getRow($this->conn, "SELECT 1 FROM " . $table . " LIMIT 1")) {
                return "The table " . $table . " already has data. No existing records were replaced.";
            }
        }
        $id = getRow($this->conn, "SHOW COLUMNS FROM users LIKE 'id'");
        if (!preg_match('/^(tinyint|smallint|mediumint|int|bigint)(\\([0-9]+\\))?( unsigned)?$/i', $id["Type"])) {
            return "The existing user ID has an unexpected type. This update needs a numeric ID.";
        }
        $sql = file_get_contents(__DIR__ . "/../database/scentora.sql");
        $seed = file_get_contents(__DIR__ . "/../database/catalogue.sql");
        if (!$sql || !$seed) {
            return "Extract the complete SCENTORA folder including both SQL files.";
        }
        foreach (["user_id","author_id"] as $key) {
            $sql = str_replace($key . " INT UNSIGNED", $key . " " . $id["Type"], $sql);
        }
        foreach (explode(";", $sql) as $statement) {
            if (trim($statement) != "") {
                mysqli_query($this->conn, $statement);
            }
        }
        mysqli_begin_transaction($this->conn);
        $admin = getRow($this->conn, "SELECT id FROM users WHERE user_role='admin' ORDER BY id LIMIT 1");
        if ($admin) {
            $author = $admin["id"];
        } else {
            $users = new User($this->conn);
            $author = $users->addAdmin($name, $email, $phone, $password);
        }
        $seed = str_replace("@author", (int)$author, $seed);
        foreach (explode(";", $seed) as $statement) {
            if (trim($statement) != "") {
                mysqli_query($this->conn, $statement);
            }
        }
        mysqli_commit($this->conn);
        return "";
    }
}
