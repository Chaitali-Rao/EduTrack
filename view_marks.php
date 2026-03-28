<?php
include "config.php";

if(!isset($_SESSION['username']) || $_SESSION['role'] != "student"){
    header("Location: index.php");
    exit;
}

$student_id = $_SESSION['user_id'];

$res = mysqli_query($conn, "SELECT * FROM marks WHERE student_id='$student_id'");
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Marks</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar">
    <h4>Marks Details</h4>
</nav>

<div class="container card">

    <table class="table table-bordered text-center">
        <tr>
            <th>Subject</th>
            <th>Marks</th>
        </tr>

        <?php while($row = mysqli_fetch_assoc($res)){ ?>
        <tr>
            <td><?= $row['subject']; ?></td>
            <td><?= $row['marks']; ?></td>
        </tr>
        <?php } ?>

    </table>

    <a href="dashboard.php" class="btn btn-secondary">Back</a>

</div>

</body>
</html>
