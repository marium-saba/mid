<?php
// my_enrollments.php — Show all enrolled courses for a student
include("config.php");
checkLogin();

$user_id = $_SESSION['user_id'];

// Fetch enrolled courses
$query = "SELECT e.*, c.name, c.credits, c.fee, c.image 
          FROM enrollments e
          JOIN courses c ON e.course_id = c.id
          WHERE e.user_id = '$user_id'";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Enrollments | Course Enrollment System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h2>My Enrolled Courses</h2>

    <?php
    if (mysqli_num_rows($result) > 0) {
        $total_credits = 0;
        $total_fee = 0;

        echo "<table border='1' class='data-table'>
                <tr>
                    <th>Image</th>
                    <th>Course Name</th>
                    <th>Credits</th>
                    <th>Fee</th>
                    <th>Date Enrolled</th>
                </tr>";

        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                    <td><img src='uploads/{$row['image']}' width='80'></td>
                    <td>{$row['name']}</td>
                    <td>{$row['credits']}</td>
                    <td>PKR {$row['fee']}</td>
                    <td>{$row['date_enrolled']}</td>
                  </tr>";

            $total_credits += $row['credits'];
            $total_fee += $row['fee'];
        }

        echo "</table><br>";
        echo "<h3>Total Credits: $total_credits</h3>";
        echo "<h3>Total Fee: PKR $total_fee</h3>";
    } else {
        echo "<p>You have not enrolled in any courses yet.</p>";
    }
    ?>

    <br><a href="index.php" class="btn">Back to Dashboard</a>
</div>
</body>
</html>
