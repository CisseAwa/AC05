/* =========================================
   PORTFOLIO — script.js
   ========================================= */

document.addEventListener('DOMContentLoaded', () => {

  /* -------------------------
     1. CUSTOM CURSOR
  ------------------------- */
  const cursor    = document.getElementById('cursor');
  const cursorDot = document.getElementById('cursorDot');

  let mouseX = 0, mouseY = 0;
  let curX   = 0, curY   = 0;

  window.addEventListener('mousemove', (e) => {
    mouseX = e.clientX;
    mouseY = e.clientY;
    cursorDot.style.left = mouseX + 'px';
    cursorDot.style.top  = mouseY + 'px';
  });

  // Smooth follow for the ring cursor
  function animateCursor() {
    curX += (mouseX - curX) * 0.12;
    curY += (mouseY - curY) * 0.12;
    cursor.style.left = curX + 'px';
    cursor.style.top  = curY + 'px';
    requestAnimationFrame(animateCursor);
  }
  animateCursor();

  // Scale on hoverable elements
  const hoverables = document.querySelectorAll('a, button, .project, .social-link');
  hoverables.forEach(el => {
    el.addEventListener('mouseenter', () => cursor.classList.add('hover'));
    el.addEventListener('mouseleave', () => cursor.classList.remove('hover'));
  });


  /* -------------------------
     2. NAV SCROLL STATE
  ------------------------- */
  const nav = document.getElementById('nav');

  window.addEventListener('scroll', () => {
    nav.classList.toggle('scrolled', window.scrollY > 40);
  }, { passive: true });


  /* -------------------------
     3. MOBILE MENU
  ------------------------- */
  const navMenu  = document.getElementById('navMenu');
  const navLinks = document.querySelector('.nav-links');
  let menuOpen   = false;

  navMenu.addEventListener('click', () => {
    menuOpen = !menuOpen;
    navLinks.style.display = menuOpen ? 'flex' : '';

    if (menuOpen) {
      navLinks.style.cssText = `
        display: flex;
        flex-direction: column;
        position: fixed;
        top: 72px;
        left: 0; right: 0;
        background: rgba(10,10,10,0.97);
        backdrop-filter: blur(16px);
        padding: 32px 24px 48px;
        gap: 24px;
        border-bottom: 1px solid rgba(240,236,228,0.08);
        z-index: 99;
      `;
    } else {
      navLinks.removeAttribute('style');
    }

    // Animate hamburger → X
    const spans = navMenu.querySelectorAll('span');
    if (menuOpen) {
      spans[0].style.cssText = 'transform: rotate(45deg) translate(4px, 4px)';
      spans[1].style.cssText = 'transform: rotate(-45deg) translate(4px, -4px)';
    } else {
      spans[0].style.cssText = '';
      spans[1].style.cssText = '';
    }
  });

  // Close menu on link click
  document.querySelectorAll('.nav-links a').forEach(link => {
    link.addEventListener('click', () => {
      if (menuOpen) navMenu.click();
    });
  });


  /* -------------------------
     4. REVEAL ON SCROLL
  ------------------------- */
  const revealEls = document.querySelectorAll('.reveal');

  const revealObserver = new IntersectionObserver((entries) => {
    entries.forEach((entry, i) => {
      if (entry.isIntersecting) {
        // Stagger sibling reveals
        const siblings = [...entry.target.parentElement.querySelectorAll('.reveal:not(.visible)')];
        const idx      = siblings.indexOf(entry.target);
        setTimeout(() => {
          entry.target.classList.add('visible');
        }, idx * 80);
        revealObserver.unobserve(entry.target);
      }
    });
  }, { threshold: 0.12, rootMargin: '0px 0px -60px 0px' });

  revealEls.forEach(el => revealObserver.observe(el));


  /* -------------------------
     5. ANIMATED COUNTERS
  ------------------------- */
  function animateCounter(el, target, duration = 1800) {
    const start    = performance.now();
    const startVal = 0;

    function update(now) {
      const elapsed  = now - start;
      const progress = Math.min(elapsed / duration, 1);
      // Ease-out
      const eased    = 1 - Math.pow(1 - progress, 3);
      el.textContent = Math.floor(startVal + eased * (target - startVal));
      if (progress < 1) requestAnimationFrame(update);
      else el.textContent = target;
    }
    requestAnimationFrame(update);
  }

  const counterEls = document.querySelectorAll('[data-target]');
  const counterObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        const el     = entry.target;
        const target = parseInt(el.dataset.target, 10);
        animateCounter(el, target);
        counterObserver.unobserve(el);
      }
    });
  }, { threshold: 0.5 });

  counterEls.forEach(el => counterObserver.observe(el));


  /* -------------------------
     6. SKILL BAR ANIMATIONS
  ------------------------- */
  const skillFills = document.querySelectorAll('.skill-fill');

  const skillObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        const fills = entry.target.querySelectorAll('.skill-fill');
        fills.forEach((fill, i) => {
          setTimeout(() => {
            fill.style.width = fill.dataset.width + '%';
          }, i * 120);
        });
        skillObserver.unobserve(entry.target);
      }
    });
  }, { threshold: 0.3 });

  document.querySelectorAll('.skill-group').forEach(group => {
    skillObserver.observe(group);
  });


  /* -------------------------
     7. CONTACT FORM
  ------------------------- */
  const form        = document.getElementById('contactForm');
  const formSuccess = document.getElementById('formSuccess');

  if (form) {
    form.addEventListener('submit', (e) => {
      e.preventDefault();

      const btnText    = form.querySelector('.btn-text');
      const btnLoading = form.querySelector('.btn-loading');
      const submitBtn  = form.querySelector('[type="submit"]');

      // Basic validation
      const name    = form.name.value.trim();
      const email   = form.email.value.trim();
      const message = form.message.value.trim();

      if (!name || !email || !message) {
        shakeField(!name ? form.name : !email ? form.email : form.message);
        return;
      }

      if (!isValidEmail(email)) {
        shakeField(form.email);
        return;
      }

      // Show loading
      btnText.hidden    = true;
      btnLoading.hidden = false;
      submitBtn.disabled = true;

      // Simulate sending (replace with real fetch/API call)
      setTimeout(() => {
        btnText.hidden    = false;
        btnLoading.hidden = true;
        submitBtn.disabled = false;
        formSuccess.hidden = false;
        form.reset();

        setTimeout(() => {
          formSuccess.hidden = true;
        }, 5000);
      }, 1800);
    });
  }

  function isValidEmail(email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
  }

  function shakeField(el) {
    el.style.borderColor = '#e05c5c';
    el.style.animation = 'none';
    requestAnimationFrame(() => {
      el.style.animation = 'shake 0.4s ease';
    });
    el.addEventListener('animationend', () => {
      el.style.borderColor = '';
    }, { once: true });
  }

  // Inject shake keyframes
  const style = document.createElement('style');
  style.textContent = `
    @keyframes shake {
      0%, 100% { transform: translateX(0); }
      20% { transform: translateX(-6px); }
      40% { transform: translateX(6px); }
      60% { transform: translateX(-4px); }
      80% { transform: translateX(4px); }
    }
  `;
  document.head.appendChild(style);


  /* -------------------------
     8. SMOOTH ACTIVE NAV
  ------------------------- */
  const sections  = document.querySelectorAll('section[id]');
  const navAnchors = document.querySelectorAll('.nav-links a');

  const sectionObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        const id = entry.target.getAttribute('id');
        navAnchors.forEach(a => {
          a.classList.toggle('active', a.getAttribute('href') === '#' + id);
        });
      }
    });
  }, { threshold: 0.4 });

  sections.forEach(s => sectionObserver.observe(s));

  // Add active style dynamically
  const activeStyle = document.createElement('style');
  activeStyle.textContent = `.nav-links a.active { color: var(--accent); }`;
  document.head.appendChild(activeStyle);


  /* -------------------------
     9. PROJECT HOVER TILT
  ------------------------- */
  document.querySelectorAll('.project').forEach(proj => {
    proj.addEventListener('mousemove', (e) => {
      const rect   = proj.getBoundingClientRect();
      const x      = (e.clientX - rect.left) / rect.width  - 0.5;
      const y      = (e.clientY - rect.top)  / rect.height - 0.5;
      const visual = proj.querySelector('.project-visual');
      if (visual) {
        visual.style.transform = `perspective(800px) rotateY(${x * 4}deg) rotateX(${-y * 4}deg)`;
      }
    });

    proj.addEventListener('mouseleave', () => {
      const visual = proj.querySelector('.project-visual');
      if (visual) {
        visual.style.transform = 'perspective(800px) rotateY(0deg) rotateX(0deg)';
        visual.style.transition = 'transform 0.6s cubic-bezier(0.16,1,0.3,1)';
      }
    });

    proj.addEventListener('mouseenter', () => {
      const visual = proj.querySelector('.project-visual');
      if (visual) visual.style.transition = 'transform 0.1s linear';
    });
  });


  /* -------------------------
     10. HERO PARALLAX
  ------------------------- */
  const heroBg = document.querySelector('.hero-bg');
  window.addEventListener('scroll', () => {
    if (!heroBg) return;
    const scrollY = window.scrollY;
    heroBg.style.transform = `translateY(${scrollY * 0.3}px)`;
  }, { passive: true });

});