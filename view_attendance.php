<?php
include "config.php";

if(!isset($_SESSION['username']) || $_SESSION['role'] != "student"){
    header("Location: index.php");
    exit;
}

$student_id = $_SESSION['user_id'];

$res = mysqli_query($conn, "SELECT * FROM attendance WHERE student_id='$student_id'");
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Attendance</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar">
    <h4>Attendance Details</h4>
</nav>

<div class="container card">

    <table class="table table-bordered text-center">
        <tr>
            <th>Date</th>
            <th>Status</th>
        </tr>

        <?php
        $present = 0; 
        $absent = 0;

        while($row = mysqli_fetch_assoc($res)){
            if($row['status'] == "Present") $present++;
            else $absent++;
        ?>
        <tr>
            <td><?= $row['date']; ?></td>
            <td><?= $row['status']; ?></td>
        </tr>
        <?php } ?>

    </table>

    <h5>Total Present: <?= $present; ?></h5>
    <h5>Total Absent: <?= $absent; ?></h5>

    <a href="dashboard.php" class="btn btn-secondary">Back</a>

</div>

</body>
</html>
