<?php
$pageTitle = "Book Photography Session | Goodline Photography";
$pageDescription = "Book your photography session with Goodline Photography  for weddings, events and photoshoots.";
$pageURL = "https://www.goodlinephotography.com/contact";

include 'header.php';
?>

<section class="about-banner" style="background: url('images/banner/book-now-banner.jpg') center/cover no-repeat;">
    <h1 class="about-title visually-hidden">contact</h1>
</section>
<section class="book-section">
    <div class="container">
        <div class="book-content">
            <div class="contact-info">
                <h2>Book Us Now <span class="underline"></span></h2>
                <p>We’re here to make things simple and capture your wedding as a story you’ll cherish forever. If you’re ready to start, why wait?</p>
                <p>Book us now — we can’t wait to be part of your big day!</p>

                <div class="info-item">
                    <div>
                        <h4>ADDRESS</h4>
                        <p>Y, 3/184-B, Melur-Mattuthavani Main Road, opposite to Kasim Residency, Nethaji Nagar, Otthakadai, Madurai, Anbu Nagar, Tamil Nadu 625107</p>
                    </div>
                </div>

                <div class="info-item">
                    <div>
                        <h4>PHONE NUMBER</h4>
                        <p>+91 91500 56656<br> +91 86751 54555</p>
                    </div>
                </div>

                <div class="info-item">
                    <div>
                        <h4>MAIL ID</h4>
                        <p>goodlinephotography@gmail.com</p>
                    </div>
                </div>
            </div>

            <div class="contact-form">
                <form id="bookingForm">
                    <input type="text" name="name" id="name" placeholder="Name" required>
                    <input type="text" name="place" id="place" placeholder="Place" required>
                    <input type="date" name="date" id="date" placeholder="Date" required>
                    <div class="half-inputs">
                        <input type="text" name="phone" id="phone" placeholder="Phone" required>
                        <input type="email" name="mail" id="mail" placeholder="Mail" required>
                    </div>
                    <textarea name="message" id="message" placeholder="Message" required></textarea>
                    <a href="#" class="book-session-btn">Book Your Session</a>

                </form>
            </div>

        </div>
    </div>
</section>

<section class="map-section" style="margin-top:40px; text-align:center;">
    <h3 style="margin-bottom:20px; font-size:28px; font-weight:600; color:#333;">
        Find Us Here
    </h3>

    <div style="max-width:100%; height:450px; border-radius:12px; overflow:hidden; box-shadow:0 4px 15px rgba(0,0,0,0.15); margin:0 auto;">
        <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3929.7279016751268!2d78.183978074793!3d9.956581890146571!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3b00c5b74101d369%3A0xf25f3c43e26bab71!2sGoodline%20Photography!5e0!3m2!1sen!2sin!4v1757589779383!5m2!1sen!2sin"
            width="100%"
            height="100%"
            style="border:0;"
            allowfullscreen=""
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade">
        </iframe>
    </div>
    <div style="margin-top:25px;">
        <a href="https://www.google.com/maps/dir/?api=1&destination=Goodline+Photography,+3/184-B,+Melur-Mattuthavani+Main+Road,+Otthakadai,+Madurai,+Tamil+Nadu+625107"
            target="_blank"
            style="display:inline-block; padding:14px 30px; background:linear-gradient(135deg, #9b9898ff, #9d9d9cff); color:#fff; font-size:16px; font-weight:600; border-radius:50px; text-decoration:none; box-shadow:0 6px 15px rgba(0,0,0,0.2); transition:all 0.3s ease;">
            Get Directions
        </a>
        <br><br>
    </div>
</section>


<?php include 'footer.php'; ?>
<style>
    .about-banner {
        padding: 250px 0;
        text-align: center;
        background-size: cover;
        background-position: center;
        color: #fff;
        position: relative;
    }

    .about-banner::after {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.4);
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

    .book-section {
        padding: 80px 0;
        font-family: "Poppins", sans-serif;
        background: linear-gradient(135deg, #fafafa, #efeeee);
        color: #000;
    }


    .book-title {
        font-size: 32px;
        text-align: center;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 15px;
        margin-bottom: 40px;
    }

    .book-title span.underline-left,
    .book-title span.underline-right {
        display: inline-block;
        width: 60px;
        height: 4px;
        background: gold;
    }

    .book-title span.underline-left {
        margin-right: 10px;
    }

    .book-title span.underline-right {
        margin-left: 10px;
    }


    .book-content {
        display: flex;
        flex-wrap: wrap;
        gap: 50px;
        justify-content: center;
        align-items: flex-start;
    }


    .contact-info {
        flex: 1 1 400px;
    }

    .contact-info p {
        margin-bottom: 15px;
    }

    .info-item {
        display: flex;
        gap: 15px;
        margin-bottom: 20px;
    }

    .info-item .icon {
        font-size: 24px;
    }


    .contact-form {
        flex: 1 1 400px;
        width: 100%;
    }

    .contact-form form input,
    .contact-form form textarea {
        width: 100%;
        padding: 12px 15px;
        margin-bottom: 15px;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 16px;
        outline: none;
    }

    .contact-form form input:focus,
    .contact-form form textarea:focus {
        border-color: gold;
        box-shadow: 0 0 5px rgba(255, 215, 0, 0.5);
    }

    .contact-form form .half-inputs {
        display: flex;
        gap: 15px;
    }

    .contact-form form .half-inputs input {
        flex: 1;
    }

    .contact-form form textarea {
        min-height: 120px;
        resize: vertical;
    }


    .book-session-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        background: #e0e0e0;
        color: #000;
        font-weight: 600;
        padding: 8px 16px;
        border-radius: 50px;
        border: 1px solid #aaa;
        text-decoration: none;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
        transition: transform 0.2s, box-shadow 0.2s;
        margin: 20px auto 0 auto;
        max-width: 200px;
        cursor: pointer;
    }

    .book-session-btn:hover {
        transform: scale(1.05);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    }


    @media (max-width: 992px) {
        .book-content {
            flex-direction: column;
            align-items: center;
        }

        .book-title {
            font-size: 28px;
        }

        .book-title span.underline-left,
        .book-title span.underline-right {
            width: 40px;
            height: 3px;
        }

        .contact-form {
            width: 100%;
        }
    }

    @media (max-width: 768px) {

        .contact-info h2 {
            font-size: 22px;
        }

        .contact-info p {
            font-size: 14px;
        }


        .contact-form form input,
        .contact-form form textarea {
            font-size: 14px;
            padding: 10px 12px;
        }


        .contact-form form .half-inputs input {
            font-size: 14px;
        }

        .book-session-btn {
            font-size: 14px;
            padding: 6px 12px;
            max-width: 180px;
        }
    }

    @media (max-width: 480px) {
        .contact-info h2 {
            font-size: 20px;
        }

        .contact-info p {
            font-size: 13px;
        }

        .book-session-btn {
            font-size: 13px;
            padding: 5px 10px;
            max-width: 160px;
        }
    }
</style>