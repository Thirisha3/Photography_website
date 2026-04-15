
<?php
// ✅ Detect correct base path for both localhost and Hostinger
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https" : "http";
$host = $_SERVER['HTTP_HOST'];
$path = rtrim(dirname($_SERVER['PHP_SELF']), '/\\') . '/';
$basePath = "$protocol://$host$path";
?>

<!-- ✅ Set base path so CSS, JS & images load correctly -->
<base href="<?php echo $basePath; ?>">

<?php include 'header.php'; ?>

<!-- Banner Section -->
<section class="about-banner" style="background: url('images/wedding/post-wedding-image.jpg') center/cover no-repeat;">
  <div class="container text-center text-white">
    <h1 class="about-title visually-hidden">BLOG | candid Photography</h1>
  </div>
</section>

<!-- Blog Section -->
<section class="blog-single py-5">
  <div class="container">
    <!-- Blog Title -->
    <h1 class="mb-3 text-center fw-bold">Capturing Love in Nature: Outdoor Wedding Photography Ideas</h1>

    <!-- Feature Image -->
    <div class="text-center mb-5">
      <img src="images/wedding/couple-photography-in-madurai.jpg" class="img-fluid rounded shadow-lg" alt="Outdoor Wedding Photography Ideas">
    </div>

    <!-- Blog Intro -->
    <p class="lead text-center mb-5">
      Outdoor weddings carry a magical blend of <b>natural light</b>, <b>scenic backdrops</b>, and <b>authentic emotions</b>. 
      From lush gardens to rustic venues, every outdoor setting creates an ideal canvas for timeless wedding photography. 
      With the right approach, outdoor photos not only capture your big day but also preserve the natural beauty surrounding it. 
    </p>

    <!-- Blog Sections -->
    <div class="row g-4">
      <!-- Golden Hour -->
      <div class="col-12">
        <div class="card shadow-sm border-0 p-4">
          <h3 class="card-title text-warning">🌅 Golden Hour Magic</h3>
          <p class="card-text">
            One of the most iconic times for outdoor photography is the <b>golden hour</b>. 
            The soft, warm glow just after sunrise or before sunset makes every frame dreamy and romantic. 
            Capturing couple portraits during this time adds depth and elegance to the wedding album.
          </p>
        </div>
      </div>

      <!-- Scenic Backdrops -->
      <div class="col-12">
        <div class="card shadow-sm border-0 p-4 bg-light">
          <h3 class="card-title text-success">🌿 Scenic Backdrops</h3>
          <p class="card-text">
            Whether it’s a <b>beachside ceremony</b>, a temple courtyard, or a forest wedding, 
            outdoor shoots allow photographers to use <b>nature as a grand backdrop</b>. 
            Wide-angle shots showcase landscapes, while close-ups highlight raw emotions against vibrant surroundings.
          </p>
        </div>
      </div>

      <!-- Candid Moments -->
      <div class="col-12">
        <div class="card shadow-sm border-0 p-4">
          <h3 class="card-title text-primary">📸 Candid Moments in Nature</h3>
          <p class="card-text">
            Outdoor settings naturally inspire candid emotions — laughter during rituals, children playing, 
            or family bonding under open skies. These genuine moments bring <b>authentic storytelling</b> 
            to the wedding album, making it more personal and memorable.
          </p>
        </div>
      </div>

      <!-- Drone Photography -->
      <div class="col-12">
        <div class="card shadow-sm border-0 p-4 bg-light">
          <h3 class="card-title text-danger">🚁 Drone Photography</h3>
          <p class="card-text">
            Drones elevate outdoor wedding photography with breathtaking <b>aerial views</b>. 
            From capturing the decorated mandap to wide shots of the venue, 
            drone photography adds a <b>cinematic dimension</b> to your wedding memories.
          </p>
        </div>
      </div>
    </div>

    <!-- Final Thought -->
    <div class="mt-5 p-4 bg-white border-start border-4 border-success shadow-sm rounded">
      <blockquote class="blockquote mb-0">
        <p><b>Final Thought:</b> Outdoor wedding photography is all about blending love stories with nature. 
        By using golden light, scenic landscapes, and candid emotions, photographers create albums that remain timeless treasures.</p>
      </blockquote>
    </div>
  </div>
</section>

<?php include 'footer.php'; ?>

<style>
/* =========================
   GLOBAL STYLES
========================= */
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

/* Section spacing */
section {
  padding: 60px 8%;
}

/* Blog Main Title */
.blog-single h1 {
  font-size: 2.5rem;
  font-weight: 700;
  color: #111;
  line-height: 1.3;
}

/* Paragraphs */
.blog-single p {
  font-size: 1.05rem;
  line-height: 1.9;
  color: #444;
  margin-bottom: 1.2rem;
  text-align: justify;
}

/* Blog Feature Image */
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

/* Blog Section Cards */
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

/* Final Thought Box */
.blog-single blockquote {
  font-size: 1.1rem;
  font-style: italic;
  color: #333;
  padding-left: 15px;
}

/* Banner Section */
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

/* Responsive Adjustments */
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
