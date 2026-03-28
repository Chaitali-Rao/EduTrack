<?php

include "config.php";

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = md5($_POST['password']);

    $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $res = mysqli_query($conn, $sql);

    if(mysqli_num_rows($res) > 0){
        $user = mysqli_fetch_assoc($res);

        $_SESSION['username'] = $user['username'];
        $_SESSION['role']     = $user['role'];
        $_SESSION['user_id']  = $user['id'];
        $_SESSION['name']    = $user['name'];

        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid username or password!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>EduTrack | Login</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom -->
    <link rel="stylesheet" href="style.css">
</head>

<body class="login-body">

<div class="login-container">

    <div class="login-box">
        <h2 class="text-center mb-3">EduTrack Login</h2>

        <?php 
        if(isset($error)) {
            echo "<p class='text-danger text-center'>$error</p>";
        }
        ?>

        <form method="POST">
            <input type="text" name="username" placeholder="Username" class="form-control mb-2" required>
            <input type="password" name="password" placeholder="Password" class="form-control mb-2" required>
            <button name="login" class="btn btn-primary w-100">Login</button>
        </form>
    </div>

</div>

</body>
</html>
