// Navigation scroll effect
const nav = document.getElementById('mainNav');
const nav2 = document.getElementById('contactBar');
const nav3 = document.getElementById('desktopMenu');
const logo = document.getElementById('logo_luijendijk');
const logoWit = document.getElementById('logo_luijendijk_wit');
const heroHome = document.getElementById('heroHome');
const menuItems = document.querySelectorAll('.nav-link-hover');

logo.style.display = 'none';
logoWit.style.display = 'block';
if (!heroHome) {
    nav.classList.add('nav-sticky');
    nav.classList.remove('top-4');
    nav2.classList.add('md:block');
    nav3.classList.add('lg:flex');
    logo.style.display = 'block';
    logoWit.style.display = 'none';
  // nav3.classList.add('lg:mt-20');
  // menuItems.forEach(item => item.classList.remove('text-brand-gray-medium'));
  // menuItems.forEach(item => item.classList.add('text-white'));
}
window.addEventListener('scroll', () => {
  if (heroHome) {
    if (window.scrollY > 50) {
      nav.classList.add('nav-sticky');
      nav.classList.remove('top-4');
      nav2.classList.add('md:block');
      nav3.classList.add('lg:flex');
      logo.style.display = 'block';
      logoWit.style.display = 'none';

    } else {
      nav.classList.remove('nav-sticky');
      nav2.classList.remove('md:block');
      nav3.classList.remove('lg:flex');
      nav.classList.add('top-4');
      logo.style.display = 'none';
      logoWit.style.display = 'block';
    }
  } else {
    
  }

});

document.addEventListener('DOMContentLoaded', () => {
  // Hero background slider
  const slides = document.querySelectorAll('#heroSlider .heroSlide');
  if (slides.length) {
    let current = 0;
    setInterval(() => {
      slides[current].classList.remove('opacity-100');
      slides[current].classList.add('opacity-0');
      current = (current + 1) % slides.length;
      slides[current].classList.remove('opacity-0');
      slides[current].classList.add('opacity-100');
    }, 6000);
  }

  // Mobile menu
  const openBtn = document.getElementById('mobileMenuButton');
  const closeBtn = document.getElementById('closeMobileMenuButton');
  const mobileMenu = document.getElementById('mobileMenu');
  if (openBtn && closeBtn && mobileMenu) {
    openBtn.addEventListener('click', () => mobileMenu.classList.add('show'));
    closeBtn.addEventListener('click', () => mobileMenu.classList.remove('show'));
    mobileMenu.addEventListener('click', (e) => {
      if (e.target === mobileMenu) mobileMenu.classList.remove('show');
    });
  }

  // Intersection Observer for animations
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('appear');
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.12 });
  document.querySelectorAll('.observe-me').forEach(el => observer.observe(el));

  // Current year
  const yearSpan = document.getElementById('currentYear');
  if (yearSpan) yearSpan.textContent = new Date().getFullYear();

  // Swiper init (footer logos)
  if (typeof Swiper !== 'undefined') {
    new Swiper('.mySwiper', {
      slidesPerView: 1,
      loop: true,
      autoplay: {
        delay: 3000,
        disableOnInteraction: false,
      },
      speed: 600,
    })

    new Swiper('.reviewSwiper', {
      loop: true,
      centeredSlides: true,
      spaceBetween: 24,
      autoplay: {
        delay: 6000,
        disableOnInteraction: false,
      },
      speed: 700,
      navigation: {
        nextEl: '.reviewSwiper .swiper-button-next',
        prevEl: '.reviewSwiper .swiper-button-prev',
      },
      breakpoints: {
        768: {
          slidesPerView: 1.4,
        },
        1024: {
          slidesPerView: 3,
        },
      },
    })
  }


});

// --- Mobile submenu toggles: accordion (één open tegelijk) ---
document.addEventListener('DOMContentLoaded', () => {
  const mobileMenu = document.getElementById('mobileMenu');
  if (!mobileMenu) return;

  // Init ARIA + verborgen submenus
  mobileMenu.querySelectorAll('.menu-item.has-children').forEach(item => {
    const toggle = item.querySelector(':scope > a');
    const sub = item.querySelector(':scope > .submenu');
    if (toggle && sub) {
      toggle.setAttribute('aria-expanded', 'false');
      sub.setAttribute('hidden', '');
    }
  });

  // Klik op parent: open/dicht en sluit siblings
  mobileMenu.querySelectorAll('.menu-item.has-children > a').forEach(link => {
    link.addEventListener('click', (e) => {
      // Alleen op mobiel “tappen” we; desktop gebruikt hover (CSS)
      if (window.matchMedia('(max-width: 1023.98px)').matches) {
        const parent = link.closest('.menu-item.has-children');
        const submenu = parent?.querySelector(':scope > .submenu');
        if (!submenu) return;

        e.preventDefault();

        // Sluit alle siblings op hetzelfde niveau
        const siblings = Array.from(parent.parentElement.children)
          .filter(li => li !== parent && li.classList?.contains('has-children'));
        siblings.forEach(sib => {
          sib.classList.remove('open');
          const sibLink = sib.querySelector(':scope > a');
          const sibSub = sib.querySelector(':scope > .submenu');
          if (sibLink) sibLink.setAttribute('aria-expanded', 'false');
          if (sibSub) sibSub.setAttribute('hidden', '');
        });

        // Toggle huidige
        const willOpen = !parent.classList.contains('open');
        parent.classList.toggle('open', willOpen);
        link.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
        if (willOpen) submenu.removeAttribute('hidden'); else submenu.setAttribute('hidden', '');
      }
    });
  });

  // Als je van mobiel naar desktop resized, reset 'hidden' zodat hover werkt
  const mql = window.matchMedia('(min-width: 1024px)');
  const resetForDesktop = () => {
    if (mql.matches) {
      mobileMenu.querySelectorAll('.menu-item.has-children').forEach(item => {
        item.classList.remove('open');
        item.querySelectorAll(':scope > .submenu').forEach(s => s.removeAttribute('hidden'));
        const a = item.querySelector(':scope > a');
        if (a) a.setAttribute('aria-expanded', 'false');
      });
    }
  };
  mql.addEventListener ? mql.addEventListener('change', resetForDesktop) : mql.addListener(resetForDesktop);
});
