/* ============================================================
   Leena IT Solutions — main.js
   ============================================================ */

/* ---- Mobile Menu ---- */
const mobileMenuBtn = document.getElementById('mobile-menu-btn');
const mobileMenu    = document.getElementById('mobile-menu');

if (mobileMenuBtn && mobileMenu) {
    mobileMenuBtn.addEventListener('click', () => {
        mobileMenu.classList.toggle('hidden');
        const icon = mobileMenuBtn.querySelector('i');
        icon.className = mobileMenu.classList.contains('hidden')
            ? 'fas fa-bars text-xl'
            : 'fas fa-times text-xl';
    });

    document.querySelectorAll('.mobile-nav-item').forEach(link => {
        link.addEventListener('click', () => {
            mobileMenu.classList.add('hidden');
            mobileMenuBtn.querySelector('i').className = 'fas fa-bars text-xl';
        });
    });
}

/* ---- Mobile Services Submenu toggle ---- */
const mobileServicesBtn  = document.getElementById('mobile-services-btn');
const mobileServicesMenu = document.getElementById('mobile-services-menu');
const mobileServicesIcon = document.getElementById('mobile-services-icon');

if (mobileServicesBtn && mobileServicesMenu) {
    mobileServicesBtn.addEventListener('click', () => {
        mobileServicesMenu.classList.toggle('hidden');
        if (mobileServicesIcon) {
            mobileServicesIcon.style.transform = mobileServicesMenu.classList.contains('hidden')
                ? 'rotate(0deg)' : 'rotate(180deg)';
        }
    });
}

/* ---- Navbar scroll effect ---- */
const navbar = document.getElementById('navbar');
if (navbar) {
    window.addEventListener('scroll', () => {
        if (window.scrollY > 60) {
            navbar.style.background = 'linear-gradient(135deg, rgba(88,28,135,0.98) 0%, rgba(46,16,101,0.99) 100%)';
            navbar.style.boxShadow  = '0 4px 32px rgba(88,28,135,0.45)';
        } else {
            navbar.style.background = '';
            navbar.style.boxShadow  = '';
        }
    }, { passive: true });
}

/* ---- Active nav link: highlight based on current page ---- */
(function setActiveNavLink() {
    const rawPath = window.location.pathname.replace(/\/+$/, '') || '/';
    const cleanPath = rawPath.replace(/\.(php|html)$/i, '') || '/';

    if (cleanPath === '/' || cleanPath === '/index') {
        document.querySelectorAll('a.nav-link[href="/"]').forEach(link => link.classList.add('active'));
        return;
    }

    if (cleanPath.startsWith('/services/')) {
        document.querySelectorAll('.nav-dropdown-btn').forEach(btn => btn.classList.add('active'));
        return;
    }

    const pageSlug = cleanPath.split('/').pop();
    document.querySelectorAll('a.nav-link').forEach(link => {
        const href = (link.getAttribute('href') || '').split('#')[0].replace(/\.(php|html)$/i, '');
        const hrefSlug = href.replace(/^\.\.\//, '').replace(/^\//, '').split('/').pop();
        if (hrefSlug && hrefSlug === pageSlug) {
            link.classList.add('active');
        }
    });
})();

/* ---- Hero Taglines (home page only) ---- */
const taglineEl = document.getElementById('hero-tagline');
if (taglineEl) {
    const taglines = [
        'Transforming Ideas into Scalable Digital Products',
        '500+ Projects · 19+ Years · Proven SaaS & Mobile Engineering',
        'Your Trusted Technology Partner in Maharashtra & Beyond'
    ];
    let taglineIndex = 0;

    function showTagline(text) {
        taglineEl.classList.remove('visible');
        setTimeout(() => {
            taglineEl.textContent = text;
            taglineEl.classList.add('visible');
        }, 400);
    }

    showTagline(taglines[0]);
    setInterval(() => {
        taglineIndex = (taglineIndex + 1) % taglines.length;
        showTagline(taglines[taglineIndex]);
    }, 3500);
}

/* ---- Services Carousel (infinite clone) ---- */
(function initCarousel() {
    const track = document.getElementById('services-track');
    if (!track) return;
    const origCards = Array.from(track.querySelectorAll('.service-card'));
    origCards.forEach(card => track.appendChild(card.cloneNode(true)));
})();

/* ---- Particle Canvas (hero network animation) ---- */
(function initParticles() {
    const canvas = document.getElementById('particle-canvas');
    if (!canvas) return;
    if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }
    const ctx = canvas.getContext('2d');

    function resize() {
        canvas.width  = canvas.offsetWidth;
        canvas.height = canvas.offsetHeight;
    }
    resize();
    window.addEventListener('resize', resize, { passive: true });

    const COUNT  = 70;
    const LINK   = 130;
    const particles = [];

    class P {
        constructor() { this.init(); }
        init() {
            this.x  = Math.random() * canvas.width;
            this.y  = Math.random() * canvas.height;
            this.vx = (Math.random() - 0.5) * 0.45;
            this.vy = (Math.random() - 0.5) * 0.45;
            this.r  = Math.random() * 1.8 + 0.6;
            this.a  = Math.random() * 0.55 + 0.1;
            this.c  = Math.random() > 0.65 ? '#8B5CF6' : '#ffffff';
        }
        step() {
            this.x += this.vx;
            this.y += this.vy;
            if (this.x < 0 || this.x > canvas.width)  this.vx *= -1;
            if (this.y < 0 || this.y > canvas.height)  this.vy *= -1;
        }
        draw() {
            ctx.save();
            ctx.globalAlpha = this.a;
            ctx.beginPath();
            ctx.arc(this.x, this.y, this.r, 0, Math.PI * 2);
            ctx.fillStyle = this.c;
            ctx.fill();
            ctx.restore();
        }
    }

    for (let i = 0; i < COUNT; i++) particles.push(new P());

    function drawLinks() {
        for (let i = 0; i < particles.length; i++) {
            for (let j = i + 1; j < particles.length; j++) {
                const dx   = particles[i].x - particles[j].x;
                const dy   = particles[i].y - particles[j].y;
                const dist = Math.hypot(dx, dy);
                if (dist < LINK) {
                    ctx.save();
                    ctx.globalAlpha = (1 - dist / LINK) * 0.12;
                    ctx.strokeStyle = '#8B5CF6';
                    ctx.lineWidth   = 0.6;
                    ctx.beginPath();
                    ctx.moveTo(particles[i].x, particles[i].y);
                    ctx.lineTo(particles[j].x, particles[j].y);
                    ctx.stroke();
                    ctx.restore();
                }
            }
        }
    }

    function loop() {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        particles.forEach(p => { p.step(); p.draw(); });
        drawLinks();
        requestAnimationFrame(loop);
    }
    loop();
})();

/* ---- Counter Animation (About section) ---- */
function animateCount(el, target, suffix, duration) {
    if (!el) return;
    const start = performance.now();
    (function tick(now) {
        const t = Math.min((now - start) / duration, 1);
        const eased = 1 - Math.pow(1 - t, 3);
        el.textContent = Math.floor(eased * target) + suffix;
        if (t < 1) requestAnimationFrame(tick);
    })(start);
}

const aboutSection = document.getElementById('about');
let countersRun    = false;

if (aboutSection) {
    const counterObserver = new IntersectionObserver(entries => {
        if (entries[0].isIntersecting && !countersRun) {
            countersRun = true;
            animateCount(document.getElementById('counter-projects'), 500, '+', 1800);
            animateCount(document.getElementById('counter-years'),    19,  '+', 1400);
        }
    }, { threshold: 0.25 });
    counterObserver.observe(aboutSection);
}

/* ---- Active nav link highlight (scroll-based, home page only) ---- */
const isHomePage = !!document.getElementById('home');
const sections = isHomePage ? Array.from(document.querySelectorAll('section[id]')) : [];
if (sections.length > 0) {
    const navLinks = document.querySelectorAll('a.nav-link');
    const sectionObserver = new IntersectionObserver(entries => {
        entries.forEach(e => {
            if (e.isIntersecting) {
                const id = e.target.id;
                navLinks.forEach(lnk => {
                    const href = lnk.getAttribute('href') || '';
                    if (id === 'home' && href === '/') {
                        lnk.classList.add('active');
                    } else if (href === '#' + id || href === '/#' + id || (id !== 'home' && href.replace(/^\//, '').replace(/\.(php|html)$/i, '') === id)) {
                        lnk.classList.add('active');
                    } else {
                        lnk.classList.remove('active');
                    }
                });
                document.querySelectorAll('.nav-dropdown-btn').forEach(btn => {
                    btn.classList.toggle('active', id === 'services');
                });
            }
        });
    }, { threshold: 0.45 });
    sections.forEach(s => sectionObserver.observe(s));
}

/* ============================================================
   Contact Form — Secure PHP Proxy
   ============================================================ */
const contactForm = document.getElementById('contact-form');
const submitBtn   = document.getElementById('submit-btn');
const formStatus  = document.getElementById('form-status');

function showStatus(type, msg) {
    if (!formStatus) return;
    formStatus.className = 'text-center py-3 px-4 rounded-xl font-semibold text-sm ' +
        (type === 'success'
            ? 'bg-green-50 text-green-700 border border-green-200'
            : 'bg-red-50 text-red-700 border border-red-200');
    formStatus.textContent = msg;
    formStatus.classList.remove('hidden');
    setTimeout(() => formStatus.classList.add('hidden'), 6000);
}

if (contactForm) {
    contactForm.addEventListener('submit', async e => {
        e.preventDefault();

        const name    = document.getElementById('form-name').value.trim();
        const email   = document.getElementById('form-email').value.trim();
        const phone   = document.getElementById('form-phone') ? document.getElementById('form-phone').value.trim() : '';
        const service = document.getElementById('form-service') ? document.getElementById('form-service').value.trim() : '';
        const message = document.getElementById('form-message').value.trim();
        const website = document.getElementById('form-website') ? document.getElementById('form-website').value.trim() : '';

        if (!name || !email || !message) {
            showStatus('error', 'Please fill in all required fields.');
            return;
        }

        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-circle-notch fa-spin"></i><span>Sending…</span>';
        }

        try {
            const res = await fetch('/api/send-email.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ name, email, phone, service, message, website })
            });

            const result = await res.json().catch(() => ({ success: false, error: 'Malformed server response' }));

            if (res.ok && result.success) {
                showStatus('success', 'Your message was sent! We will get back to you shortly.');
                contactForm.reset();
            } else {
                throw new Error(result.error || 'Server error ' + res.status);
            }
        } catch (err) {
            console.error('Email send error:', err);
            showStatus('error', 'Could not send message. Please email us directly at leenaitsolutions@gmail.com');
        }

        if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas fa-paper-plane"></i><span>Send Message</span>';
        }
    });
}
