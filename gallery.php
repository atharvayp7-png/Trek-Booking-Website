<?php if (session_status() === PHP_SESSION_NONE) { session_start(); } ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AdventureTrails — Gallery</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
    <?php include "includes/header.php"; ?>

    <section class="page-hero page-hero-gallery">
        <div class="page-hero-content">
            <h1 class="page-hero-title">Adventure Gallery</h1>
            <p class="page-hero-subtitle">Witness the breathtaking moments captured by our trekkers</p>
        </div>
    </section>

    <div class="container10 page-section" id="gallery">
        <div class="container11">
            <div class="container12">
                <h3 class="heading10">Himalayan Peaks</h3>
                <p class="paragraph12">Everest Base Camp Trek</p>
            </div>

            <div class="container13">
                <h3 class="heading10">Team Spirit</h3>
                <p class="paragraph12">Annapurna Circuit</p>
            </div>

            <div class="container14">
                <h3 class="heading10">Golden Sunrise</h3>
                <p class="paragraph12">Kilimanjaro Summit</p>
            </div>
        </div>

        <div class="container15">
            <div class="container16">
                <h3 class="heading10">Valley Views</h3>
                <p class="paragraph12">Torres del Paine</p>
            </div>

            <div class="container17">
                <h3 class="heading10">Ancient Ruins</h3>
                <p class="paragraph12">Inca Trail Classic</p>
            </div>

            <div class="container18">
                <h3 class="heading10">Camp Life</h3>
                <p class="paragraph12">Base Camp Experience</p>
            </div>
        </div>
    </div>

    <section class="home-cta-band">
        <div class="home-cta-inner">
            <h2 class="home-cta-title">Book Your Adventure</h2>
            <p class="home-cta-subtitle">Ready to embark on your next great adventure? Let's make it happen!</p>
            <div class="buttoncont">
                <a href="treks.php" class="button">Explore Treks</a>
                <a href="book.php" class="button require-auth-link">Book Adventure</a>
            </div>
        </div>
    </section>

    <?php include "includes/footer.php"; ?>

    <script src="assets/js/script.js"></script>
</body>
</html>
