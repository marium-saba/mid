<?php
// add_course.php — Add a New Course
include("config.php");
checkLogin();

if ($_SESSION['is_admin'] != 1) {
    echo "<script>alert('Access denied! Only admin can add courses.'); window.location='index.php';</script>";
    exit();
}

if (isset($_POST['add'])) {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $credits = trim($_POST['credits']);
    $fee = trim($_POST['fee']);

    $upload_dir = "uploads/";
    $image = $_FILES['image']['name'];
    $tmp_name = $_FILES['image']['tmp_name'];
    $image_name = "default.jpg"; // default if no upload

    // If file uploaded
    if (!empty($image)) {
        $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
        $ext = strtolower(pathinfo($image, PATHINFO_EXTENSION));

        if (in_array($ext, $allowed_types)) {
            $new_name = time() . "_" . uniqid() . "." . $ext;
            $target_file = $upload_dir . $new_name;

            if (move_uploaded_file($tmp_name, $target_file)) {
                $image_name = $new_name;
            } else {
                echo "<script>alert('Error uploading file.');</script>";
            }
        } else {
            echo "<script>alert('Only JPG, JPEG, PNG, and GIF files are allowed.');</script>";
            exit();
        }
    }

    $query = "INSERT INTO courses (name, description, credits, fee, image)
              VALUES ('$name', '$description', '$credits', '$fee', '$image_name')";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Course added successfully!'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('Error while adding course.');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Course | Course Enrollment System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Add New Course</h2>
    <form method="POST" enctype="multipart/form-data">
        <label>Course Name:</label>
        <input type="text" name="name" required><br>

        <label>Description:</label>
        <textarea name="description" required></textarea><br>

        <label>Credits:</label>
        <input type="number" name="credits" required><br>

        <label>Fee:</label>
        <input type="number" name="fee" required><br>

        <label>Course Image:</label>
        <input type="file" name="image" accept="image/*"><br><br>

        <button type="submit" name="add">Add Course</button>
    </form>

    <br><a href="index.php" class="btn">Back to Dashboard</a>
</div>
</body>
</html>
