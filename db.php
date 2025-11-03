<?php
// db.php — Database Connection File

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "course_enrollment_db"; 
$conn = mysqli_connect($host, $user, $pass, $dbname);

// Check connection
if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}
?>
