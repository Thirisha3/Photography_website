<?php
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https" : "http";
$host = $_SERVER['HTTP_HOST'];
$path = rtrim(dirname($_SERVER['PHP_SELF']), '/\\') . '/';
$basePath = "$protocol://$host$path";
?>
<base href="<?php echo $basePath; ?>">

<?php include 'header.php'; ?>

<section class="about-banner" style="background: url('images/wedding/bride-bold-look.jpg') center/cover no-repeat;">
 <div class="container text-center text-white">
  <h1 class="about-title visually-hidden">BLOG|Wedding photoraphy</h1>

  </div>
</section>


<section class="blog-single py-5">
  <div class="container">
    <h1 class="mb-3 text-center fw-bold">Sacred Traditions, Timeless Frames: Elegant Photo Ideas for Hindu Weddings</h1>
    <div class="text-center mb-5">
      <img src="images/wedding/marriage-photography.jpg" class="img-fluid rounded shadow-lg" alt="Hindu Wedding Photo Ideas">
    </div>
    <p class="lead text-center mb-5">
      Hindu weddings are filled with vibrant rituals, sacred traditions, and emotions that last a lifetime. 
      From the colorful Haldi to the grand Muhurtham, every moment tells a story. 
      Capturing these memories with a balance of traditional and modern photography 
      makes your big day a timeless celebration of love and culture.
    </p>

    <div class="row g-4">
     
      <div class="col-12">
        <div class="card shadow-sm border-0 p-4">
          <h3 class="card-title text-primary">✨ Traditional Grandeur</h3>
          <p class="card-text">
            A Hindu wedding ritual — whether it is the promise of <b>Kanyadaan</b>, <b>Jaimala</b>, 
            or the <b>Agni Sakshi vows</b> — symbolizes the eternal bond between two souls. 
            Natural light, genuine emotions, and sacred details make these frames divine. 
            Rich decorations, vibrant sarees, and temple mandap designs add timeless beauty to every shot.
          </p>
        </div>
      </div>

      
      <div class="col-12">
        <div class="card shadow-sm border-0 p-4 bg-light">
          <h3 class="card-title text-success">🎥 Modern Creativity</h3>
          <p class="card-text">
            Today’s couples love adding a modern twist to their albums. 
            <b>Pre-wedding shoots</b>, <b>cinematic portraits</b>, and <b>drone coverage</b> 
            bring freshness and grandeur. Laughter, hugs, and candid couple portraits 
            add authenticity and personality to the wedding story.
          </p>
        </div>
      </div>

      
      <div class="col-12">
        <div class="card shadow-sm border-0 p-4">
          <h3 class="card-title text-danger">🔥 Muhurtham Shots</h3>
          <p class="card-text">
            The <b>Muhurtham</b> is the most sacred part of a Hindu wedding. 
            Capturing the tying of the <b>thaali/mangalsutra</b>, applying <b>vermillion</b>, 
            and the couple’s first glance together creates powerful, emotional frames. 
            Wide mandap shots, aerial drone views, and teary-eyed close-ups make this moment unforgettable.
          </p>
        </div>
      </div>

     
      <div class="col-12">
        <div class="card shadow-sm border-0 p-4 bg-light">
          <h3 class="card-title text-warning">🌸 Colors and Details</h3>
          <p class="card-text">
            Hindu weddings are a celebration of color — from the golden glow of lamps 
            to the vibrant reds, pinks, and yellows of attire and décor. 
            Intricate <b>mehndi designs</b>, bridal jewelry, and ritual details 
            bring life to every frame, adding cultural richness to your album.
          </p>
        </div>
      </div>
    </div>

    
    <div class="mt-5 p-4 bg-white border-start border-4 border-primary shadow-sm">
      <blockquote class="blockquote mb-0">
        <p><b>Final Thought:</b> The beauty of Hindu wedding photography lies in blending sacred traditions with modern storytelling. Each frame preserves not just moments — but a legacy of love, family, and culture.</p>
      </blockquote>
    </div>
  </div>
</section>

<?php include 'footer.php'; ?>
<style>

.about-banner {
  padding: 160px 0;
  text-align: center;
  background-size: cover;
  background-position: center;
  color: #fff;
  position: relative;
}

.about-banner::after {
  content: "";
  position: absolute;
  top: 0; left: 0; right: 0; bottom: 0;
  background: rgba(0, 0, 0, 0.45);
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

body {
  font-family: "Poppins", sans-serif;
  margin: 0;
  padding: 0;
  line-height: 1.7;
  color: #222;
  background: linear-gradient(180deg, #f7f7f7 0%, #ffffff 100%);
}


section {
  padding: 60px 8%;
}


.blog-single h1 {
  font-size: 2.5rem;
  font-weight: 700;
  color: #111;
  line-height: 1.3;
}


.blog-single p {
  font-size: 1.05rem;
  line-height: 1.9;
  color: #444;
  margin-bottom: 1.2rem;
  text-align: justify;
}


.blog-single img {
  width: 100%;
  max-width: 900px;
  height: auto;
  object-fit: cover;
  display: block;
  margin: 0 auto;
  border-radius: 14px;
  box-shadow: 0 6px 18px rgba(0,0,0,0.2);
}


.blog-single .card {
  border-radius: 14px;
  transition: all 0.3s ease;
  background: #fff;
}

.blog-single .card:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 20px rgba(0,0,0,0.15);
}

.blog-single .card-title {
  font-size: 1.5rem;
  font-weight: 600;
  margin-bottom: 15px;
}

.blog-single .card-text {
  font-size: 1rem;
  color: #555;
  line-height: 1.7;
}


.blog-single blockquote {
  font-size: 1.1rem;
  font-style: italic;
  color: #333;
  padding-left: 15px;
}


.about-banner {
  padding: 160px 0;
  text-align: center;
  background-size: cover;
  background-position: center;
  color: #fff;
  position: relative;
}

.about-banner::after {
  content: "";
  position: absolute;
  top: 0; left: 0; right: 0; bottom: 0;
  background: rgba(0, 0, 0, 0.45);
}

.about-banner .container {
  position: relative;
  z-index: 2;
}


@media (max-width: 992px) {
  .blog-single h1 { font-size: 2rem; }
  .blog-single img { max-height: 400px; }
}

@media (max-width: 768px) {
  .blog-single h1 { font-size: 1.7rem; }
  .blog-single p { font-size: 0.95rem; }
  .blog-single img { max-height: 300px; }
}

@media (max-width: 480px) {
  .blog-single h1 { font-size: 1.5rem; }
  .blog-single p { font-size: 0.9rem; }
  .blog-single img { max-height: 250px; }
}
</style>
