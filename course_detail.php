<?php
include("config.php");
checkLogin();

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = (int)$_GET['id'];
$query = "SELECT * FROM courses WHERE id=$id";
$result = mysqli_query($conn, $query);
$course = mysqli_fetch_assoc($result);

$is_admin = isset($_SESSION['is_admin']) ? (int)$_SESSION['is_admin'] : 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Course Details | Course Enrollment System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <?php if ($course): ?>
        <h2><?= htmlspecialchars($course['name']) ?></h2>
        <?php if ($course['image']): ?>
            <img src="uploads/<?= htmlspecialchars($course['image']) ?>" width="200" alt="Course Image"><br><br>
        <?php endif; ?>

        <p><strong>Description:</strong> <?= htmlspecialchars($course['description']) ?></p>
        <p><strong>Credits:</strong> <?= $course['credits'] ?></p>
        <p><strong>Fee:</strong> PKR <?= $course['fee'] ?></p>

        <?php if (!$is_admin): ?>
            <a href="enroll.php?id=<?= $course['id'] ?>" class="btn">Enroll Now</a>
        <?php endif; ?>

        <a href="index.php" class="btn">Back</a>
    <?php else: ?>
        <p>Course not found!</p>
    <?php endif; ?>
</div>
</body>
</html>
