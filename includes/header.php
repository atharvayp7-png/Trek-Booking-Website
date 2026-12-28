<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$currentPage = basename($_SERVER['PHP_SELF']);
$isUserLoggedIn = isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
$loggedInUserName = $isUserLoggedIn ? trim($_SESSION['user_name'] ?? 'Account') : '';
$firstName = $loggedInUserName !== '' ? explode(' ', $loggedInUserName)[0] : 'Account';
?>
<header class="header" data-user-logged-in="<?php echo $isUserLoggedIn ? 'true' : 'false'; ?>">
    <div class="main-container">
        <div class="container1">
            <div class="navbar">
                <a href="index.php" class="brand-link">
                    <i class="fas fa-mountain"></i>
                    <h1 class="heading">AdventureTrails</h1>
                </a>
                <nav class="nav-menu" id="navMenu">
                    <a class="nav-links<?php echo $currentPage === 'index.php' ? ' active' : ''; ?>" href="index.php">Home</a>
                    <a class="nav-links<?php echo $currentPage === 'treks.php' ? ' active' : ''; ?>" href="treks.php">Treks</a>
                    <a class="nav-links<?php echo $currentPage === 'gallery.php' ? ' active' : ''; ?>" href="gallery.php">Gallery</a>
                    <a class="nav-links<?php echo $currentPage === 'reviews.php' ? ' active' : ''; ?>" href="reviews.php">Reviews</a>
                    <a class="nav-links<?php echo $currentPage === 'faq.php' ? ' active' : ''; ?>" href="faq.php">FAQ</a>
                    <a class="nav-links require-auth-link<?php echo $currentPage === 'book.php' ? ' active' : ''; ?>" href="book.php">Book Now</a>
                </nav>
            </div>
        </div>

        <div class="container2">
            <?php if ($isUserLoggedIn): ?>
                <div class="user-menu-wrap" id="userMenuWrap">
                    <button type="button" class="userbutton is-logged-in" id="userMenuToggle" aria-expanded="false">
                        <i class="fas fa-user-check"></i>
                        <span><?php echo htmlspecialchars($firstName, ENT_QUOTES, 'UTF-8'); ?></span>
                        <i class="fas fa-chevron-down user-chevron"></i>
                    </button>
                    <div class="user-dropdown" id="userDropdown">
                        <div class="user-dropdown-header">
                            <strong><?php echo htmlspecialchars($loggedInUserName, ENT_QUOTES, 'UTF-8'); ?></strong>
                        </div>
                        <a href="my_bookings.php" class="user-dropdown-item"><i class="fas fa-suitcase-rolling"></i> My Bookings</a>
                        <a href="book.php" class="user-dropdown-item"><i class="fas fa-calendar-check"></i> Book a Trek</a>
                        <a href="user_logout.php" class="user-dropdown-item is-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
                    </div>
                </div>
            <?php else: ?>
                <button type="button" class="userbutton" id="openAuthBtn">
                    <i class="fas fa-user"></i>
                    <span>User</span>
                </button>
            <?php endif; ?>
            <a class="adminbutton" href="admin.php">Admin</a>
            <button type="button" class="mobile-menu-toggle" id="mobileMenuToggle" aria-label="Toggle navigation" aria-expanded="false">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </div>
</header>
