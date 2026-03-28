<?php

include "config.php";

if(!isset($_SESSION['username'])){
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>EduTrack | Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body class="dash-body">

<nav class="navbar dash-nav">
<h4>Welcome, <?php echo ucfirst($_SESSION['name']); ?>!</h4>
</nav>

<div class="container pt-4">
    <div class="card p-4 text-center dash-card">

        <h3>Dashboard</h3>
        <hr>

        <?php if($_SESSION['role'] == "teacher"){ ?>

            <a href="mark_attendance.php" class="btn btn-success w-50 mb-2">Mark Attendance</a>
            <a href="upload_marks.php" class="btn btn-primary w-50 mb-2">Upload Marks</a>

        <?php } else { ?>

            <a href="view_attendance.php" class="btn btn-success w-50 mb-2">View Attendance</a>
            <a href="view_marks.php" class="btn btn-primary w-50 mb-2">View Marks</a>

        <?php } ?>

        <a href="logout.php" class="btn btn-danger w-50">Logout</a>

    </div>
</div>

</body>
</html>
