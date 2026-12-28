<?php if (session_status() === PHP_SESSION_NONE) { session_start(); } ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AdventureTrails — Reviews</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
    <?php include "includes/header.php"; ?>

    <section class="page-hero page-hero-reviews">
        <div class="page-hero-content">
            <h1 class="page-hero-title">What Our Trekkers Say</h1>
            <p class="page-hero-subtitle">Real experiences from real adventurers</p>
        </div>
    </section>

    <div class="container19 page-section" id="reviews">
        <div class="container21">
            <div class="container22">
                <div class="stars">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div><br>
                <p class="paragraph14">"The Everest Base Camp trek was absolutely life-changing! The guides were incredible, and the entire experience exceeded my expectations. AdventureTrails made my dream come true!"</p><br>
                <h3 class="heading12">Sarah Johnson</h3>
                <p class="paragraph15">Everest Base Camp Trek</p>
            </div>

            <div class="container22">
                <div class="stars">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div><br>
                <p class="paragraph14">"Amazing organization and attention to detail. The Annapurna Circuit was perfectly planned, and I felt safe throughout the entire journey. Highly recommended!"</p><br>
                <h3 class="heading12">Mike Chen</h3>
                <p class="paragraph15">Annapurna Circuit Trek</p>
            </div>

            <div class="container22">
                <div class="stars">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div><br>
                <p class="paragraph14">"Kilimanjaro was challenging but so rewarding! The team support was exceptional, and reaching the summit was the highlight of my life. Thank you AdventureTrails!"</p><br>
                <h3 class="heading12">Emma Davis</h3>
                <p class="paragraph15">Kilimanjaro Summit Trek</p>
            </div>

            <div class="container22">
                <div class="stars">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div><br>
                <p class="paragraph14">"Every single day on the trail was seamlessly organized—from comfortable camps and warm meals to knowledgeable guides who kept our morale high. Easily the best adventure trip I've taken!"</p><br>
                <h3 class="heading12">David Patel</h3>
                <p class="paragraph15">Annapurna Circuit Trek</p>
            </div>

            <div class="container22">
                <div class="stars">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div><br>
                <p class="paragraph14">"As a solo traveler, I felt welcomed from day one. The acclimatization schedule was spot-on, and waking up to snow-capped Himalayan peaks outside our tent was pure magic."</p><br>
                <h3 class="heading12">Priya Sharma</h3>
                <p class="paragraph15">Himalayan Base Camp Trek</p>
            </div>

            <div class="container22">
                <div class="stars">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div><br>
                <p class="paragraph14">"Reaching the Sun Gate at sunrise after four days along the ancient stone paths left our entire group speechless. AdventureTrails takes care of every detail with real professionalism."</p><br>
                <h3 class="heading12">Lucas Martinez</h3>
                <p class="paragraph15">Inca Trail Classic</p>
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
