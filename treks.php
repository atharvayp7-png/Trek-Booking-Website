<?php if (session_status() === PHP_SESSION_NONE) { session_start(); } ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AdventureTrails — Treks</title>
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
            <h1 class="page-hero-title">Epic Trek Adventures</h1>
            <p class="page-hero-subtitle">Choose from our carefully curated collection of world-class trekking experiences</p>
        </div>
    </section>

    <div class="container6 page-section" id="treks">
        <div class="container7">
            <?php
            include "includes/db.php";
            include "includes/trek_image.php";

            $result = mysqli_query($conn, "SELECT * FROM newtrek ORDER BY `Trek Name` ASC");

            while ($result && ($row = mysqli_fetch_assoc($result))) {
                $imgSrc = get_trek_image($row);
                $safeName = htmlspecialchars($row['Trek Name'], ENT_QUOTES, 'UTF-8');
                $safeLocation = htmlspecialchars($row['Location'], ENT_QUOTES, 'UTF-8');
                $safeDuration = htmlspecialchars($row['Duration(days)'], ENT_QUOTES, 'UTF-8');
                $formattedPrice = number_format((float)$row['price']);
                echo '<div class="container8">';
                echo '<div class="trek-card-media">';
                echo '<img src="' . htmlspecialchars($imgSrc, ENT_QUOTES, 'UTF-8') . '" alt="' . $safeName . '" loading="lazy">';
                echo '</div>';
                echo '<div class="trek-card-body">';
                echo '<h3 class="heading8">' . $safeName . '</h3><br>';
                echo '<p class="paragraph8">Location: ' . $safeLocation . '</p><br>';
                echo '<p class="paragraph9">Duration: ' . $safeDuration . ' Days</p><br>';
                echo '<p class="paragraph10">₹' . $formattedPrice . '</p><br>';
                echo '<button class="booknowbutton" data-trek="' . $safeName . '">Book Now</button>';
                echo '</div>';
                echo '</div>';
            }
            ?>
        </div>
    </div>

    <section class="home-cta-band">
        <div class="home-cta-inner">
            <h2 class="home-cta-title">Book Your Adventure</h2>
            <p class="home-cta-subtitle">Ready to embark on your next great adventure? Let's make it happen!</p>
            <div class="buttoncont">
                <a href="book.php" class="button require-auth-link">Book Adventure</a>
                <a href="faq.php" class="button">FAQ</a>
            </div>
        </div>
    </section>

    <?php include "includes/footer.php"; ?>

    <script src="assets/js/script.js"></script>
</body>
</html>
