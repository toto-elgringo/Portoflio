/* STATE */
let IS_NAV_OPEN = false,
  IS_PAGE_NAVIGATING = false;






  
/* NAV OVERLAY */
const navOverlay = document.getElementById("navOverlay");
const openNavBtn = document.getElementById("openNav");
const closeNavBtn = document.getElementById("closeNav");
function openNav() {
  if (IS_PAGE_NAVIGATING || IS_NAV_OPEN || !navOverlay) return;
  IS_NAV_OPEN = true;
  gsap.set(".nav-links li", { opacity: 0, y: 20 });
  gsap.to(navOverlay, { x: "0%", duration: 0.7, ease: "power4.inOut" });
  gsap.to(".nav-links li", {
    opacity: 1,
    y: 0,
    stagger: 0.12,
    duration: 0.45,
    delay: 0.2,
    ease: "power3.out",
  });
}
function closeNav() {
  if (!IS_NAV_OPEN || !navOverlay) return;
  IS_NAV_OPEN = false;
  gsap.to(".nav-links li", {
    opacity: 0,
    y: 10,
    stagger: -0.08,
    duration: 0.22,
    ease: "power2.in",
  });
  gsap.to(navOverlay, { x: "100%", duration: 0.55, ease: "power4.inOut" });
}
openNavBtn?.addEventListener("click", (e) => {
  e.stopPropagation();
  openNav();
});
closeNavBtn?.addEventListener("click", (e) => {
  e.stopPropagation();
  closeNav();
});
















/* PAGE TRANSITION */
const pageTransition = document.getElementById("pageTransition");
document.querySelectorAll(".navlink").forEach((a) => {
  a.addEventListener("click", (e) => {
    const href = a.getAttribute("href");
    if (!href) return;
    e.preventDefault();
    e.stopPropagation();
    if (IS_PAGE_NAVIGATING) return;
    IS_PAGE_NAVIGATING = true;
    const tl = gsap.timeline({
      defaults: { ease: "power4.inOut" },
      onComplete: () => {
        window.location.href = href;
      },
    });
    tl.add(() => {
      if (navOverlay) gsap.killTweensOf(navOverlay);
    }, 0);
    if (navOverlay) {
      tl.to(
        ".nav-links li",
        {
          opacity: 0,
          y: 10,
          stagger: -0.08,
          duration: 0.18,
          ease: "power2.in",
        },
        0
      );
      tl.to(navOverlay, { x: "100%", duration: 0.45, ease: "power4.in" }, 0.02);
    }
    tl.to(pageTransition, { x: "0%", duration: 0.55, ease: "power4.in" }, 0);
  });
});














/* PAGES ENTER/EXIT */
if (document.body.classList.contains("page")) {
  const wrapper = document.querySelector(".page-wrapper");
  if (wrapper) {
    gsap.set(wrapper, { x: "100%" });
    gsap.to(wrapper, { x: "0%", duration: 0.7, ease: "power4.out" });
  }
  gsap.to(".page-title", {
    opacity: 1,
    y: 0,
    duration: 1,
    ease: "power4.out",
    delay: 0.1,
  });
  gsap.to(".page-text", {
    opacity: 1,
    y: 0,
    duration: 1,
    ease: "power3.out",
    delay: 0.25,
  });
}

// base script placeholder
if (document.body.classList.contains("learning-page")) {
  gsap.registerPlugin(ScrollTrigger);
  gsap.utils.toArray(".timeline-item").forEach((item) => {
    gsap.to(item, {
      opacity: 1,
      y: 0,
      duration: 1,
      ease: "power3.out",
      scrollTrigger: { trigger: item, start: "top 85%" },
    });
  });
}
