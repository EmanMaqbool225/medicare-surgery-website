/**
 * MediCare Surgical & Medical Center — Carousel & Appointment Controller
 */
(function () {
  "use strict";

  const isEn = window.APP_LANG === "en";
  const toastEl = document.getElementById("toastNotification");
  let toastTimer;

  function showToast(msg) {
    if (!toastEl) return;
    toastEl.textContent = msg;
    toastEl.classList.add("show");
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => toastEl.classList.remove("show"), 2600);
  }

  // 1. 10-Slide Auto-Rotating Medical Hero Carousel (Zero Arrows)
  const sliderSection = document.getElementById("intro-slider");
  const slides = Array.from(document.querySelectorAll(".carousel-slide"));
  const dots = Array.from(document.querySelectorAll(".line-dot"));

  let currentSlideIdx = 0;
  let sliderTimer = null;
  const intervalMs = sliderSection ? parseInt(sliderSection.dataset.interval || "4500", 10) : 4500;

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

  // 2. Book Medical / Surgical Appointment (appointment.php)
  const bookForm = document.getElementById("bookAppointmentForm");
  if (bookForm) {
    bookForm.addEventListener("submit", async (e) => {
      e.preventDefault();
      const res = await fetch("api/appointments.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
          action: "book",
          patient_name: document.getElementById("aptName").value.trim(),
          patient_phone: document.getElementById("aptPhone").value.trim(),
          department_name: document.getElementById("aptDept").value,
          doctor_name: document.getElementById("aptDoctor").value,
          preferred_date: document.getElementById("aptDate").value,
          preferred_time: document.getElementById("aptTime").value,
          visit_type: document.getElementById("aptVisitType").value,
          notes: document.getElementById("aptNotes").value.trim()
        })
      });
      const data = await res.json();
      if (data.success) {
        document.getElementById("aptRefCode").textContent = data.booking_ref;
        document.getElementById("aptSuccessCard").hidden = false;
        showToast(isEn ? "Appointment confirmed!" : "تم تأكيد حجز موعدك الطبي!");
      } else {
        showToast(data.message || "Error");
      }
    });
  }

  // 3. Login Form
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
      if (data.success) location.href = "my-appointments.php";
      else showToast(data.message);
    });
  }

  // Mobile Menu
  const mobileMenuBtn = document.getElementById("mobileMenuBtn");
  const mainNav = document.getElementById("mainNav");
  if (mobileMenuBtn && mainNav) {
    mobileMenuBtn.addEventListener("click", () => mainNav.classList.toggle("open"));
  }
})();
