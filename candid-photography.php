<?php
$pageTitle = "Candid Photography | Goodline Photography";
$pageDescription = " Capturing real emotions and natural moments. Perfect for weddings and events.";
$pageURL = "https://www.goodlinephotography.com/candid-photography";

include 'header.php';
?>

<section class="about-banner" style="background: url('images/banner/model-photography-in-madurai.jpg') center/cover no-repeat;">
    <div class="container text-center text-white">
        <h1 class="about-title visually-hidden">candid Photography </h1>
    </div>
</section>
<section class="wedding-hero">
    <div class="container text-center">
        <h2 class="section-title">Candid Photography</h2>
        <p class="gallery-intro">
            Every second tells a story — the stolen glances, the spontaneous laughter, the little gestures that make existence stunning. Our candid pictures captures those real feelings as they spread certainly, turning regular moments into timeless reminiscences. With creativity and instinct, we body existence’s unscripted magic so that you can relive it forever.
        </p>
        <p class="cta-line">👉 Let us capture your proper moments in the most beautiful manner.</p>
        <blockquote class="wedding-quote">
            "A heartfelt birthday celebration packed with laughter, joy, and unfiltered emotions. Every smile, every tear, every candid moment tells a story of affection and connection."
        </blockquote>
        <a href="contact.php" class="btn-primary">Book Your Candid Shoot</a>
    </div>
</section>
<section class="wedding-gallery">
    <div class="container">
        <div class="grid">
            <img src="images/client9/madurai-outdoor.jpg" alt="Bride and groom wedding portrait" loading="lazy">
            <img src="images/client5/couple-shoot.jpg" alt="Candid engagement moment" loading="lazy">
            <img src="images/client7/outdoor-theme.jpg" alt="Bride posing with bold look" loading="lazy">
            <img src="images/client7/frock.jpg" alt="Bride getting ready for ceremony" loading="lazy">
            <img src="images/client4/sunlight.jpg" alt="Aesthetic bride photoshoot" loading="lazy">
            <img src="images/client5/temple-souple-shoot.jpg" alt="Wedding rituals at temple" loading="lazy">
            <img src="images/client6/car-with-couple.jpg" alt="Couple posing at temple" loading="lazy">
            <img src="images/client5/model-girl.jpg" alt="Romantic couple photoshoot" loading="lazy">
            <img src="images/client7/western.jpg" alt="Engagement ring close-up" loading="lazy">
            <img src="images/client6/couple-cute.jpg" alt="Bride and groom smiling during engagement" loading="lazy">
            <img src="images/client5/boy-model.jpg" alt="Couple outdoor photoshoot" loading="lazy">
            <img src="images/client7/outdoor.jpg" alt="Bride in wedding gown photoshoot" loading="lazy">
            <img src="images/client6/couple-hugging.jpg" alt="Couple exchanging rings" loading="lazy">
            <img src="images/client9/people-walk.jpg" alt="Aesthetic bride photoshoot" loading="lazy">
            <img src="images/client4/couple-kiss.jpg" alt="Aesthetic bride photoshoot" loading="lazy">
            <img src="images/client4/swing-images.jpg" alt="Aesthetic bride photoshoot" loading="lazy">

        </div>
    </div>
</section>

<section class="featured-stories">
    <div class="container">
        <h2 class="section-title">Featured Wedding Stories</h2>
        <div class="story-grid">

            <!-- Story 1 -->
            <div class="story-card">
                <img src="images/client4/couple-kiss.jpg" alt="Anjali & Karthik Wedding" loading="lazy">
                <div class="story-content">
                    <h3>Ashwin&Shalini</h3>
                    <p>A traditional temple wedding filled with vibrant rituals and heartfelt emotions.</p>
                    <a href="client/aswin-shalini" class="btn-secondary">View Story</a>
                </div>
            </div>

            <!-- Story 2 -->
            <div class="story-card">
                <img src="images/client5/beach-shoot.jpg" alt="Sneha & Arjun Wedding" loading="lazy">
                <div class="story-content">
                    <h3>Sneha & Arjun</h3>
                    <p>A joyful celebration where every frame captured the warmth of family and love.</p>
                    <a href="client/candid-shoots" class="btn-secondary">View Story</a>
                </div>
            </div>

            <!-- Story 3 -->
            <div class="story-card">
                <img src="images/client6/car-with-couple.jpg" alt="Sne & Arj Wedding" loading="lazy">
                <div class="story-content">
                    <h3>Ponpandi&saranya</h3>
                    <p>A beautiful celebration capturing love, laughter, and unforgettable moments.</p>
                    <a href="client/saranya" class="btn-secondary">View Story</a>
                </div>
            </div>

            <!-- Story 4 -->
            <div class="story-card">
                <img src="images/client7/red-kiss.jpg" alt="Sne & Arj Wedding" loading="lazy">
                <div class="story-content">
                    <h3>Raj</h3>
                    <p>A beautiful celebration capturing love, laughter, and unforgettable moments.</p>
                    <a href="client/raj" class="btn-secondary">View Story</a>
                </div>
            </div>
            <!-- Story 5 -->
            <div class="story-card">
                <img src="images/client9/madurai-outdoor.jpg" alt="Sne & Arj Wedding" loading="lazy">
                <div class="story-content">
                    <h3>Kali</h3>
                    <p>A beautiful celebration capturing love, laughter, and unforgettable moments.</p>
                    <a href="client/kali" class="btn-secondary">View Story</a>
                </div>
            </div>

        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
<style>
    :root {
        --cta-color: #d63384;
    }

    body {
        font-family: "Poppins", sans-serif;
        margin: 0;
        padding: 0;
        line-height: 1.6;
        color: #222;
        background: #fff;
    }

    section {
        padding: 100px 8%;
    }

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
        background: #FFD700;
        margin: 0 15px;
        border-radius: 2px;
    }

    .gallery-intro {
        max-width: 800px;
        margin: 0 auto 0;
        font-size: 18px;
        color: #444;
    }

    .cta-line {
        font-weight: 600;
        font-size: 18px;
        color: var(--cta-color);
        margin: 20px 0;
    }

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
        background: #b0246c;
        transform: translateY(-2px);
    }


    .about-banner {
        position: relative;
        height: 50vh;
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
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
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
        margin: 0 0 0 0;
        border-radius: 0;
        transition: transform 0.4s ease;
        cursor: pointer;
    }


    .wedding-gallery .grid img:hover {
        transform: scale(1.05);
    }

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
        background: #d63384;
        padding: 10px 22px;
        border-radius: 25px;
        font-weight: 500;
    }

    .btn-secondary:hover {
        background: #b0246c;
    }

    @media (max-width: 1200px) {
        .wedding-gallery .grid {
            column-count: 3;
            column-gap: 0;
        }
    }

    @media (max-width: 992px) {
        .wedding-gallery .grid {
            column-count: 2;
            column-gap: 0;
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


    @media (max-width: 576px) {
        section {
            padding: 60px 5%;
        }

        .wedding-gallery .grid {
            column-count: 2;
            column-gap: 10px;
        }

        .wedding-gallery .grid img {
            height: auto;
            object-fit: contain;
            width: 100%;
            margin-bottom: 10px;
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
</style>