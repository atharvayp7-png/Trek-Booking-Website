<?php
session_start();
include "includes/db.php";

function safe_redirect_target($target) {
    $target = trim($target);
    if ($target === '' || preg_match('/^https?:\/\//i', $target) || strpos($target, '//') === 0) {
        return 'index.php';
    }
    return ltrim($target, '/');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['open_auth_modal'] = 'login';
    header("Location: index.php");
    exit();
}

$email = trim($_POST['email'] ?? '');
$pass  = $_POST['password'] ?? '';
$redirect = safe_redirect_target($_POST['redirect'] ?? 'index.php');

if ($email === '' || $pass === '') {
    $_SESSION['auth_error'] = "Please enter both email and password.";
    $_SESSION['open_auth_modal'] = 'login';
    $_SESSION['auth_redirect'] = $redirect;
    header("Location: " . $redirect);
    exit();
}

$stmt = mysqli_prepare($conn, "SELECT id, name, email, password FROM users WHERE email = ? LIMIT 1");
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($result && mysqli_num_rows($result) === 1) {
        $user = mysqli_fetch_assoc($result);
        if (password_verify($pass, $user['password'])) {
            $_SESSION['user_id']   = (int)$user['id'];
            $_SESSION['user_name'] = $user['name'];
            mysqli_stmt_close($stmt);
            header("Location: " . $redirect);
            exit();
        }
    }
    mysqli_stmt_close($stmt);
}

$_SESSION['auth_error'] = "Invalid email or password. Please try again.";
$_SESSION['open_auth_modal'] = 'login';
$_SESSION['auth_redirect'] = $redirect;
header("Location: " . $redirect);
exit();
?>
