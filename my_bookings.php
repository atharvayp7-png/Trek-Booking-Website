<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
    $_SESSION['auth_error'] = "Please log in to view your booked treks.";
    $_SESSION['open_auth_modal'] = 'login';
    $_SESSION['auth_redirect'] = 'my_bookings.php';
    header("Location: index.php");
    exit();
}

include "includes/db.php";
include "includes/trek_image.php";

$userId = (int)$_SESSION['user_id'];
$bookings = [];
$confirmedCount = 0;
$pendingCount = 0;

$sql = "SELECT d.*, n.`Location` AS trek_location, n.`Duration(days)` AS trek_duration, n.`price` AS trek_price, n.`image` AS trek_image
        FROM details d
        LEFT JOIN newtrek n ON LOWER(TRIM(d.`Trek Name`)) = LOWER(TRIM(n.`Trek Name`))
        WHERE d.`user_id` = ?
        ORDER BY d.`id` DESC";

$stmt = mysqli_prepare($conn, $sql);
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "i", $userId);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    while ($res && ($row = mysqli_fetch_assoc($res))) {
        $status = strtolower(trim($row['status'] ?? 'pending'));
        if ($status === 'confirmed') {
            $confirmedCount++;
        } else {
            $pendingCount++;
        }
        $bookings[] = $row;
    }
    mysqli_stmt_close($stmt);
}
$totalBookings = count($bookings);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AdventureTrails — My Bookings</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
    <?php include "includes/header.php"; ?>

    <section class="page-hero page-hero-treks">
        <div class="page-hero-content">
            <h1 class="page-hero-title">My Bookings</h1>
            <p class="page-hero-subtitle">Track your trekking requests and confirmed adventures in one place</p>
        </div>
    </section>

    <section class="my-bookings-section">
        <div class="my-bookings-container">
            <div class="booking-stats-row">
                <div class="booking-stat-card">
                    <div class="booking-stat-icon"><i class="fas fa-suitcase-rolling"></i></div>
                    <div>
                        <span class="booking-stat-label">Total Bookings</span>
                        <strong class="booking-stat-value"><?php echo $totalBookings; ?></strong>
                    </div>
                </div>
                <div class="booking-stat-card">
                    <div class="booking-stat-icon is-confirmed"><i class="fas fa-check-circle"></i></div>
                    <div>
                        <span class="booking-stat-label">Confirmed</span>
                        <strong class="booking-stat-value"><?php echo $confirmedCount; ?></strong>
                    </div>
                </div>
                <div class="booking-stat-card">
                    <div class="booking-stat-icon is-pending"><i class="fas fa-hourglass-half"></i></div>
                    <div>
                        <span class="booking-stat-label">Pending</span>
                        <strong class="booking-stat-value"><?php echo $pendingCount; ?></strong>
                    </div>
                </div>
            </div>

            <?php if ($totalBookings > 0): ?>
                <div class="my-bookings-grid">
                    <?php foreach ($bookings as $booking):
                        $status = strtolower(trim($booking['status'] ?? 'pending'));
                        $isConfirmed = ($status === 'confirmed');
                        $imgPath = get_trek_image([
                            'Trek Name' => $booking['Trek Name'] ?? '',
                            'Location'  => $booking['trek_location'] ?? '',
                            'image'     => $booking['trek_image'] ?? ''
                        ]);
                        $dateFormatted = !empty($booking['Preferred Date']) ? date('d M Y', strtotime($booking['Preferred Date'])) : 'TBD';
                        $people = (int)($booking['Number of People'] ?? 0);
                        $unitPrice = isset($booking['trek_price']) ? (float)$booking['trek_price'] : 0;
                        $estTotal = $unitPrice > 0 ? $unitPrice * $people : 0;
                    ?>
                        <article class="my-booking-card">
                            <div class="my-booking-media">
                                <img src="<?php echo htmlspecialchars($imgPath, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($booking['Trek Name'], ENT_QUOTES, 'UTF-8'); ?>" loading="lazy">
                                <span class="status-pill <?php echo $isConfirmed ? 'status-confirmed' : 'status-pending'; ?>">
                                    <?php echo $isConfirmed ? 'Confirmed' : 'Pending'; ?>
                                </span>
                            </div>

                            <div class="my-booking-body">
                                <h3><?php echo htmlspecialchars($booking['Trek Name'] ?: 'Custom Adventure', ENT_QUOTES, 'UTF-8'); ?></h3>

                                <div class="my-booking-meta">
                                    <?php if (!empty($booking['trek_location'])): ?>
                                        <p><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($booking['trek_location'], ENT_QUOTES, 'UTF-8'); ?></p>
                                    <?php endif; ?>
                                    <p><i class="fas fa-calendar-alt"></i> <?php echo htmlspecialchars($dateFormatted, ENT_QUOTES, 'UTF-8'); ?></p>
                                    <p><i class="fas fa-users"></i> <?php echo $people; ?> <?php echo $people === 1 ? 'Traveler' : 'Travelers'; ?></p>
                                    <?php if (!empty($booking['trek_duration'])): ?>
                                        <p><i class="fas fa-clock"></i> <?php echo htmlspecialchars($booking['trek_duration'], ENT_QUOTES, 'UTF-8'); ?> Days</p>
                                    <?php endif; ?>
                                </div>

                                <div class="my-booking-footer">
                                    <?php if ($estTotal > 0): ?>
                                        <div class="my-booking-total">
                                            <span>Estimated Total</span>
                                            <strong>₹<?php echo number_format($estTotal); ?></strong>
                                        </div>
                                    <?php else: ?>
                                        <div class="my-booking-total">
                                            <span>Booked By</span>
                                            <strong><?php echo htmlspecialchars($booking['Full Name'], ENT_QUOTES, 'UTF-8'); ?></strong>
                                        </div>
                                    <?php endif; ?>
                                    <span class="my-booking-ref">#<?php echo (int)$booking['id']; ?></span>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-bookings-card">
                    <div class="empty-bookings-icon">
                        <i class="fas fa-compass"></i>
                    </div>
                    <h2>No Bookings Yet</h2>
                    <p>You haven't booked any treks yet. Browse our curated expeditions and plan your next adventure.</p>
                    <div class="booking-confirm-actions">
                        <a href="treks.php" class="gbutton">Explore Treks</a>
                        <a href="book.php" class="gbutton-outline">Book Now</a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <?php include "includes/footer.php"; ?>

    <script src="assets/js/script.js"></script>
</body>
</html>
