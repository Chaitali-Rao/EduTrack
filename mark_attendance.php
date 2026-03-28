<?php
include "config.php";

if(!isset($_SESSION['username']) || $_SESSION['role'] != "teacher"){
    header("Location: index.php");
    exit;
}

if(isset($_POST['submit'])){
    $date = $_POST['date'];

    foreach($_POST['status'] as $student_id => $status){
        mysqli_query($conn, "INSERT INTO attendance(student_id,date,status) VALUES('$student_id','$date','$status')");
    }

    $msg = "Attendance Saved!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Mark Attendance</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar">
    <h4>Mark Attendance</h4>
</nav>

<div class="container card">

    <?php if(isset($msg)) echo "<p class='text-success'>$msg</p>"; ?>

    <form method="POST">
        <label>Date:</label>
        <input type="date" name="date" class="form-control mb-3" required>

        <table class="table table-bordered">
            <tr>
                <th>Student</th>
                <th>Status</th>
            </tr>

            <?php
            $res = mysqli_query($conn, "SELECT * FROM users WHERE role='student'");
            while($row = mysqli_fetch_assoc($res)){
            ?>
            <tr>
                <td><?php echo $row['name']; ?></td>
                <td>
                    <select name="status[<?php echo $row['id']; ?>]" class="form-control">
                        <option value="Present">Present</option>
                        <option value="Absent">Absent</option>
                    </select>
                </td>
            </tr>
            <?php } ?>

        </table>

        <button name="submit" class="btn btn-primary">Save Attendance</button>
        <a href="dashboard.php" class="btn btn-secondary">Back</a>

    </form>

</div>

</body>
</html>
