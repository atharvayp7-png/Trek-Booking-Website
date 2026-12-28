<?php
session_start();

if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
    $_SESSION['auth_error'] = "Please log in or create an account to book a trek.";
    $_SESSION['open_auth_modal'] = 'login';
    $_SESSION['auth_redirect'] = 'book.php';
    header("Location: book.php");
    exit();
}

include "includes/db.php";

$name       = trim($_POST['name'] ?? '');
$phoneno    = trim($_POST['phoneno'] ?? '');
$pdate      = trim($_POST['pdate'] ?? '');
$email      = trim($_POST['email'] ?? '');
$message    = trim($_POST['message'] ?? '');
$noofpeople = (int)($_POST['noofpeople'] ?? 0);
$userId     = (int)$_SESSION['user_id'];
$saved      = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $name !== '' && $email !== '') {
    $stmt = mysqli_prepare($conn, "INSERT INTO details (`Full Name`, `PhoneNo`, `Preferred Date`, `Email`, `Trek Name`, `Number of People`, `status`, `user_id`) VALUES (?, ?, ?, ?, ?, ?, 'pending', ?)");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "sssssii", $name, $phoneno, $pdate, $email, $message, $noofpeople, $userId);
        $saved = mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
}

$displayDate = $pdate !== '' ? date('d M Y', strtotime($pdate)) : 'To be confirmed';
$displayTrek = $message !== '' ? $message : 'Custom Adventure';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $saved ? 'Booking Request Received' : 'Booking Status'; ?> — AdventureTrails</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" crossorigin="anonymous" />
</head>
<body class="feedback-page">
    <div class="booking-confirm-card<?php echo !$saved ? ' is-error' : ''; ?>">
        <div class="booking-confirm-icon">
            <i class="fas <?php echo $saved ? 'fa-check-circle' : 'fa-exclamation-circle'; ?>"></i>
        </div>

        <?php if ($saved): ?>
            <h1>Booking Request Received!</h1>
            <p class="booking-confirm-lead">
                Thank you, <strong><?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?></strong>!
                Your booking request has been submitted and is currently pending confirmation. Our team will review the details and contact you shortly.
            </p>

            <div class="booking-summary-box">
                <div class="booking-summary-row">
                    <span>Trek</span>
                    <strong><?php echo htmlspecialchars($displayTrek, ENT_QUOTES, 'UTF-8'); ?></strong>
                </div>
                <div class="booking-summary-row">
                    <span>Preferred Date</span>
                    <strong><?php echo htmlspecialchars($displayDate, ENT_QUOTES, 'UTF-8'); ?></strong>
                </div>
                <div class="booking-summary-row">
                    <span>Travelers</span>
                    <strong><?php echo $noofpeople; ?> <?php echo $noofpeople === 1 ? 'Person' : 'People'; ?></strong>
                </div>
                <div class="booking-summary-row">
                    <span>Status</span>
                    <span class="status-pill status-pending">Pending Confirmation</span>
                </div>
            </div>

            <div class="booking-confirm-actions">
                <a href="my_bookings.php" class="gbutton">View My Bookings</a>
                <a href="index.php" class="gbutton-outline">Back to Home</a>
            </div>
        <?php else: ?>
            <h1>Unable to Complete Booking</h1>
            <p class="booking-confirm-lead">
                Something went wrong while submitting your request. Please double-check your details and try again.
            </p>
            <div class="booking-confirm-actions">
                <a href="book.php" class="gbutton">Try Again</a>
                <a href="index.php" class="gbutton-outline">Back to Home</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
