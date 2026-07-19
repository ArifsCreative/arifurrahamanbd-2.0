// Personal Theme Main JavaScript
document.addEventListener('DOMContentLoaded', function() {
    
    // ======================
    // HEADER FUNCTIONALITY
    // ======================
    const header = document.querySelector('.site-header');
    const mobileMenuToggle = document.querySelector('.mobile-menu-toggle');
    const mobileMenu = document.querySelector('.mobile-menu');
    const mobileMenuClose = document.querySelector('.mobile-menu-close');
    const searchToggle = document.querySelector('.search-toggle');
    const searchFormContainer = document.querySelector('.search-form-container');

    // Scroll effect on header
    if (header) {
        window.addEventListener('scroll', function() {
            if (window.scrollY > 50) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });
    }

    // Mobile menu toggle
    if (mobileMenuToggle && mobileMenu && mobileMenuClose) {
        mobileMenuToggle.addEventListener('click', function() {
            mobileMenu.classList.add('active');
            document.body.style.overflow = 'hidden';
        });

        mobileMenuClose.addEventListener('click', function() {
            mobileMenu.classList.remove('active');
            document.body.style.overflow = '';
        });

        // Close mobile menu when clicking outside
        document.addEventListener('click', function(event) {
            if (mobileMenu.classList.contains('active') && 
                !mobileMenu.contains(event.target) && 
                !mobileMenuToggle.contains(event.target)) {
                mobileMenu.classList.remove('active');
                document.body.style.overflow = '';
            }
        });
    }

    // Search toggle
    if (searchToggle && searchFormContainer) {
        searchToggle.addEventListener('click', function() {
            searchFormContainer.classList.toggle('active');
            if (searchFormContainer.classList.contains('active')) {
                searchFormContainer.querySelector('input[type="search"]').focus();
            }
        });

        // Close search when clicking outside
        document.addEventListener('click', function(event) {
            if (!searchFormContainer.contains(event.target) && 
                !searchToggle.contains(event.target)) {
                searchFormContainer.classList.remove('active');
            }
        });

        // Close search on escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                searchFormContainer.classList.remove('active');
            }
        });
    }

    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            
            if (href !== '#') {
                e.preventDefault();
                const targetElement = document.querySelector(href);
                
                if (targetElement) {
                    // Close mobile menu if open
                    if (mobileMenu && mobileMenu.classList.contains('active')) {
                        mobileMenu.classList.remove('active');
                        document.body.style.overflow = '';
                    }
                    
                    window.scrollTo({
                        top: targetElement.offsetTop - 100,
                        behavior: 'smooth'
                    });
                }
            }
        });
    });

    // ======================
    // HERO ANIMATIONS
    // ======================
    function initHeroAnimations() {
        // Animate numbers counting
        const statNumbers = document.querySelectorAll('.stat-number');
        
        statNumbers.forEach(stat => {
            const target = parseInt(stat.getAttribute('data-count'));
            const duration = 2000;
            const step = target / (duration / 16);
            let current = 0;
            
            const timer = setInterval(() => {
                current += step;
                if (current >= target) {
                    current = target;
                    clearInterval(timer);
                }
                stat.textContent = Math.round(current);
            }, 16);
        });
        
        // Parallax effect on scroll
        const heroSection = document.querySelector('.hero-section');
        const profileImg = document.querySelector('.profile-img');
        const decorationCircles = document.querySelectorAll('.decoration-circle');
        
        if (heroSection) {
            window.addEventListener('scroll', () => {
                const scrolled = window.pageYOffset;
                const rate = scrolled * -0.5;
                
                if (profileImg) {
                    profileImg.style.transform = `perspective(1000px) rotateY(-10deg) translateY(${rate * 0.5}px)`;
                }
                
                decorationCircles.forEach((circle, index) => {
                    const speed = 0.2 + (index * 0.1);
                    circle.style.transform = `translateY(${rate * speed}px)`;
                });
            });
        }
    }
    initHeroAnimations();


    // ======================
    // FOOTER FUNCTIONALITY
    // ======================
    function initFooter() {
        // Back to top button
        const backToTop = document.querySelector('.back-to-top');
        
        if (backToTop) {
            window.addEventListener('scroll', function() {
                if (window.pageYOffset > 300) {
                    backToTop.classList.add('visible');
                } else {
                    backToTop.classList.remove('visible');
                }
            });
            
            backToTop.addEventListener('click', function(e) {
                e.preventDefault();
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });
        }
    }
    initFooter();

    // ======================
    // LAZY LOADING IMAGES
    // ======================
    function initLazyLoading() {
        const lazyImages = document.querySelectorAll('img[data-src]');
        
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src;
                    img.classList.remove('lazy');
                    imageObserver.unobserve(img);
                }
            });
        });
        
        lazyImages.forEach(img => imageObserver.observe(img));
    }
    initLazyLoading();

    // ======================
    // ANIMATE ON SCROLL
    // ======================
    function initScrollAnimations() {
        const animateElements = document.querySelectorAll('.animate-on-scroll');
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animated');
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        });
        
        animateElements.forEach(element => observer.observe(element));
    }
    initScrollAnimations();

    // ======================
    // FORM VALIDATION
    // ======================
    function initForms() {
        const forms = document.querySelectorAll('.contact-form, .newsletter-form');
        
        forms.forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                
                // Basic validation
                let isValid = true;
                const requiredFields = this.querySelectorAll('[required]');
                
                requiredFields.forEach(field => {
                    if (!field.value.trim()) {
                        isValid = false;
                        field.classList.add('error');
                    } else {
                        field.classList.remove('error');
                    }
                });
                
                if (isValid) {
                    // Submit form via AJAX or standard submission
                    this.submit();
                }
            });
        });
    }
    initForms();
});

// Window load event
window.addEventListener('load', function() {
    // Remove loading class if any
    document.body.classList.remove('loading');
    
});



// Blogger Hero Functionality
function initBloggerHero() {
    const navbar = document.querySelector('.blogger-navbar');
    const mobileToggle = document.querySelector('.mobile-toggle');
    const mobileMenu = document.querySelector('.mobile-menu-panel');
    const mobileClose = document.querySelector('.mobile-close');
    const quickLinks = document.querySelectorAll('.quick-link');
    const statNumbers = document.querySelectorAll('.stat-number');
    const searchBtn = document.querySelector('.navbar-search');
    const searchForm = document.querySelector('.hero-search');

    // Navbar scroll effect
    if (navbar) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
    }

    // Mobile menu toggle
    if (mobileToggle && mobileMenu && mobileClose) {
        mobileToggle.addEventListener('click', () => {
            mobileMenu.classList.add('active');
            document.body.style.overflow = 'hidden';
        });

        mobileClose.addEventListener('click', () => {
            mobileMenu.classList.remove('active');
            document.body.style.overflow = '';
        });

        // Close menu when clicking outside
        document.addEventListener('click', (e) => {
            if (mobileMenu.classList.contains('active') && 
                !mobileMenu.contains(e.target) && 
                !mobileToggle.contains(e.target)) {
                mobileMenu.classList.remove('active');
                document.body.style.overflow = '';
            }
        });
    }

    // Quick links active state
    quickLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            quickLinks.forEach(l => l.classList.remove('active'));
            this.classList.add('active');
        });
    });

    // Animate stats counting
    if (statNumbers.length) {
        statNumbers.forEach(stat => {
            const target = parseInt(stat.getAttribute('data-count') || stat.textContent);
            const duration = 2000;
            const step = target / (duration / 16);
            let current = 0;
            
            const timer = setInterval(() => {
                current += step;
                if (current >= target) {
                    current = target;
                    clearInterval(timer);
                }
                stat.textContent = Math.round(current);
            }, 16);
        });
    }

    // Search toggle
    if (searchBtn && searchForm) {
        searchBtn.addEventListener('click', () => {
            searchForm.classList.toggle('active');
            if (searchForm.classList.contains('active')) {
                searchForm.querySelector('input').focus();
            }
        });
    }

    // Smooth scroll for CTA buttons
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            
            if (href !== '#') {
                e.preventDefault();
                const targetElement = document.querySelector(href);
                
                if (targetElement) {
                    // Close mobile menu if open
                    if (mobileMenu && mobileMenu.classList.contains('active')) {
                        mobileMenu.classList.remove('active');
                        document.body.style.overflow = '';
                    }
                    
                    window.scrollTo({
                        top: targetElement.offsetTop - 80,
                        behavior: 'smooth'
                    });
                }
            }
        });
    });
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', initBloggerHero);

// existing hero code
function initBloggerHero() {
  // hero logic...
}

document.addEventListener('DOMContentLoaded', initBloggerHero);


/* ===============================
   MOBILE MENU UX (ADD BELOW)
=============================== */
document.addEventListener("DOMContentLoaded", () => {
  const openBtn = document.querySelector(".mobile-toggle");
  const panel   = document.querySelector(".mobile-menu-panel");
  const closeBtn = document.querySelector(".mobile-close");

  if (!openBtn || !panel) return;

  const OPEN_CLASSES = ["active", "is-open", "open", "show"];

  const isOpen = () => OPEN_CLASSES.some(c => panel.classList.contains(c));

  const openMenu = () => {
    panel.classList.add("active");
    document.body.classList.add("menu-open");
    openBtn.setAttribute("aria-expanded", "true");
    panel.setAttribute("aria-hidden", "false");
  };

  const closeMenu = () => {
    OPEN_CLASSES.forEach(c => panel.classList.remove(c));
    document.body.classList.remove("menu-open");
    openBtn.setAttribute("aria-expanded", "false");
    panel.setAttribute("aria-hidden", "true");
  };

  openBtn.addEventListener("click", e => {
    e.preventDefault();
    isOpen() ? closeMenu() : openMenu();
  });

  if (closeBtn) {
    closeBtn.addEventListener("click", e => {
      e.preventDefault();
      closeMenu();
    });
  }

  panel.addEventListener("click", e => {
    if (e.target === panel) closeMenu();
  });

  document.addEventListener("keydown", e => {
    if (e.key === "Escape" && isOpen()) closeMenu();
  });
});


/* ===============================
   existing buttons to scroll/function
=============================== */


document.addEventListener('DOMContentLoaded', function () {
    const links = document.querySelectorAll('.quick-link');

    links.forEach(link => {
        link.addEventListener('click', function (e) {
            const target = document.querySelector(this.getAttribute('href'));

            if (target) {
                e.preventDefault();

                links.forEach(item => item.classList.remove('active'));
                this.classList.add('active');

                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
});

// Smooth scrolling with Lenis
const lenis = new Lenis({
    duration: 1.1,
    smoothWheel: true,
    wheelMultiplier: 0.9,
});

function raf(time) {
    lenis.raf(time);
    requestAnimationFrame(raf);
}

requestAnimationFrame(raf);