<?php

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = mysqli_connect("localhost", "root", "", "scentora_db");
    mysqli_set_charset($conn, "utf8mb4");
    mysqli_query($conn, "SET time_zone = '+06:00'");
} catch (mysqli_sql_exception $error) {
    http_response_code(503);
    die("SCENTORA cannot reach scentora_db. Start MySQL in XAMPP and check models/db.php.");
}
