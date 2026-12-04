/**
 * Atelier 3D — General UI & Carousel Controller
 */
(function () {
  "use strict";

  const toastEl = document.getElementById("toastNotification");
  let toastTimer;

  window.showAtelierToast = function (msg) {
    if (!toastEl) return;
    toastEl.textContent = msg;
    toastEl.classList.add("show");
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => toastEl.classList.remove("show"), 2600);
  };

  // Auto-Rotating Hero Carousel (Zero Arrows — Clean Line Indicators)
  const sliderSection = document.getElementById("intro-slider");
  const slides = Array.from(document.querySelectorAll(".carousel-slide"));
  const dots = Array.from(document.querySelectorAll(".line-indicator"));

  let currentSlideIdx = 0;
  let sliderTimer = null;
  const intervalMs = sliderSection ? parseInt(sliderSection.dataset.interval || "4800", 10) : 4800;

  function goToSlide(index) {
    if (slides.length === 0) return;
    currentSlideIdx = (index + slides.length) % slides.length;
    slides.forEach((s, i) => s.classList.toggle("active", i === currentSlideIdx));
    dots.forEach((d, i) => d.classList.toggle("active", i === currentSlideIdx));
  }

  function startAutoSlide() {
    if (slides.length <= 1) return;
    if (sliderTimer) clearInterval(sliderTimer);
    sliderTimer = setInterval(() => goToSlide(currentSlideIdx + 1), intervalMs);
  }

  if (slides.length > 0) {
    startAutoSlide();
    dots.forEach((dot) => {
      dot.addEventListener("click", () => {
        goToSlide(parseInt(dot.dataset.slide, 10));
        startAutoSlide();
      });
    });
  }

  // Login Form
  const userLoginForm = document.getElementById("userLoginForm");
  if (userLoginForm) {
    userLoginForm.addEventListener("submit", async (e) => {
      e.preventDefault();
      const fd = new FormData(userLoginForm);
      const res = await fetch("api/auth.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ action: "login", email: fd.get("email"), password: fd.get("password") })
      });
      const data = await res.json();
      if (data.success) location.href = "studio.php";
      else window.showAtelierToast(data.message);
    });
  }

  // Mobile Menu
  const mobileMenuBtn = document.getElementById("mobileMenuBtn");
  const mainNav = document.getElementById("mainNav");
  if (mobileMenuBtn && mainNav) {
    mobileMenuBtn.addEventListener("click", () => mainNav.classList.toggle("open"));
  }
})();
