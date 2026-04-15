<?php
$pageTitle = "Photography Blog | Goodline Photography";
$pageDescription = "Explore photography tips, ideas and real stories from Goodline Photography in Madurai.";
$pageURL = "https://www.goodlinephotography.com/blog";

include 'header.php';
?>

<section class="about-banner" style="background: url('images/wedding/couple-photography-in-madurai.jpg') center/cover no-repeat;">
  <div class="container text-center text-white">
    <h1 class="about-title visually-hidden">
      BLOG
    </h1>
  </div>
</section>

<section class="blog py-5">
  <div class="container">
    <h2 class="section-title text-center mb-5">Our Blog</h2>

    <div class="row g-4">

      <!-- Blog 1 -->
      <div class="col-md-4">
        <div class="card shadow-sm border-0 h-100 rounded-4">
          <img src="images/wedding/bride-shoot.jpg" class="card-img-top rounded-top-4" alt="Wedding Photography Tips">
          <div class="card-body">
            <h5 class="card-title">
              Sacred Traditions, Timeless Frames: Elegant Photo Ideas for Hindu Weddings
            </h5>
            <a href="blog/wedding-photography-tips" class="text-danger fw-bold">
              READ MORE »
            </a>
          </div>
          <div class="card-footer bg-white border-0 text-muted small">
            26/08/2025
          </div>
        </div>
      </div>

      <!-- Blog 2 -->
      <div class="col-md-4">
        <div class="card shadow-sm border-0 h-100 rounded-4">
          <img src="images/wedding/couple-photography-in-madurai.jpg" class="card-img-top rounded-top-4" alt="Candid Photography">
          <div class="card-body">
            <h5 class="card-title">
              Capturing Love in Nature: Outdoor Wedding Photography Ideas
            </h5>

            <a href="blog/madurai-candid-photography" class="text-danger fw-bold">
              READ MORE »
            </a>
          </div>
          <div class="card-footer bg-white border-0 text-muted small">
            08/09/2025
          </div>
        </div>
      </div>

    </div>
  </div>
</section>



<?php include 'footer.php'; ?>
<style>
  body {
    font-family: "Poppins", sans-serif;
    margin: 0;
    padding: 0;
    line-height: 1.6;
    color: #222;
    background: #fff;
  }

  section {
    padding: 60px 8%;
  }

  h2.section-title {
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 28px;
    color: #111;
    margin-bottom: 40px;
    text-transform: uppercase;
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

  .about-banner {
    padding: 200px 0;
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

  .about-banner h1 {
    font-size: 42px;
    font-weight: 700;
    margin-bottom: 15px;
  }



  .blog {
    background: #fafafa;
  }

  .blog h2 {
    font-size: 2rem;
    font-weight: 700;
    margin-bottom: 2rem;
    color: #222;
  }

  .blog .card {
    border-radius: 20px;
    overflow: hidden;
    transition: all 0.3s ease-in-out;
  }

  .blog .card img {
    height: 240px;
    object-fit: cover;
    transition: transform 0.4s ease;
  }

  .blog .card:hover img {
    transform: scale(1.05);
  }

  .blog .card-body {
    padding: 1.2rem;
  }

  .blog .card-title {
    font-size: 1.1rem;
    font-weight: 600;
    color: #333;
    margin-bottom: 1rem;
    line-height: 1.4;
  }

  .blog a {
    text-decoration: none;
    color: #e91e63;
    font-weight: 600;
    font-size: 0.9rem;
    transition: color 0.3s ease;
  }

  .blog a:hover {
    color: #c2185b;
  }

  .blog .card-footer {
    font-size: 0.8rem;
    text-align: left;
    padding: 0.8rem 1.2rem;
  }


  @media (max-width: 991px) {
    .blog h2 {
      font-size: 1.8rem;
    }

    .blog .card img {
      height: 200px;
    }
  }

  /* Mobiles */
  @media (max-width: 576px) {
    .blog h2 {
      font-size: 1.5rem;
    }

    .blog .card {
      margin-bottom: 1rem;
    }

    .blog .card img {
      height: 180px;
    }

    .blog .card-title {
      font-size: 1rem;
    }
  }
</style>