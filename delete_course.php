<?php
include("config.php");
checkLogin();

if ($_SESSION['is_admin'] != 1) {
    echo "<script>alert('Access denied! Only admin can delete courses.'); window.location='index.php';</script>";
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = intval($_GET['id']); // sanitize ID

// Optionally delete enrollments first (to avoid constraint issues)
mysqli_query($conn, "DELETE FROM enrollments WHERE course_id=$id");

// Delete the course
$query = "DELETE FROM courses WHERE id=$id";

if (mysqli_query($conn, $query)) {
    echo "<script>alert('Course deleted successfully!'); window.location='index.php';</script>";
} else {
    echo "<script>alert('Error deleting course: " . mysqli_error($conn) . "'); window.location='index.php';</script>";
}
?>
