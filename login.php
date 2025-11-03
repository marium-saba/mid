<?php
include("config.php");

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $query = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);

        if ($password == $row['password']) { // plain text password
            // Store session variables
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = isset($row['username']) ? $row['username'] : $row['name'];
            $_SESSION['is_admin'] = isset($row['is_admin']) ? (int)$row['is_admin'] : 0;

            header("Location: index.php");
            exit();
        } else {
            echo "<script>alert('Invalid password!');</script>";
        }
    } else {
        echo "<script>alert('No account found with this email!');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login | Course Enrollment System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Login</h2>
    <form method="POST">
        <label>Email:</label>
        <input type="email" name="email" required><br>

        <label>Password:</label>
        <input type="password" name="password" required><br>

        <button type="submit" name="login">Login</button>
    </form>
    <p>Don’t have an account? <a href="signup.php">Register Here</a></p>
</div>
</body>
</html>
