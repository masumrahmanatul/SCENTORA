<?php
// Protected customer profile page
session_start();

if (!isset($_SESSION["id"])) {
    header("Location: Auth.php");
    exit();
}

require_once __DIR__ . "/models/db.php";

$id = $_SESSION["id"];
$sql = "SELECT full_name, email, phone, user_role, created_at FROM users WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Could not load profile.");
}

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $fullName, $email, $phone, $userRole, $createdAt);

if (!mysqli_stmt_fetch($stmt)) {
    mysqli_stmt_close($stmt);
    $_SESSION = array();
    session_destroy();
    header("Location: Auth.php");
    exit();
}
mysqli_stmt_close($stmt);
?>
<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SCENTORA - My Profile</title>
    <link rel="stylesheet" href="Common.css">
    <link rel="stylesheet" href="Profile.css">
    <style>
        #serverProfile { max-width: 650px; margin: 35px auto; padding: 25px; background: white; border: 2px solid #390002; border-radius: 10px; }
        #serverProfile table { width: 100%; border-collapse: collapse; }
        #serverProfile td { padding: 12px; border-bottom: 1px solid #ddd; }
        #serverProfile td:first-child { font-weight: bold; width: 35%; }
        #serverProfile .actions { margin-top: 22px; display: flex; gap: 12px; flex-wrap: wrap; }
        #serverProfile .actions a { display: inline-block; padding: 10px 16px; background: #390002; color: white; text-decoration: none; border-radius: 4px; }
    </style>
</head>
<body>
    <div id="header">
        <h1>SCENTORA</h1>
        <div id="menu">
            <button onclick="window.location.href='Main.html'">Home</button>
            <button onclick="window.location.href='Browse.html'">Shop</button>
            <button onclick="window.location.href='Browse.html'">Decants</button>
            <button onclick="window.location.href='Suggest.html'">Suggest by Notes</button>
            <button onclick="window.location.href='Quiz.html'">Quiz</button>
            <button onclick="window.location.href='Feed.html'">Fragrance Feed</button>
            <button onclick="window.location.href='Orders.html'">Orders</button>
            <button onclick="window.location.href='Profile.php'">Profile</button>
            <button onclick="window.location.href='Cart.html'">Cart</button>
        </div>
    </div>

    <div id="serverProfile">
        <h2>My Profile</h2>
        <p>Welcome, <?php echo htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8'); ?>!</p>
        <table>
            <tr><td>Full Name</td><td><?php echo htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8'); ?></td></tr>
            <tr><td>Email</td><td><?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?></td></tr>
            <tr><td>Phone</td><td><?php echo htmlspecialchars($phone, ENT_QUOTES, 'UTF-8'); ?></td></tr>
            <tr><td>Account Type</td><td><?php echo htmlspecialchars($userRole, ENT_QUOTES, 'UTF-8'); ?></td></tr>
            <tr><td>Registered</td><td><?php echo htmlspecialchars($createdAt, ENT_QUOTES, 'UTF-8'); ?></td></tr>
        </table>
        <div class="actions">
            <a href="logout.php">Log Out</a>
            <a href="Main.html">Continue Shopping</a>
        </div>
    </div>
</body>
</html>
