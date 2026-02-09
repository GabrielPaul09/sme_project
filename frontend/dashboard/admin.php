<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1) {
    die("Access denied. Admins only.");
}
?>

<h1>Admin Dashboard</h1>
<p>Welcome, <?php echo $_SESSION['fullname']; ?></p>
<a href="../backend/api/logout.php">Logout</a>
