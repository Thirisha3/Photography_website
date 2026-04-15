<?php
$pageTitle = "Maternity Photography in Madurai | Goodline Photography";
$pageDescription = "Maternity photography in Madurai capturing your pregnancy journey with elegant photoshoots.";
$pageURL = "https://www.goodlinephotography.com/maternity-photography";

include 'header.php';
?>

<section class="about-banner" style="background: url('images/HomePage/maternity2.jpg') center/cover no-repeat;">
  <div class="container text-center text-white">
    <h1 class="about-title visually-hidden">maternity Photography in madurai</h1>
  </div>
</section>
<section class="maternity-gallery">
  <div class="container">
    <div class="grid">
      <img src="images/HomePage/maternity-1.jpg" alt="Bride and groom wedding portrait" loading="lazy">
      <img src="images/HomePage/maternity-photography-in-madurai.jpg" alt="Candid engagement moment" loading="lazy">
      <img src="images/HomePage/maternity2.jpg" alt="Bride posing with bold look" loading="lazy">
      <img src="images/HomePage/maternity3.jpg" alt="Bride getting ready for ceremony" loading="lazy">

    </div>
  </div>
</section>

<?php include 'footer.php'; ?>
<style>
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

  .maternity-gallery {
    column-count: 2;
    column-gap: 15px;
    padding: 20px 100px;
    box-sizing: border-box;
  }

  .maternity-gallery img {
    width: 100%;
    height: auto;
    display: block;
    margin-bottom: 15px;
    border-radius: 5px;
    break-inside: avoid;
  }

  @media (max-width: 768px) {
    .maternity-gallery {
      column-count: 2;
      column-gap: 10px;
      padding: 10px 15px;
    }
  }
</style>