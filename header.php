<!DOCTYPE html>
<html lang="en-US">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <base href="/">
  <?php
  $pageTitle = $pageTitle ?? "Goodline Photography";
  $pageDescription = $pageDescription ?? "Professional photography services in Madurai by Goodline Photography.";
  $pageURL = $pageURL ?? "https://www.goodlinephotography.com/";

  $pageImage = "https://www.goodlinephotography.com/images/HomePage/wedding-photography-in-madurai.jpg";
  ?>
  <title><?php echo htmlspecialchars($pageTitle); ?></title>
  <meta name="description" content="<?php echo htmlspecialchars($pageDescription); ?>">
  <link rel="canonical" href="<?php echo $pageURL; ?>">
  <meta property="og:title" content="<?php echo htmlspecialchars($pageTitle); ?>">
  <meta property="og:description" content="<?php echo htmlspecialchars($pageDescription); ?>">
  <meta property="og:type" content="website">
  <meta property="og:url" content="<?php echo $pageURL; ?>">
  <meta property="og:image" content="<?php echo $pageImage; ?>">
  <meta property="og:site_name" content="Goodline Photography">
  <meta property="og:locale" content="en_IN">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?php echo htmlspecialchars($pageTitle); ?>">
  <meta name="twitter:description" content="<?php echo htmlspecialchars($pageDescription); ?>">
  <meta name="twitter:image" content="<?php echo $pageImage; ?>">
  <meta name="geo.region" content="IN-TN">
  <meta name="geo.placename" content="Madurai">
  <meta name="geo.position" content="9.9230;78.1190">
  <meta name="ICBM" content="9.9230, 78.1190">
  <meta name="robots" content="index, follow">
  <meta name="author" content="Goodline Photography">
  <link rel="icon" href="/images/fav-icon.png">
  <meta name="theme-color" content="#000000">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/style.css">
  <!-- Google Analytics -->
  <script async src="https://www.googletagmanager.com/gtag/js?id=G-T5L871TYBZ"></script>
  <script>
    window.dataLayer = window.dataLayer || [];

    function gtag() {
      dataLayer.push(arguments);
    }

    gtag('js', new Date());
    gtag('config', 'G-T5L871TYBZ');
  </script>

</head>
<body>
  <header>
    <nav id="mainNavbar" class="navbar fixed-top">
      <div class="container-fluid">
        <button id="menuToggle" class="navbar-toggler d-lg-none" type="button">
          <span></span>
          <span></span>
          <span></span>
        </button>

        <ul class="navbar-nav left-nav d-none d-lg-flex">

          <li class="nav-item">
            <a class="nav-link" href="/">Home</a>
          </li>

          <li class="nav-item">
            <a class="nav-link" href="/about">About Us</a>
          </li>

          <li class="nav-item dropdown">

            <a class="nav-link dropdown-toggle" href="#">
              Photography
              <i class="fa-solid fa-chevron-down ms-1"></i>
            </a>

            <ul class="dropdown-menu">

              <li>
                <a class="dropdown-item" href="/wedding-photography">
                  Wedding Photography
                </a>
              </li>

              <li>
                <a class="dropdown-item" href="/candid-photography">
                  Candid Photography
                </a>
              </li>

              <li>
                <a class="dropdown-item" href="/baby-photography-in-madurai">
                  Baby Photography
                </a>
              </li>

              <li>
                <a class="dropdown-item" href="/maternity-photography">
                  Maternity Photography
                </a>
              </li>

            </ul>

          </li>

        </ul>

        <a class="navbar-brand" href="/">
          <img src="/images/goodline-logo.png"
            alt="Goodline Photography Logo"
            class="logo-img">
        </a>

        <ul class="navbar-nav right-nav d-none d-lg-flex">

          <li class="nav-item">
            <a class="nav-link" href="/services">
              Services
            </a>
          </li>

          <li class="nav-item">
            <a class="nav-link" href="/blog">
              Blogs
            </a>
          </li>

          <li class="nav-item">
            <a class="nav-link" href="/contact">
              Book Appointments
            </a>
          </li>

        </ul>

      </div>

    </nav>

    <div class="offcanvas-menu" id="offcanvasMenu">

      <span class="offcanvas-close" id="offcanvasClose">
        &times;
      </span>

      <a href="/" class="nav-link">Home</a>

      <a href="/about" class="nav-link">About Us</a>

      <div class="mobile-dropdown">

        <a class="nav-link" href="#">
          Photography
          <i class="fa-solid fa-chevron-down ms-1"></i>
        </a>

        <div class="submenu">

          <a class="dropdown-item" href="/wedding-photography">
            Wedding Photography
          </a>

          <a class="dropdown-item" href="/candid-photography">
            Candid Photography
          </a>

          <a class="dropdown-item" href="/baby-photography-in-madurai">
            Baby Photography
          </a>

          <a class="dropdown-item" href="/maternity-photography">
            Maternity Photography
          </a>

        </div>

      </div>

      <a href="/services" class="nav-link">Services</a>

      <a href="/blog" class="nav-link">Blogs</a>

      <a href="/contact" class="nav-link">Book Appointments</a>

    </div>

    <div class="menu-overlay" id="menuOverlay"></div>

  </header>

  <a href="tel:+919150056656" class="call-button">
    <i class="fa-solid fa-phone" style="color:white;font-size:22px;"></i>
  </a>
  <a href="https://wa.me/919150056656"
    target="_blank"
    class="whatsapp-button">

    <i class="fa-brands fa-whatsapp"></i>

  </a>

  <!-- JS SCRIPTS -->

  <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <script defer src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

  <script defer src="/script.js"></script>

  <script>
    const menuToggle =
      document.getElementById('menuToggle');

    const offcanvasMenu =
      document.getElementById('offcanvasMenu');

    const menuOverlay =
      document.getElementById('menuOverlay');

    const offcanvasClose =
      document.getElementById('offcanvasClose');

    menuToggle.addEventListener(
      'click',
      () => {
        offcanvasMenu.classList.add('active');
        menuOverlay.classList.add('active');
        menuToggle.classList.add('active');
      }
    );

    offcanvasClose.addEventListener(
      'click',
      closeMenu
    );

    menuOverlay.addEventListener(
      'click',
      closeMenu
    );

    function closeMenu() {
      offcanvasMenu.classList.remove('active');
      menuOverlay.classList.remove('active');
      menuToggle.classList.remove('active');
    }

    document.querySelectorAll(
      '.mobile-dropdown > a'
    ).forEach(link => {

      link.addEventListener(
        'click',
        e => {

          e.preventDefault();

          const submenu =
            link.nextElementSibling;

          submenu.classList.toggle('active');

          link.querySelector('i')
            .classList.toggle('rotate');

        }
      );

    });

    document.querySelectorAll(
      '.nav-item.dropdown'
    ).forEach(item => {

      item.addEventListener(
        'mouseenter',
        () => {

          item.classList.add('show');

          const menu =
            item.querySelector('.dropdown-menu');

          if (menu)
            menu.classList.add('show');

        }
      );

      item.addEventListener(
        'mouseleave',
        () => {

          item.classList.remove('show');

          const menu =
            item.querySelector('.dropdown-menu');

          if (menu)
            menu.classList.remove('show');

        }
      );

    });
  </script>

</body>

</html>