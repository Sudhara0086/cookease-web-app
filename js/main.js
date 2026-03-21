/*
   CookEase — main.js  (runs on all pages)
   JS Features: Smooth Scrolling, Navbar scroll,
   Scroll Reveal (IntersectionObserver),
   Animated Counters, Scroll-to-top button,
   Event Handling (hover effects, active nav)
*/

document.addEventListener('DOMContentLoaded', () => {

  /* 1. Navbar: add .scrolled class on scroll */
  const navbar = document.querySelector('.ce-navbar');
  if (navbar) {
    window.addEventListener('scroll', () => {
      navbar.classList.toggle('scrolled', window.scrollY > 30);
    });
  }

  /* 2. Smooth Scrolling for anchor links */
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
      const target = document.querySelector(this.getAttribute('href'));
      if (target) {
        e.preventDefault();
        const offset = 80; // navbar height
        const top = target.getBoundingClientRect().top + window.scrollY - offset;
        window.scrollTo({ top, behavior: 'smooth' });

        // Close mobile menu if open
        const navbarCollapse = document.querySelector('.navbar-collapse');
        if (navbarCollapse && navbarCollapse.classList.contains('show')) {
          const toggler = document.querySelector('.navbar-toggler');
          if (toggler) toggler.click();
        }
      }
    });
  });

  /* 3. Active nav link highlight */
  const currentPage = window.location.pathname.split('/').pop() || 'index.html';
  document.querySelectorAll('.ce-navbar .nav-link').forEach(link => {
    const href = link.getAttribute('href');
    if (href && href.includes(currentPage)) {
      link.classList.add('active');
    }
    // handle index.html & empty
    if ((currentPage === 'index.html' || currentPage === '') && href === 'index.html') {
      link.classList.add('active');
    }
  });

  /* 4. Scroll Reveal via IntersectionObserver */
  const revealEls = document.querySelectorAll('.reveal');
  if (revealEls.length > 0) {
    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
    revealEls.forEach(el => observer.observe(el));
  }

  /* 5. Animated Counter (hero stats) */
  const counters = document.querySelectorAll('.stat-number[data-target]');
  if (counters.length > 0) {
    const countObserver = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          animateCounter(entry.target);
          countObserver.unobserve(entry.target);
        }
      });
    }, { threshold: 0.5 });
    counters.forEach(c => countObserver.observe(c));
  }

  function animateCounter(el) {
    const target   = parseInt(el.dataset.target, 10);
    const suffix   = el.dataset.suffix || '';
    const duration = 1800;
    const step     = 16;
    const increment = target / (duration / step);
    let current = 0;
    const timer = setInterval(() => {
      current += increment;
      if (current >= target) {
        el.textContent = target + suffix;
        clearInterval(timer);
      } else {
        el.textContent = Math.floor(current) + suffix;
      }
    }, step);
  }

  /* 6. Scroll-to-top button */
  const scrollBtn = document.getElementById('scrollTopBtn');
  if (scrollBtn) {
    window.addEventListener('scroll', () => {
      scrollBtn.classList.toggle('show', window.scrollY > 400);
    });
    scrollBtn.addEventListener('click', () => {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }

  /* 7. Card hover: lift effect (extra event handling) */
  document.querySelectorAll('.ce-card').forEach(card => {
    card.addEventListener('mouseenter', function () {
      this.style.cursor = 'pointer';
    });
  });

  /* 8. Category pills on Home page */
  const homePills = document.querySelectorAll('.cat-pill[data-filter]');
  if (homePills.length > 0) {
    homePills.forEach(pill => {
      pill.addEventListener('click', function () {
        homePills.forEach(p => p.classList.remove('active'));
        this.classList.add('active');
        filterHomeCards(this.dataset.filter);
      });
    });
  }

  function filterHomeCards(filter) {
    const cards = document.querySelectorAll('.home-recipe-card');
    cards.forEach(card => {
      const category = card.dataset.category;
      const show = filter === 'all' || category === filter;
      card.closest('.col').style.display = show ? '' : 'none';
    });
  }

});
