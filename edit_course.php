<?php
// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Include config and start session safely
include("config.php");

// Ensure user is logged in
checkLogin();

// Only allow Admin
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] != 1) {
    echo "<script>alert('Access denied! Only admin can edit courses.'); window.location='index.php';</script>";
    exit();
}

// Check if course ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<script>alert('No course ID provided'); window.location='index.php';</script>";
    exit();
}

$id = (int)$_GET['id']; // Cast to integer for safety
$result = mysqli_query($conn, "SELECT * FROM courses WHERE id=$id");
$course = mysqli_fetch_assoc($result);

// Check if course exists
if (!$course) {
    echo "<script>alert('Course not found'); window.location='index.php';</script>";
    exit();
}

// Handle form submission
if (isset($_POST['update'])) {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $credits = (int)$_POST['credits'];
    $fee = (float)$_POST['fee'];
    $image = $course['image'];

    // Image upload (if new image is selected)
    if (!empty($_FILES['image']['name'])) {
        $new_image = basename($_FILES['image']['name']);
        $tmp_name = $_FILES['image']['tmp_name'];
        $upload_dir = "uploads/";

        // Create uploads folder if not exists
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }

        if (move_uploaded_file($tmp_name, $upload_dir . $new_image)) {
            $image = $new_image;
        } else {
            echo "<script>alert('Failed to upload image');</script>";
        }
    }

    // Update course in database
    $query = "UPDATE courses 
              SET name='$name', description='$description', credits=$credits, fee=$fee, image='$image'
              WHERE id=$id";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Course updated successfully!'); window.location='index.php';</script>";
        exit();
    } else {
        echo "<script>alert('Error updating course: " . mysqli_error($conn) . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Course | Course Enrollment System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>Edit Course</h2>

    <form method="POST" enctype="multipart/form-data">
        <label>Course Name:</label>
        <input type="text" name="name" value="<?= htmlspecialchars($course['name']) ?>" required><br>

        <label>Description:</label>
        <textarea name="description" required><?= htmlspecialchars($course['description']) ?></textarea><br>

        <label>Credits:</label>
        <input type="number" name="credits" value="<?= htmlspecialchars($course['credits']) ?>" required><br>

        <label>Fee:</label>
        <input type="number" step="0.01" name="fee" value="<?= htmlspecialchars($course['fee']) ?>" required><br>

        <label>Current Image:</label><br>
        <img src="uploads/<?= htmlspecialchars($course['image']) ?>" width="100" alt="Course Image"><br><br>

        <label>Change Image:</label>
        <input type="file" name="image" accept="image/*"><br><br>

        <button type="submit" name="update">Update Course</button>
    </form>

    <br>
    <a href="index.php" class="btn">Back to Dashboard</a>
</div>
</body>
</html>
