<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 3) {
    die("Access denied. Customers only.");
}
?>

<h1>Customer Dashboard</h1>
<p>Welcome, <?php echo $_SESSION['fullname']; ?></p>
<a href="../backend/api/logout.php">Logout</a>
