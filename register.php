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
    $_SESSION['open_auth_modal'] = 'register';
    header("Location: index.php");
    exit();
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$confirm = $_POST['confirm_password'] ?? '';
$redirect = safe_redirect_target($_POST['redirect'] ?? 'index.php');

if ($name === '' || $email === '' || $password === '') {
    $_SESSION['auth_error'] = "Please fill in all required fields.";
    $_SESSION['open_auth_modal'] = 'register';
    $_SESSION['auth_redirect'] = $redirect;
    header("Location: " . $redirect);
    exit();
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['auth_error'] = "Please enter a valid email address.";
    $_SESSION['open_auth_modal'] = 'register';
    $_SESSION['auth_redirect'] = $redirect;
    header("Location: " . $redirect);
    exit();
}

if (strlen($password) < 6) {
    $_SESSION['auth_error'] = "Password must be at least 6 characters long.";
    $_SESSION['open_auth_modal'] = 'register';
    $_SESSION['auth_redirect'] = $redirect;
    header("Location: " . $redirect);
    exit();
}

if ($password !== $confirm) {
    $_SESSION['auth_error'] = "Passwords do not match.";
    $_SESSION['open_auth_modal'] = 'register';
    $_SESSION['auth_redirect'] = $redirect;
    header("Location: " . $redirect);
    exit();
}

$check = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ? LIMIT 1");
if ($check) {
    mysqli_stmt_bind_param($check, "s", $email);
    mysqli_stmt_execute($check);
    $res = mysqli_stmt_get_result($check);
    if ($res && mysqli_num_rows($res) > 0) {
        mysqli_stmt_close($check);
        $_SESSION['auth_error'] = "An account with this email already exists. Please log in.";
        $_SESSION['open_auth_modal'] = 'login';
        $_SESSION['auth_redirect'] = $redirect;
        header("Location: " . $redirect);
        exit();
    }
    mysqli_stmt_close($check);
}

$hashed = password_hash($password, PASSWORD_DEFAULT);
$stmt = mysqli_prepare($conn, "INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "sss", $name, $email, $hashed);
    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['user_id'] = (int)mysqli_insert_id($conn);
        $_SESSION['user_name'] = $name;
        mysqli_stmt_close($stmt);
        header("Location: " . $redirect);
        exit();
    }
    mysqli_stmt_close($stmt);
}

$_SESSION['auth_error'] = "Could not create your account. Please try again.";
$_SESSION['open_auth_modal'] = 'register';
$_SESSION['auth_redirect'] = $redirect;
header("Location: " . $redirect);
exit();
?>
