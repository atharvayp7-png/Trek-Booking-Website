<?php if (session_status() === PHP_SESSION_NONE) { session_start(); } ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AdventureTrails</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
    <?php include "includes/header.php"; ?>

    <div class="container3" id="home">
        <h1 class="heading1">Discover the World's Most <br> <span class="spanc">Epic Treks</span></h1><br><br>
        <p class="paragraph1">Join thousands of adventurers on life-changing journeys through breathtaking landscapes. From the Himalayas to Patagonia, your next adventure awaits.</p><br><br>

        <div class="buttoncont">
            <a href="treks.php" class="button">Explore Treks</a>
            <a href="book.php" class="button require-auth-link">Book Adventure</a>
        </div>

        <div class="container4">
            <div class="hp">
                <h1 class="heading2">500+</h1>
                <p class="paragraph2">Happy Trekkers</p>
            </div>

            <div class="hp">
                <h1 class="heading2">25+</h1>
                <p class="paragraph2">Destinations</p>
            </div>

            <div class="hp">
                <h1 class="heading2">98%</h1>
                <p class="paragraph2">Success Rate</p>
            </div>
        </div>
    </div>

    <div class="container5">
        <div class="box">
            <i class="fas fa-shield-alt"></i><br><br>
            <h2 class="heading3">Safety First</h2><br>
            <p class="paragraph3">Professional guides, safety equipment, and comprehensive insurance for every trek.</p><br>
        </div>

        <div class="box">
            <i class="fas fa-users"></i><br><br>
            <h2 class="heading4">Expert Guides</h2><br>
            <p class="paragraph4">Local experts with years of experience and deep knowledge of the terrain.</p><br>
        </div>

        <div class="box">
            <i class="fas fa-leaf"></i><br><br>
            <h2 class="heading5">Eco-Friendly</h2><br>
            <p class="paragraph5">Sustainable trekking practices that protect and preserve natural environments.</p><br>
        </div>

        <div class="box">
            <i class="fas fa-calendar-check"></i><br><br>
            <h2 class="heading6">Flexible Booking</h2><br>
            <p class="paragraph6">Sustainable trekking practices that protect and preserve natural environments.</p><br>
        </div>
    </div>

    <div class="container6" id="treks">
        <h1 class="heading7">Epic Trek Adventures</h1><br>
        <p class="paragraph7">Choose from our carefully curated collection of world-class trekking experiences</p><br><br>

        <div class="container7">
    <?php
    include "includes/db.php";
    include "includes/trek_image.php";

    $result = mysqli_query($conn, "SELECT * FROM newtrek ORDER BY `Trek Name` ASC");
    $shown = 0;

    while ($result && ($row = mysqli_fetch_assoc($result)) && $shown < 3) {
        $shown++;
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

        <div class="section-cta">
            <a href="treks.php" class="outline-pill-btn">Explore Treks</a>
        </div>
    </div>

    <section class="home-cta-band">
        <div class="home-cta-inner">
            <h2 class="home-cta-title">Book Your Adventure</h2>
            <p class="home-cta-subtitle">Ready to embark on your next great adventure? Let's make it happen!</p>
            <div class="buttoncont">
                <a href="book.php" class="button require-auth-link">Book Adventure</a>
                <a href="gallery.php" class="button">Gallery</a>
            </div>
        </div>
    </section>

    <?php include "includes/footer.php"; ?>

    <script src="assets/js/script.js"></script>
</body>
</html>
