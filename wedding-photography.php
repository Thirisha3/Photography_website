<?php
$pageTitle = "Wedding Photography | Goodline Photography";
$pageDescription = "Professional wedding photography capturing traditional and candid moments for your special day.";
$pageURL = "https://www.goodlinephotography.com/wedding-photography"; 
$pageImage = "https://www.goodlinephotography.com/images/services/wedding.jpg";

include 'header.php';
?>

<section class="about-banner">
    <div class="container text-center text-white">
        <h1 class="about-title visually-hidden">
            Wedding Photography services
        </h1>
    </div>
</section>

<section class="wedding-hero">
    <div class="container text-center">
        <h2 class="section-title">Professional Wedding Photography</h2>
        <p class="gallery-intro">
            Every wedding is a unique story filled with emotions, traditions, and unforgettable moments. Our wedding photography goes beyond simple pictures — we capture laughter, tears, and meaningful details that make your day special. With a blend of creativity and storytelling, we transform your wedding into timeless memories.
        </p>
        <p class="cta-line">👉 Let us capture your love story in the most stunning way.</p>
        <blockquote class="wedding-quote">
            "A traditional temple wedding full of vibrant rituals and heartfelt emotions. Everyone shares the joy of two souls starting their life together."
        </blockquote>
        <a href="contact.php" class="btn-primary">Book Your Wedding Shoot</a>
    </div>
</section>


<section class="wedding-gallery">
    <div class="container">
        <div class="grid">
            <img src="images/wedding/wedding-image.jpg" alt="Bride and groom wedding portrait" loading="lazy">
            <img src="images/wedding/engagement-moments.jpg" alt="Candid engagement moment" loading="lazy">
            <img src="images/wedding/bride-bold-look.jpg" alt="Bride posing with bold look" loading="lazy">
            <img src="images/wedding/marriage-photography.jpg" alt="Bride getting ready for ceremony" loading="lazy">
            <img src="images/wedding/temple.jpg" alt="Wedding rituals at temple" loading="lazy">
            <img src="images/wedding/couple-temple-shoot.jpg" alt="Couple posing at temple" loading="lazy">
            <img src="images/wedding/romantic-couple.jpg" alt="Romantic couple photoshoot" loading="lazy">
            <img src="images/wedding/engagemt-ring.jpg" alt="Engagement ring close-up" loading="lazy">
            <img src="images/wedding/engagement-image.jpg" alt="Bride and groom smiling during engagement" loading="lazy">
            <img src="images/wedding/couple-shoot.jpg" alt="Couple outdoor photoshoot" loading="lazy">
            <img src="images/wedding/kerala-wedding.jpg" alt="Traditional Kerala wedding moments" loading="lazy">
            <img src="images/wedding/bride-gown-shoot.jpg" alt="Bride in wedding gown photoshoot" loading="lazy">
            <img src="images/wedding/ring-couple-shoot.jpg" alt="Couple exchanging rings" loading="lazy">
            <img src="images/wedding/bride-shoot-asthetic.jpg" alt="Aesthetic bride photoshoot" loading="lazy">
        </div>
    </div>
</section>


<section class="featured-stories">
    <div class="container">
        <h2 class="section-title">Featured Wedding Stories</h2>
        <div class="story-grid">

            <!-- Story 1 -->
            <div class="story-card">
                <img src="images/wedding/bride-shoot.jpg" alt="Anjali & Karthik Wedding" loading="lazy">
                <div class="story-content">
                    <h3>Anjali & Karthik</h3>
                    <p>A traditional temple wedding filled with vibrant rituals and heartfelt emotions.</p>
                    <a href="client/anjali-karthik" class="btn-secondary">View Story</a>
                </div>
            </div>

            <!-- Story 2 -->
            <div class="story-card">
                <img src="images/client2/Pinterest10.jpg" alt="Sneha & Arjun Wedding" loading="lazy">
                <div class="story-content">
                    <h3>muthukrish</h3>
                    <p>A joyful celebration where every frame captured the warmth of family and love.</p>
                    <a href="client/muthukrish" class="btn-secondary">View Story</a>
                </div>
            </div>

            <!-- Story 3 -->
            <div class="story-card">
                <img src="images/client3/2.jpg" alt="Sne & Arj Wedding" loading="lazy">
                <div class="story-content">
                    <h3>Vetri</h3>
                    <p>A beautiful celebration capturing love, laughter, and unforgettable moments.</p>
                    <a href="client/vetri" class="btn-secondary">View Story</a>
                </div>
            </div>
            <!-- Story 4 -->
            <div class="story-card">
                <img src="images/client8/kerala-wedding.jpg" alt="Selva" loading="lazy">
                <div class="story-content">
                    <h3>Selva</h3>
                    <p>A beautiful celebration capturing love, laughter, and unforgettable moments.</p>
                    <a href="client/selva" class="btn-secondary">View Story</a>
                </div>
            </div>

        </div>
    </div>
</section>
<div class="internal-link-box">
    <p class="internal-text">
        Looking for wedding photography in Madurai?
    </p>
    <a href="wedding-photography-in-madurai.php" class="internal-link-btn">
        Explore Madurai Wedding Photography
    </a>
</div>

<?php include 'footer.php'; ?>

<style>
    :root {
        --cta-color: #d63384;
        --cta-hover: #b0246c;
        --accent-color: #FFD700;
        --font-family: "Poppins", sans-serif;
        --text-color: #222;
    }

    /* GLOBAL STYLES */
    body {
        font-family: var(--font-family);
        margin: 0;
        padding: 0;
        line-height: 1.6;
        color: var(--text-color);
        background: #fff;
    }

    section {
        padding: 100px 8%;
    }

    /* SECTION TITLE */
    h2.section-title {
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 28px;
        color: #111;
        margin-bottom: 30px;
        text-transform: uppercase;
        line-height: 1.4;
        letter-spacing: 1px;
    }

    h2.section-title::before,
    h2.section-title::after {
        content: "";
        width: 60px;
        height: 3px;
        background: var(--accent-color);
        margin: 0 15px;
        border-radius: 2px;
    }

    /* ABOUT BANNER */
    .about-banner {
        position: relative;
        height: 50vh;
        background: url('images/banner/outdooor-model-shoot.jpg') center/cover no-repeat;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        color: #fff;
        padding: 0;
        overflow: hidden;
    }

    .about-banner::after {
        content: "";
        position: absolute;
        inset: 0;
        background: rgba(0, 0, 0, 0.4);
        z-index: 1;
    }

    .about-banner .container {
        position: relative;
        z-index: 2;
    }

    .visually-hidden {
        position: absolute;
        width: 1px;
        height: 1px;
        padding: 0;
        margin: -1px;
        overflow: hidden;
        clip: rect(0, 0, 0, 0);
        white-space: nowrap;
        border: 0;
    }

    /* GALLERY INTRO */
    .gallery-intro {
        max-width: 800px;
        margin: 0 auto;
        font-size: 18px;
        color: #444;
    }

    /* CTA LINE */
    .cta-line {
        font-weight: 600;
        font-size: 18px;
        color: var(--cta-color);
        margin: 20px 0;
    }

    /* BUTTONS */
    .btn-primary,
    .btn-secondary {
        display: inline-block;
        background: var(--cta-color);
        color: #fff;
        padding: 12px 28px;
        border-radius: 30px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .btn-primary:hover,
    .btn-secondary:hover {
        background: var(--cta-hover);
        transform: translateY(-2px);
    }

    /* WEDDING GALLERY */
    .wedding-gallery {
        padding: 80px 0;
        background: linear-gradient(135deg, #fafafa, #f1f1f1);
    }

    .wedding-gallery .grid {
        column-count: 4;
        column-gap: 0;
    }

    .wedding-gallery .grid img {
        width: 100%;
        display: block;
        margin: 0;
        border-radius: 0;
        transition: transform 0.4s ease;
        cursor: pointer;
    }

    .wedding-gallery .grid img:hover {
        transform: scale(1.05);
    }

    /* FEATURED STORIES */
    .featured-stories {
        padding-top: 60px;
    }

    .story-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 25px;
    }

    .story-card {
        border-radius: 8px;
        overflow: hidden;
        border: 1px solid #ccc;
        background: #fff;
        box-shadow: none;
        transition: transform 0.3s ease;
    }

    .story-card:hover {
        transform: translateY(-3px);
    }

    .story-card img {
        width: 100%;
        height: 280px;
        object-fit: cover;
    }

    .story-content {
        padding: 18px;
        text-align: center;
    }

    .story-content h3 {
        font-size: 20px;
        font-weight: 600;
        margin-bottom: 8px;
        color: #111;
    }

    .story-content p {
        font-size: 15px;
        color: #555;
        margin-bottom: 15px;
    }

    .btn-secondary {
        background: var(--cta-color);
        padding: 10px 22px;
        border-radius: 25px;
        font-weight: 500;
    }

    /* RESPONSIVE STYLES */
    @media (max-width: 1200px) {
        .wedding-gallery .grid {
            column-count: 3;
        }
    }

    @media (max-width: 992px) {
        .wedding-gallery .grid {
            column-count: 2;
        }

        .gallery-intro {
            font-size: 16px;
        }

        .story-grid {
            grid-template-columns: 1fr 1fr;
        }
    }

    @media (max-width: 768px) {
        .story-grid {
            grid-template-columns: 1fr;
        }

        .story-card img {
            height: 220px;
        }

        .about-banner {
            height: 60vh;
            padding: 0 10px;
        }

        .about-banner h1 {
            font-size: 22px;
        }
    }

    /* MOBILE (<576px) */
    @media (max-width: 576px) {
        section {
            padding: 60px 5%;
        }

        .wedding-gallery .grid {
            column-count: 2;
            column-gap: 10px;
        }

        .wedding-gallery .grid img {
            width: 100%;
            margin-bottom: 10px;
            object-fit: contain;
        }

        .gallery-intro {
            font-size: 15px;
        }

        .cta-line {
            font-size: 16px;
        }

        h2.section-title {
            font-size: 20px;
            line-height: 1.5;
            margin-bottom: 25px;
            padding: 0 10px;
            word-break: break-word;
        }

        h2.section-title::before,
        h2.section-title::after {
            width: 30px;
            height: 2px;
            margin: 0 6px;
        }
    }

    /* =========================
INTERNAL SEO LINK BOX
========================= */

    .internal-link-box {
        margin: 60px auto;
        padding: 30px 25px;
        max-width: 700px;
        text-align: center;

        background: #fff8f2;
        border-radius: 12px;
        border-top: 3px solid #d4af37;

        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.06);
    }

    /* TEXT */
    .internal-text {
        font-size: 18px;
        color: #333;
        margin-bottom: 18px;
        font-weight: 500;
        line-height: 1.6;
    }

    /* BUTTON LINK */
    .internal-link-btn {
        display: inline-block;
        padding: 12px 26px;
        font-size: 15px;
        font-weight: 600;

        background: #d63384;
        color: #fff;
        text-decoration: none;

        border-radius: 30px;
        transition: all 0.3s ease;
    }

    /* HOVER */
    .internal-link-btn:hover {
        background: #b0246c;
        transform: translateY(-2px);
    }

    /* =========================
TABLET
========================= */
    @media (max-width: 992px) {

        .internal-link-box {
            padding: 25px 20px;
            margin: 50px 20px;
        }

        .internal-text {
            font-size: 16px;
        }

        .internal-link-btn {
            font-size: 14px;
            padding: 10px 22px;
        }
    }

    /* =========================
MOBILE
========================= */
    @media (max-width: 576px) {

        .internal-link-box {
            padding: 20px 15px;
            margin: 40px 10px;
            border-radius: 10px;
        }

        .internal-text {
            font-size: 14px;
            line-height: 1.5;
        }

        .internal-link-btn {
            font-size: 13px;
            padding: 9px 18px;
            width: 100%;
            /* full width button */
            text-align: center;
        }
    }

    /* =========================
SMALL MOBILE
========================= */
    @media (max-width: 400px) {

        .internal-text {
            font-size: 13px;
        }

        .internal-link-btn {
            font-size: 12px;
            padding: 8px 16px;
        }
    }
</style>