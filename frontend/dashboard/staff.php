<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 2) {
    die("Access denied. Staff only.");
}
?>

<h1>Staff Dashboard</h1>
<p>Welcome, <?php echo $_SESSION['fullname']; ?></p>
<a href="../backend/api/logout.php">Logout</a>
