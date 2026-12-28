<?php
session_start();
include "includes/db.php";



if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $username = $_POST['username'];
    $password = $_POST['password'];
    
    $sql = "SELECT * FROM adminlogin WHERE Username='$username' LIMIT 1";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);

        if ($password === $row['Password']) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_username'] = $username;
            header("Location: admin.php");
            exit();
        } else {
            $_SESSION['login_error'] = "Incorrect username or password";
            header("Location: index.php");
            exit();
        }
    } else {
        $_SESSION['login_error'] = "Incorrect username or password";
        header("Location: index.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" crossorigin="anonymous" />
</head>
<body>

<div class="admin-login-page">

    <div class="admin-login-card">
        <i class="fas fa-mountain"></i>
        <h2 class="headinga1">AdventureTrails Admin</h2>

        <?php
        if (isset($_SESSION['login_error'])) {
            echo '<p class="login-error">'.$_SESSION['login_error'].'</p>';
            unset($_SESSION['login_error']);
        }
        ?>

        <form method="post">
            <label>Username:</label><br>
            <input type="text" name="username" required><br>

            <label>Password:</label><br>
            <input type="password" name="password" required><br>

            <button type="submit" class="admin-login-btn">Login</button>
        </form>

        <a href="index.php" class="backtosite">Back to Site</a>
    </div>

</div>

</body>
</html>