<?php
include "../config/database.php"; // connect database

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // hash password

    // check if email already exists
    $check = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");
    if (mysqli_num_rows($check) > 0) {
        die("Email already registered.");
    }

    // insert into database
    $insert = mysqli_query($conn, "INSERT INTO users (fullname, email, password, role_id) VALUES ('$fullname', '$email', '$password', 3)");

    if ($insert) {
        echo "Registration successful! <a href='../../frontend/login.php'>Login here</a>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
