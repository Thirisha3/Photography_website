<?php
$pageTitle = "Baby Photography in Madurai | Goodline Photography";
$pageDescription = "Baby photography in Madurai with safe and creative newborn photoshoots to capture precious moments.";
$pageURL = "https://www.goodlinephotography.com/baby-photography-in-madurai";

include 'header.php';
?>

<section class="about-banner" style="background: url('images/HomePage/baby-shoot=04.jpg') center/cover no-repeat;">
  <div class="container text-center text-white">
    <h1 class="about-title visually-hidden">baby Photography in madurai</h1>
  </div>
</section>
<section class="wedding-gallery">
  <div class="container">
    <div class="masonry-grid">

      <img src="images/baby/angel.jpg" alt="Bride and groom wedding portrait" loading="lazy">
      <img src="images/baby/murugan-theme-shoot.jpg" alt="Murugan theme baby photography in Madurai" loading="lazy">
      <img src="images/baby/baby-photography.jpg" alt="Creative baby photography in Madurai" loading="lazy">
      <img src="images/baby/cute-baby-moments.jpg" alt="Cute baby moments photography in Madurai" loading="lazy">
      <img src="images/baby/summer-theme-shoot.jpg" alt="Summer theme baby shoot in Madurai" loading="lazy">
      <img src="images/baby/baby-theme-madurai.jpg" alt="Baby theme photography in Madurai" loading="lazy">
      <img src="images/baby/beach-theme-baby-shoot.jpg" alt="Beach theme baby shoot in Madurai" loading="lazy">
      <img src="images/baby/honey-bee.jpg" alt="Honey bee theme baby photography in Madurai" loading="lazy">
      <img src="images/baby/jungle-shoot.jpg" alt="Jungle theme baby shoot in Madurai" loading="lazy">
      <img src="images/baby/sunflower-theme.jpg" alt="Sunflower theme baby photography in Madurai" loading="lazy">
      <img src="images/baby/beach-sand.jpg" alt="Beach sand baby photography in Madurai" loading="lazy">
      <img src="images/baby/sun-baby-shoot.jpg" alt="Sun themed baby shoot in Madurai" loading="lazy">
      <img src="images/baby/baby-theme-shoot.jpg" alt="Baby theme shoot in Madurai" loading="lazy">
      <img src="images/baby/festival-decoration.jpg" alt="Festival decoration baby shoot in Madurai" loading="lazy">
      <img src="images/baby/bday-shoot.jpg" alt="Birthday baby shoot in Madurai" loading="lazy">
      <img src="images/baby/baby-boss.jpg" alt="Baby boss themed photography in Madurai" loading="lazy">
      <img src="images/baby/frst-birthday-shoot.jpg" alt="First birthday baby photography in Madurai" loading="lazy">
      <img src="images/baby/baby-photography-madurai.jpg" alt="Baby photography in Madurai" loading="lazy">
      <img src="images/baby/teddy-bear.jpg" alt="Teddy bear themed baby photography in Madurai" loading="lazy">
      <img src="images/baby/cute-girl.jpg" alt="Cute baby girl photography in Madurai" loading="lazy">
      <img src="images/baby/mithun.jpg" alt="Mithun baby shoot in Madurai" loading="lazy">
      <img src="images/baby/school-baby-theme.jpg" alt="School theme baby photography in Madurai" loading="lazy">
      <img src="images/baby/cute-honey-bee.jpg" alt="Cute honey bee baby photography in Madurai" loading="lazy">
      <img src="images/baby/peacock.jpg" alt="Peacock theme baby photography in Madurai" loading="lazy">
      <img src="images/baby/pink-beach-theme.jpg" alt="Pink beach theme baby shoot in Madurai" loading="lazy">
      <img src="images/baby/baby-swing.jpg" alt="Baby swing photography in Madurai" loading="lazy">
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
    padding: 100px 8%;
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

  .wedding-gallery {
    padding: 40px 0;
  }

  .masonry-grid {
    column-count: 3;
    column-gap: 15px;
  }

  .masonry-grid img {
    width: 100%;
    margin-bottom: 15px;
    display: block;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    cursor: pointer;
  }

  .masonry-grid img:hover {
    transform: scale(1.03);
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
  }

  @media (max-width: 1024px) {
    .masonry-grid {
      column-count: 2;
    }
  }

  @media (max-width: 600px) {
    .masonry-grid {
      column-count: 2;
      column-gap: 10px;
    }

    .masonry-grid img {
      margin-bottom: 10px;
    }
  }
</style>