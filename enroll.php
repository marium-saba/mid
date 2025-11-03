<?php
include("config.php");
checkLogin(); // Make sure user is logged in

// Block admin from enrolling
if (isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1) {
    echo "<script>alert('Admins cannot enroll in courses!'); window.location='index.php';</script>";
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$course_id = (int)$_GET['id'];
$user_id = $_SESSION['user_id'];

// Check if already enrolled
$check_query = "SELECT * FROM enrollments WHERE user_id=$user_id AND course_id=$course_id";
$check_result = mysqli_query($conn, $check_query);

if (mysqli_num_rows($check_result) > 0) {
    echo "<script>alert('You are already enrolled in this course!'); window.location='index.php';</script>";
    exit();
}

// Enroll student
$insert_query = "INSERT INTO enrollments (user_id, course_id) VALUES ($user_id, $course_id)";
if (mysqli_query($conn, $insert_query)) {
    echo "<script>alert('Enrollment successful!'); window.location='my_enrollments.php';</script>";
} else {
    echo "<script>alert('Enrollment failed!'); window.location='index.php';</script>";
}
?>
