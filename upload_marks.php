<?php
include "config.php";

if(!isset($_SESSION['username']) || $_SESSION['role']!="teacher"){
    header("Location: index.php");
    exit;
}

if(isset($_POST['submit'])){
    $subject = $_POST['subject'];

    foreach($_POST['marks'] as $student_id => $marks){
        mysqli_query($conn, "INSERT INTO marks(student_id,subject,marks)
                             VALUES('$student_id','$subject','$marks')");
    }
    $msg = "Marks Saved!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Upload Marks</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar">
    <h4>Upload Marks</h4>
</nav>

<div class="container card">

    <?php if(isset($msg)) echo "<p class='text-success'>$msg</p>"; ?>

    <form method="POST">

        <input type="text" name="subject" class="form-control mb-3" placeholder="Subject Name" required>

        <table class="table table-bordered">
            <tr>
                <th>Student</th>
                <th>Marks</th>
            </tr>

            <?php
            $res = mysqli_query($conn, "SELECT * FROM students");
            while($row = mysqli_fetch_assoc($res)){
            ?>
            <tr>
                <td><?= $row['name']; ?></td>
                <td><input type="number" name="marks[<?= $row['id']; ?>]" class="form-control" required></td>
            </tr>
            <?php } ?>

        </table>

        <button name="submit" class="btn btn-primary">Save Marks</button>
        <a href="dashboard.php" class="btn btn-secondary">Back</a>

    </form>

</div>

</body>
</html>
