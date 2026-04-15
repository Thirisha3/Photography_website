<?php
$pageTitle = "Services | Goodline Photography";
$pageDescription = "We offering professional photography services for weddings, baby shoots and events.";
$pageURL = "https://www.goodlinephotography.com/services";

include 'header.php';
?>


<section class="about-banner" style="background: url('images/client5/model-girl.jpg') center/cover no-repeat;">
  <div class="container text-center text-white">
    <h1 class="about-title visually-hidden">Photography Services </h1>
  </div>
</section>

<section id="services-list" class="py-5">
  <div class="container">
    <h2 class="section-title text-center mb-5">Our Photography Services</h2>
    <div class="row g-4">
      <div class="col-12 col-md-6">
        <div class="card h-100 shadow-sm border-0">
          <img src="images/wedding/wedding-image.jpg" class="card-img-top" alt="Traditional & Candid Photography in Madurai" loading="lazy">
          <div class="card-body text-center">
            <h4 class="card-title">Traditional &amp; Candid Photography</h4>
            <p class="card-text">
              We use a combination of traditional and natural photography techniques to capture every moment.
              From cherished customs to unplanned smiles, every aspect of your celebration is preserved with elegance and care.
            </p>
          </div>
        </div>
      </div>
      <div class="col-12 col-md-6">
        <div class="card h-100 shadow-sm border-0">
          <img src="images/HomePage/couple-photography.jpg" class="card-img-top" alt="Traditional & Candid Videography in Madurai" loading="lazy">
          <div class="card-body text-center">
            <h4 class="card-title">Traditional &amp; Candid Videography</h4>
            <p class="card-text">
              Relive your special day through our storytelling videography.
              From complete traditional coverage to heartfelt candid moments, we craft cinematic wedding films that capture every emotion of your big day.
            </p>
          </div>
        </div>
      </div>
      <div class="col-12 col-md-6">
        <div class="card h-100 shadow-sm border-0">
          <img src="images/wedding/couple-photography-in-madurai.jpg" class="card-img-top" alt="Drone Shots in Madurai" loading="lazy">
          <div class="card-body text-center">
            <h4 class="card-title">Drone Shots</h4>
            <p class="card-text">
              Add a cinematic touch to your memories with breathtaking aerial views.
              Our drone footage enhances weddings, outdoor shoots, and special events with stunning visuals and grand perspectives.
            </p>
          </div>
        </div>
      </div>
      <div class="col-12 col-md-6">
        <div class="card h-100 shadow-sm border-0">
          <img src="images/client5/smiley-couple.jpg" class="card-img-top" alt="Outdoor Shoots in Madurai" loading="lazy">
          <div class="card-body text-center">
            <h4 class="card-title">Outdoor Shoots</h4>
            <p class="card-text">
              Celebrate love, family, and milestones with natural outdoor photography.
              With perfect lighting, scenic backdrops, and genuine expressions, we create timeless portraits in beautiful surroundings.
            </p>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<section class="py-5">
  <div class="container">
    <h2 class="section-title text-center mb-5">Our Photography Process</h2>
    <div class="row g-4 text-center">

      <div class="col-6 col-md-3">
        <i class="fas fa-comments fa-3x mb-3 text-primary"></i>
        <h5>Consultation</h5>
        <p>We understand your vision and plan your shoot.</p>
      </div>

      <div class="col-6 col-md-3">
        <i class="fas fa-camera fa-3x mb-3 text-primary"></i>
        <h5>Photoshoot</h5>
        <p>Professional session with attention to detail.</p>
      </div>

      <div class="col-6 col-md-3">
        <i class="fas fa-edit fa-3x mb-3 text-primary"></i>
        <h5>Editing</h5>
        <p>Retouching and professional photo enhancement.</p>
      </div>

      <div class="col-6 col-md-3">
        <i class="fas fa-gift fa-3x mb-3 text-primary"></i>
        <h5>Delivery</h5>
        <p>High-quality images delivered to your doorstep or online.</p>
      </div>

    </div>
  </div>
</section>

<section class="py-5 text-center text-white" style="background: url('images/cta-bg.jpg') center/cover no-repeat;">
  <div style="background:linear-gradient(135deg, #a09f9fff, #f7f5f5); padding: 60px 0;">
    <h2>Ready to Capture Your Moments ?</h2>
    <p class="lead mb-4">Book your session today and let us tell your story through our lens.</p>
    <a href="contact.php" class="btn btn-primary btn-lg">Book Now</a>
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
    padding: 100px 8%;
  }

  .container {
    max-width: 1200px;
    margin: 0 auto;
  }

  h2.section-title {
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 28px;
    color: #111;
    margin-bottom: 50px;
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


  .about-banner {
    padding: 210px 0;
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


  .card {
    transition: transform 0.3s, box-shadow 0.3s;
    border-radius: 12px;
    overflow: hidden;
  }

  .card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 25px rgba(0, 0, 0, 0.2);
  }

  .card .card-img-top {
    height: 250px;
    object-fit: cover;
  }


  .row.g-4 {
    margin-top: 20px;
    row-gap: 40px;
  }

  section.py-5.text-white {
    color: #fff;
    position: relative;
  }

  section.py-5.text-white h2 {
    font-size: 32px;
    font-weight: 700;
  }

  section.py-5.text-white .btn-lg {
    font-size: 18px;
    padding: 12px 30px;
    background: #1d1c1c82;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    transition: background 0.3s ease, transform 0.2s;
  }

  section.py-5.text-white .btn-lg:hover,
  section.py-5.text-white .btn-lg:focus {
    background: #1d1c1c82;
    transform: translateY(-2px);
    outline: none;
  }


  i.fas {
    color: #ff9800;
  }

  @media (max-width: 992px) {
    section {
      padding: 80px 6%;
    }

    h2.section-title {
      font-size: 26px;
    }

    .card .card-img-top {
      height: 220px;
    }

    section.py-5.text-white h2 {
      font-size: 28px;
    }
  }

  @media (max-width: 768px) {
    section {
      padding: 60px 5%;
    }

    .about-banner {
      padding: 120px 0;
    }

    h2.section-title {
      font-size: 22px;
    }

    .card .card-img-top {
      height: 200px;
    }

    section.py-5.text-white h2 {
      font-size: 24px;
    }

    .btn-lg {
      font-size: 16px;
      padding: 10px 25px;
    }
  }

  @media (max-width: 480px) {
    h2.section-title {
      font-size: 20px;
    }

    .card .card-img-top {
      height: 180px;
    }

    .btn-lg {
      font-size: 14px;
      padding: 8px 20px;
    }
  }
</style>