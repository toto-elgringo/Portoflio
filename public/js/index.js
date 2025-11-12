
/* INDEX SECTIONS ANIMS */
const sections = document.querySelectorAll(".section");
let current = 0,
  isAnimating = false;
const brand = document.querySelector(".brand");
const infoBtn = document.querySelector(".info");
function updateNavColors(_) { /* disabled: keep navbar white/black */ return; }
function animateTexts(s, incoming = true) {
  const line = s?.querySelector(".label-line");
  if (!line) return;
  if (incoming) {
    gsap.fromTo(
      line,
      { opacity: 0, y: 18 },
      { opacity: 1, y: 0, duration: 0.75, ease: "power3.out" }
    );
  } else {
    gsap.to(line, { opacity: 0, y: -12, duration: 0.45, ease: "power2.in" });
  }
}
function animateImage(s, incoming = true, dir = 1) {
  const m = s?.querySelector(".mask");
  const img = s?.querySelector(".bg");
  if (!m || !img) return;
  if (incoming) {
    gsap.set(m, {
      clipPath: dir > 0 ? "inset(100% 0% 0% 0%)" : "inset(0% 0% 100% 0%)",
    });
    gsap.set(img, { yPercent: 18 * dir, scale: 1.12 });
    gsap.to(m, {
      clipPath: "inset(0% 0% 0% 0%)",
      duration: 1.05,
      ease: "power4.inOut",
    });
    gsap.to(img, {
      yPercent: 0,
      scale: 1.0,
      duration: 1.1,
      ease: "power3.out",
    });
  } else {
    gsap.to(m, {
      clipPath: dir > 0 ? "inset(0% 0% 100% 0%)" : "inset(100% 0% 0% 0%)",
      duration: 1.05,
      ease: "power4.inOut",
    });
    gsap.to(img, {
      yPercent: -10 * dir,
      scale: 1.06,
      duration: 1.0,
      ease: "power3.in",
    });
  }
}
function transitionTo(n, dir = 1) {
  if (isAnimating || !sections.length) return;
  isAnimating = true;
  const from = sections[current];
  const to = sections[n];
  gsap.set(to, {
    opacity: 1,
    visibility: "visible",
    zIndex: 3,
    yPercent: 100 * dir,
  });
  animateTexts(from, false);
  animateImage(from, false, dir);
  const tl = gsap.timeline({
    defaults: { ease: "power4.inOut" },
    onComplete() {
      gsap.set(from, {
        opacity: 0,
        visibility: "hidden",
        yPercent: 0,
        zIndex: 1,
      });
      current = n;
      updateNavColors(to);
      isAnimating = false;
    },
  });
  tl.to(from, { yPercent: -100 * dir, duration: 1.05 }, 0);
  tl.to(to, { yPercent: 0, duration: 1.05 }, 0);
  animateTexts(to, true);
  animateImage(to, true, dir);
}
function nextSection(d) {
  let i = current + d;
  if (i < 0) i = sections.length - 1;
  if (i >= sections.length) i = 0;
  transitionTo(i, d);
}
if (sections.length) {
  gsap.set(sections[0], { opacity: 1, visibility: "visible" });
  updateNavColors(sections[0]);
  animateTexts(sections[0], true);
  animateImage(sections[0], true, 1);
}
window.addEventListener(
  "wheel",
  (e) => {
    if (e.deltaY > 40) nextSection(1);
    else if (e.deltaY < -40) nextSection(-1);
  },
  { passive: true }
);
window.addEventListener("keydown", (e) => {
  if (e.key === "ArrowDown") nextSection(1);
  else if (e.key === "ArrowUp") nextSection(-1);
});



// === Project Drawer logic ===
(function(){
  const drawer = document.getElementById('projectDrawer');
  const backdrop = document.getElementById('projectDrawerBackdrop');
  const closeBtn = document.getElementById('closeProjectDrawer');
  const titleEl = document.getElementById('projectDrawerTitle');
  const descEl  = document.getElementById('projectDrawerDesc');
  const imgEl   = document.getElementById('projectDrawerImage');
  const linkEl  = document.getElementById('projectDrawerLink');
const timeEl  = document.getElementById('projectDrawerTime');
const stacksEl= document.getElementById('projectDrawerStacks');
const skillsEl= document.getElementById('projectDrawerSkills');
const videoEl = document.getElementById('projectDrawerVideo');

  if (!drawer || !backdrop) return;

  function openDrawer(data){
    titleEl.textContent = data.title || 'Projet';
    descEl.textContent  = data.desc  || '';
    timeEl.textContent = data.duration ? `⏱️ ${data.duration}` : '';
    stacksEl.innerHTML = (data.stacks && data.stacks.length) ? data.stacks.map(s=>`<span class="tag">${s}</span>`).join(' ') : '';
    skillsEl.innerHTML = (data.skills && data.skills.length) ? data.skills.map(s=>`<span class="tag tag-soft">${s}</span>`).join(' ') : '';
    if (videoEl && data.video) { videoEl.src = data.video; videoEl.style.display='block'; } else if (videoEl) { videoEl.removeAttribute('src'); videoEl.style.display='none'; }
    if (imgEl && data.image) { imgEl.src = data.image; imgEl.style.display = ''; }
    else if (imgEl) { imgEl.src=''; imgEl.style.display='none'; }
    if (data.link) { linkEl.href = data.link; linkEl.style.display='inline-block'; }
    else { linkEl.href = '#'; linkEl.style.display='none'; }

    drawer.setAttribute('aria-hidden', 'false');
    backdrop.setAttribute('aria-hidden', 'false');
    backdrop.classList.add('open');

    if (window.gsap){
      gsap.set(drawer, { x: '-100%' });
      gsap.to(drawer, { x: '0%', duration: 0.55, ease: 'power4.out', onStart:()=>drawer.classList.add('open') });
    } else {
      drawer.classList.add('open');
    }
    document.body.style.overflow='hidden';
  }

  function closeDrawer(){
    if (window.gsap){
      gsap.to(drawer, {
        x: '-100%', duration: 0.45, ease: 'power4.inOut',
        onComplete: ()=>{
          drawer.classList.remove('open');
          backdrop.classList.remove('open');
          drawer.setAttribute('aria-hidden', 'true');
          backdrop.setAttribute('aria-hidden', 'true');
          document.body.style.overflow='';
        }
      });
    } else {
      drawer.classList.remove('open');
      backdrop.classList.remove('open');
      drawer.setAttribute('aria-hidden', 'true');
      backdrop.setAttribute('aria-hidden', 'true');
      document.body.style.overflow='';
    }
  }

  // Close handlers
  backdrop && backdrop.addEventListener('click', closeDrawer);
  closeBtn && closeBtn.addEventListener('click', closeDrawer);
  document.addEventListener('keydown', (e)=>{
    if(e.key === 'Escape'){ closeDrawer(); }
  });

  // Bind click on big images within sections
  document.querySelectorAll('.section').forEach(section=>{
    const title = section.dataset.projectTitle || (section.querySelector('.label-line .label')?.textContent.trim()) || 'Projet';
    const desc  = section.dataset.projectDesc  || '';
    const image = section.dataset.projectImage || (section.querySelector('.col.big img.bg')?.getAttribute('src')) || '';
    const link  = section.dataset.projectLink  || '#';
const duration = section.dataset.projectDuration || '';
const stacks   = (section.dataset.projectStacks||'').split(',').map(s=>s.trim()).filter(Boolean);
const skills   = (section.dataset.projectSkills||'').split(',').map(s=>s.trim()).filter(Boolean);
const video    = section.dataset.projectVideo || '';
section._projectData = { title, desc, image, link, duration, stacks, skills, video };
    const trigger = section.querySelector('.col.big') || section;
    trigger.style.cursor = 'pointer';
    trigger.addEventListener('click', (e)=>{
      if ((e.target.closest('#openNav')) || (e.target.closest('#navOverlay'))) return;
      openDrawer(section._projectData);
    });
  });

  // Expose for debugging
  window._openProjectDrawer = openDrawer;
  window._closeProjectDrawer = closeDrawer;
})();



// === Drawer close button binding (id: projectDrawerClose) ===
(function(){
  const closeBtn = document.getElementById('projectDrawerClose');
  const backdrop = document.getElementById('projectDrawerBackdrop');
  const drawer = document.getElementById('projectDrawer');
  function closeDrawerLocal(){ 
    if(!drawer) return; 
    drawer.setAttribute('aria-hidden','true'); 
    backdrop && backdrop.classList.remove('open'); 
    backdrop && backdrop.setAttribute('aria-hidden','true');
    if(window.gsap){ gsap.to(drawer, { x: '-100%', duration: .25, ease: 'power2.out' }); }
    else { drawer.style.transform = 'translateX(-100%)'; }
  }
  if(closeBtn){ closeBtn.addEventListener('click', closeDrawerLocal); }
})();

// === SWIPE_NAV_SECTIONS (mobile/tablette): vertical swipe to change section ===
(function(){
  const isTouch = (('ontouchstart' in window) || (navigator.maxTouchPoints>0) || (window.matchMedia && window.matchMedia('(pointer: coarse)').matches));
  if (!isTouch) return;
  let startY = 0, endY = 0, active = false;
  const TH = 40; // seuil pixels
  window.addEventListener('touchstart', (e)=>{
    if (!e.touches || !e.touches[0]) return;
    startY = e.touches[0].clientY; endY = startY; active = true;
  }, {passive:true});
  window.addEventListener('touchmove', (e)=>{
    if (!active || !e.touches || !e.touches[0]) return;
    endY = e.touches[0].clientY;
  }, {passive:true});
  window.addEventListener('touchend', ()=>{
    if (!active) return;
    const dy = endY - startY;
    if (Math.abs(dy) > TH) {
      if (dy < 0) { try{ nextSection(1); }catch(_){} }
      else { try{ nextSection(-1); }catch(_){} }
    }
    active = false;
  }, {passive:true});
})();
