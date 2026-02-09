<?php
session_start();
include "../config/database.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    // check if email exists
    $query = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    if (mysqli_num_rows($query) === 1) {
        $user = mysqli_fetch_assoc($query);
        // verify password
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['fullname'] = $user['fullname'];
            $_SESSION['role_id'] = $user['role_id'];
        
            // redirect based on role
            if ($user['role_id'] == 1) {
                header("Location: ../../frontend/dashboard/admin.php");
            } elseif ($user['role_id'] == 2) {
                header("Location: ../../frontend/dashboard/staff.php");
            } else {
                header("Location: ../../frontend/dashboard/customer.php");
            }
            exit();
        }
?>
