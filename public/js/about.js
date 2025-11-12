gsap.registerPlugin(ScrollTrigger);
// Titres initialisés hors de l'écran et se centrent
gsap.set(".line-1", { xPercent: -60 });
gsap.set(".line-2", { xPercent: 60 });
gsap.set(".line-3", { xPercent: -60 });
gsap.to(".line-1", {
  xPercent: 0,
  ease: "none",
  scrollTrigger: {
    trigger: ".hero",
    start: "top bottom",
    end: "+=1000",
    scrub: true,
  },
});
gsap.to(".line-2", {
  xPercent: 0,
  ease: "none",
  scrollTrigger: {
    trigger: ".hero",
    start: "top bottom",
    end: "+=1000",
    scrub: true,
  },
});
gsap.to(".line-3", {
  xPercent: 0,
  ease: "none",
  scrollTrigger: {
    trigger: ".hero",
    start: "top bottom",
    end: "+=1000",
    scrub: true,
  },
});

// Toggles projets
const rows = document.querySelectorAll(".project-row");
rows.forEach((row) => {
  row.addEventListener("click", () => {
    const id = row.getAttribute("data-target");
    const panel = document.getElementById(id);
    const isOpen = panel.classList.contains("open");
    // Fermer les autres
    document.querySelectorAll(".project-content.open").forEach((p) => {
      p.classList.remove("open");
      gsap.to(p, {
        maxHeight: 0,
        opacity: 0,
        duration: 0.4,
        ease: "power2.inOut",
      });
    });
    document
      .querySelectorAll(".project-row.open")
      .forEach((r) => r.classList.remove("open"));
    // Ouvrir celui-ci
    if (!isOpen) {
      row.classList.add("open");
      panel.classList.add("open");
      const h = panel.scrollHeight || 600;
      gsap.to(panel, {
        maxHeight: h,
        opacity: 1,
        duration: 0.6,
        ease: "power2.inOut",
      });
    }
  });
});
