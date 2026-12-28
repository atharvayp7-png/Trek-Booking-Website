<?php if (session_status() === PHP_SESSION_NONE) { session_start(); } ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AdventureTrails — FAQ</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
    <?php include "includes/header.php"; ?>

    <section class="page-hero page-hero-faq">
        <div class="page-hero-content">
            <h1 class="page-hero-title">Frequently Asked Questions</h1>
            <p class="page-hero-subtitle">Everything you need to know about your adventure</p>
        </div>
    </section>

    <div class="container24 page-section" id="faq">
        <div class="container25">
            <h3 class="heading14" id="heading14">What's included in the trek package?<span class="plussymbol">+</span></h3>
            <p class="paragraph17" id="paragraph17">Our packages include professional guides, permits, accommodation, meals during the trek, safety equipment, and emergency support. International flights and personal gear are not included.</p>
        </div>

        <hr class="divider">

        <div class="container26">
            <h3 class="heading15" id="heading15">What fitness level is required?<span class="plussymbol">+</span></h3>
            <p class="paragraph18" id="paragraph18">Fitness requirements vary by trek difficulty. We recommend regular cardio exercise and hiking practice 2-3 months before your trek. We provide detailed fitness guidelines upon booking.</p>
        </div>

        <hr class="divider">

        <div class="container27">
            <h3 class="heading16" id="heading16">What about altitude sickness?<span class="plussymbol">+</span></h3>
            <p class="paragraph19" id="paragraph19">Our itineraries include proper acclimatization days. Our guides are trained in altitude sickness recognition and treatment. We carry emergency oxygen and have evacuation protocols in place.</p>
        </div>

        <hr class="divider">

        <div class="container28">
            <h3 class="heading17" id="heading17">Can I join as a solo traveler?<span class="plussymbol">+</span></h3>
            <p class="paragraph20" id="paragraph20">Absolutely! Many of our trekkers are solo travelers. We create a welcoming group environment where you'll make lifelong friends and memories.</p>
        </div>

        <hr class="divider">

        <div class="container29">
            <h3 class="heading18" id="heading18">What's your cancellation policy?<span class="plussymbol">+</span></h3>
            <p class="paragraph21" id="paragraph21">We offer flexible cancellation policies. Full refund if cancelled 60+ days before departure, 50% refund 30-59 days before, and 25% refund 15-29 days before departure.</p>
        </div>

        <hr class="divider">

        <div class="container30">
            <h3 class="heading19" id="heading19">Do you provide equipment?<span class="plussymbol">+</span></h3>
            <p class="paragraph22" id="paragraph22">We provide group safety equipment, tents, and cooking gear. Personal items like clothing, boots, and sleeping bags are your responsibility, though we can arrange rentals.</p>
        </div>

        <hr class="divider">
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
