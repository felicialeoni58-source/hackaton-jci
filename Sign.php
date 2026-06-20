<?php
include 'connection.php';

if (isset($_POST['signup'])) {
    $username = $_POST['signname'];
    $password = $_POST['signpass'];
    $email = $_POST['signemail'];
    $user_level = 'customer'; 
    $membership = 'None';

    $sql = "INSERT INTO user (user_name, user_password, user_email, user_level, membership) VALUES (?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($connMysqli, $sql);

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "sssss", $username, $password, $email, $user_level, $membership);

        if (mysqli_stmt_execute($stmt)) {
            echo '<script>alert("berhasil signup");</script>';
        } else {
            echo '<script>alert("gagal signup");</script>';
        }

        mysqli_stmt_close($stmt);
    } else {
        echo '<script>alert("Error in preparing statement");</script>';
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sign Up Page</title>
    <!-- Latest compiled and minified CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Latest compiled JQuery -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>

    <!-- Latest compiled JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="Sign.css">
</head>
<body background = 'assets/1.png'>
    <nav class = "navbar navbar-expand-sm navbar-dark">
        <div class = "container-fluid" >
            <img src="assets/logo.png" alt="Logo" style="width:60px;" class = "rounded-pill">
        </div>
    </nav>
    <div class = "mt-4 p-3 bg-white text-black rounded">
        <h1 class = "title">Ardian Collection</h1>
        <p class = "p1" >Hantaran dan Mahar Kediri</p>
    </div>
    <div class = "sign-form">
        <form action="" method = "POST">
            <div class = "container">
                <label for="uname"><b>Username</b></label>
                <input type="text" placeholder="Enter Username" name="signname" required>

                <label for="psw"><b>Password</b></label>
                <input type="password" placeholder="Enter Password" name="signpass" required>

                <label for="email"><b>Email</b></label>
                <input type="email" placeholder="Enter Email" name="signemail" required>

                <button name="signup" class ="btn">Sign Up</button>
                <span class="psw1">Sudah punya akun?<a href="Login.php">Login</a></span>
            </div>
        </form>
    </div>
</body>
</html>