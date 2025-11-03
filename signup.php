<?php
// signup.php — User Registration Page
include("config.php");

if (isset($_POST['register'])) {
    $username = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Hash password
    $hashed_password = $password; 
    // Check if email already exists
    $check = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $check);

    if (mysqli_num_rows($result) > 0) {
        echo "<script>alert('Email already registered!');</script>";
    } else {
        // Default user is not admin
        $is_admin = 0;

        // Insert new user
        $query = "INSERT INTO users (name, email, password, is_admin)
                  VALUES ('$name', '$email', '$hashed_password', '$is_admin')";

        if (mysqli_query($conn, $query)) {
            echo "<script>alert('Registration successful! Please login.'); window.location='login.php';</script>";
        } else {
            // Show real error for debugging
            echo "<script>alert('Error while registering: " . mysqli_error($conn) . "');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register | Course Enrollment System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Register</h2>
    <form method="POST">
        <label>Full Name:</label>
        <input type="text" name="name" required><br>

        <label>Email:</label>
        <input type="email" name="email" required><br>

        <label>Password:</label>
        <input type="password" name="password" required><br>

        <button type="submit" name="register">Register</button>
    </form>
    <p>Already have an account? <a href="login.php">Login here</a></p>
</div>
</body>
</html>
