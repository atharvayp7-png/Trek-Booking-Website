<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$isUserLoggedIn = isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
$requestedTrek = isset($_GET['trek']) ? $_GET['trek'] : '';
$prefillName = $isUserLoggedIn ? ($_SESSION['user_name'] ?? '') : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AdventureTrails — Book Now</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
    <?php include "includes/header.php"; ?>

    <section class="page-hero page-hero-book">
        <div class="page-hero-content">
            <h1 class="page-hero-title">Book Your Adventure</h1>
            <p class="page-hero-subtitle">Ready to embark on your next great adventure? Let's make it happen!</p>
        </div>
    </section>

    <div class="container32 page-section" id="booking">
        <?php if ($isUserLoggedIn): ?>
            <form action="personaldetails.php" method="post">
                <div class="mainform">
                    <div class="leftform">
                        Full Name*:<br> <input type="text" name="name" value="<?php echo htmlspecialchars($prefillName, ENT_QUOTES, 'UTF-8'); ?>" required><br><br>
                        PhoneNo*:<br> <input type="text" name="phoneno" required><br><br>
                        Preferred Date*:<br> <input type="date" name="pdate" required><br><br>
                    </div>

                    <div class="rightform">
                        Email*:<br> <input type="email" name="email" required><br><br>
                        Trek Name:<br> <input type="text" name="message" id="trekName" value="<?php echo htmlspecialchars($requestedTrek, ENT_QUOTES, 'UTF-8'); ?>"><br><br>
                        Number of People*:<br> <input type="text" name="noofpeople" required><br><br>
                    </div>
                </div>

                <div class="submitbutton">
                    <input type="submit" value="Book Your Adventure">
                </div>
            </form>
        <?php else: ?>
            <div class="auth-gate-card" data-auto-open-auth="true">
                <div class="auth-gate-icon">
                    <i class="fas fa-lock"></i>
                </div>
                <h2>Login Required to Book</h2>
                <p>Please log in or create an account to reserve your spot on a trek.</p>
                <div class="auth-gate-actions">
                    <button type="button" class="button auth-gate-primary" data-trigger-auth="login">Login</button>
                    <button type="button" class="button auth-gate-secondary" data-trigger-auth="register">Create Account</button>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <?php include "includes/footer.php"; ?>

    <script src="assets/js/script.js"></script>
</body>
</html>
