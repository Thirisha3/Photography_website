
document.addEventListener("DOMContentLoaded", () => {
  const navbar = document.getElementById("mainNavbar");
  const bookBtn = document.querySelector(".book-session-btn"); 

  const handleScroll = () => {
    if (window.scrollY > 50) {
      navbar?.classList.add("scrolled");
    } else {
      navbar?.classList.remove("scrolled");
    }
  };
  handleScroll();
  window.addEventListener("scroll", handleScroll, { passive: true });
  const myCarousel = document.getElementById("mainCarousel");
  if (myCarousel) {
    new bootstrap.Carousel(myCarousel, {
      interval: 3000,
      ride: "carousel",
      wrap: true,
      pause: false,
    });
  }

  if (document.querySelector(".mySwiper")) {
    new Swiper(".mySwiper", {
      effect: "coverflow",
      grabCursor: true,
      centeredSlides: true,
      slidesPerView: "auto",
      loop: true,
      coverflowEffect: {
        rotate: 0,
        stretch: 0,
        depth: 200,
        modifier: 2,
        slideShadows: true,
      },
      pagination: { el: ".swiper-pagination", clickable: true },
      navigation: { nextEl: ".swiper-button-next", prevEl: ".swiper-button-prev" },
    });
  }

  if (document.querySelector(".testimonialSwiper")) {
    new Swiper(".testimonialSwiper", {
      slidesPerView: 3,
      spaceBetween: 10,
      loop: true,
      autoplay: { delay: 3000, disableOnInteraction: false },
      pagination: { el: ".swiper-pagination", clickable: true },
      breakpoints: {
        0: { slidesPerView: 1, spaceBetween: 15 },
        768: { slidesPerView: 2, spaceBetween: 20 },
        992: { slidesPerView: 3, spaceBetween: 20 },
      },
    });
  }

 
  if (bookBtn) {
    bookBtn.addEventListener("click", (e) => {
      e.preventDefault();

      const name = encodeURIComponent(document.getElementById("name")?.value || "");
      const place = encodeURIComponent(document.getElementById("place")?.value || "");
      const date = encodeURIComponent(document.getElementById("date")?.value || "");
      const phone = encodeURIComponent(document.getElementById("phone")?.value || "");
      const mail = encodeURIComponent(document.getElementById("mail")?.value || "");
      const message = encodeURIComponent(document.getElementById("message")?.value || "");

      const waLink = `https://wa.me/+919150056656?text=Hi%20Goodline%20Photography,%0AName:%20${name}%0APlace:%20${place}%0ADate:%20${date}%0APhone:%20${phone}%0AMail:%20${mail}%0AMessage:%20${message}`;

      window.open(waLink, "_blank");
    });
  }
});
document.addEventListener("DOMContentLoaded", function () {
  const animateSections = document.querySelectorAll(".hero-banner, .service-block");

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      const fadeElements = entry.target.querySelectorAll(".fade-in-left, .fade-in-right");

      if (entry.isIntersecting) {
        fadeElements.forEach((el, index) => {
          el.style.transitionDelay = `${index * 0.3}s`;
          el.classList.add("show");
        });
      } else {
        fadeElements.forEach(el => {
          el.classList.remove("show");
        });
      }
    });
  }, { threshold: 0.1 });

  animateSections.forEach(section => {
    observer.observe(section);
  });
});

document.addEventListener("DOMContentLoaded", function () {

  const elements = document.querySelectorAll(".fade-up");

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add("show");
        observer.unobserve(entry.target); // Prevents re-trigger & flicker
      }
    });
  }, {
    threshold: 0.2
  });

  elements.forEach(el => observer.observe(el));

});










