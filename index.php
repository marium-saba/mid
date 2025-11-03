<?php
include("config.php");
checkLogin(); // Make sure user is logged in

// Safe admin check
$is_admin = isset($_SESSION['is_admin']) ? (int)$_SESSION['is_admin'] : 0;

// Handle search
$search = isset($_GET['search']) ? trim($_GET['search']) : "";
$query = $search != "" 
    ? "SELECT * FROM courses WHERE name LIKE '%" . mysqli_real_escape_string($conn, $search) . "%'"
    : "SELECT * FROM courses";
$result = mysqli_query($conn, $query);

// Count courses
$total_courses = mysqli_num_rows($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard | Course Enrollment System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">

    <h2>
        <?= $is_admin ? "Welcome Admin!" : "Welcome User! " . htmlspecialchars($_SESSION['username']) ?>
    </h2>
    <a href="logout.php" class="btn-logout">Logout</a>

    <h3>Available Courses</h3>

    <form method="GET" class="search-form">
        <input type="text" name="search" placeholder="Search courses..." value="<?= htmlspecialchars($search) ?>">
        <button type="submit">Search</button>
    </form>

    <?php if ($is_admin): ?>
        <a href="add_course.php" class="btn-add">+ Add New Course</a>
    <?php endif; ?>

    <?php if ($total_courses > 0): ?>
        <table border="1" cellpadding="10" cellspacing="0" width="100%">
            <tr style="background:#f2f2f2;">
                <th>ID</th>
                <th>Image</th>
                <th>Course Name</th>
                <th>Description</th>
                <th>Credits</th>
                <th>Fee</th>
                <th>Action</th>
            </tr>

            <?php while ($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><img src="uploads/<?= htmlspecialchars($row['image']) ?>" width="80" height="60"></td>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= htmlspecialchars($row['description']) ?></td>
                <td><?= $row['credits'] ?></td>
                <td>Rs. <?= $row['fee'] ?></td>
                <td>
                    <a href="course_detail.php?id=<?= $row['id'] ?>">View</a>
                    <?php if ($is_admin): ?>
                        | <a href="edit_course.php?id=<?= $row['id'] ?>">Edit</a>
                        | <a href="delete_course.php?id=<?= $row['id'] ?>" onclick="return confirm('Delete this course?')">Delete</a>
                    <?php else: ?>
                        | <a href="enroll.php?id=<?= $row['id'] ?>">Enroll</a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>No courses found.</p>
    <?php endif; ?>

    <!-- My Enrollments only for students -->
    <?php if (!$is_admin): ?>
        <br>
        <a href="my_enrollments.php" class="btn">My Enrollments</a>
    <?php endif; ?>

</div>
</body>
</html>
