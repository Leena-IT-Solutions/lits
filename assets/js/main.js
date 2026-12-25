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
        navbar.classList.toggle('navbar-scrolled', window.scrollY > 30);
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
            this.c  = Math.random() > 0.78 ? '#EF4444' : '#E2E8F0';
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
                    ctx.globalAlpha = (1 - dist / LINK) * 0.11;
                    ctx.strokeStyle = '#94A3B8';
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
   Contact Form — WhatsApp OTP Verification + Secure PHP Proxy
   ============================================================ */
const contactForm        = document.getElementById('contact-form');
const submitBtn          = document.getElementById('submit-btn');
const formStatus         = document.getElementById('form-status');
const phoneInput         = document.getElementById('form-phone');
const sendOtpBtn         = document.getElementById('send-otp-btn');
const otpBox             = document.getElementById('otp-box');
const otpInput           = document.getElementById('form-otp');
const verifyOtpBtn       = document.getElementById('verify-otp-btn');
const resendOtpBtn       = document.getElementById('resend-otp-btn');
const otpHint            = document.getElementById('otp-hint');
const otpStatus          = document.getElementById('otp-status');
const phoneVerifiedBadge = document.getElementById('phone-verified-badge');
const changePhoneBtn     = document.getElementById('change-phone-btn');

let phoneVerificationToken = '';
let verifiedPhoneRaw       = '';
let otpCooldownTimer       = null;

function showStatus(type, msg) {
    if (!formStatus) return;
    formStatus.className = 'text-center py-3 px-4 rounded-xl font-semibold text-sm ' +
        (type === 'success'
            ? 'bg-emerald-50 text-emerald-700 border border-emerald-200'
            : 'bg-red-50 text-red-700 border border-red-200');
    formStatus.textContent = msg;
    formStatus.classList.remove('hidden');
    setTimeout(() => formStatus.classList.add('hidden'), 7000);
}

function showOtpFeedback(type, msg) {
    if (!otpStatus) return;
    otpStatus.className = 'text-xs font-semibold ' +
        (type === 'success' ? 'text-emerald-700' : 'text-red-600');
    otpStatus.textContent = msg;
    otpStatus.classList.remove('hidden');
}

function startOtpCooldown(seconds) {
    if (!resendOtpBtn) return;
    clearInterval(otpCooldownTimer);
    let remaining = seconds;
    resendOtpBtn.disabled = true;
    resendOtpBtn.classList.add('text-slate-400');
    resendOtpBtn.classList.remove('text-slate-900', 'underline');
    resendOtpBtn.textContent = `Resend in ${remaining}s`;

    otpCooldownTimer = setInterval(() => {
        remaining -= 1;
        if (remaining <= 0) {
            clearInterval(otpCooldownTimer);
            resendOtpBtn.disabled = false;
            resendOtpBtn.classList.remove('text-slate-400');
            resendOtpBtn.classList.add('text-slate-900', 'underline');
            resendOtpBtn.textContent = 'Resend OTP';
        } else {
            resendOtpBtn.textContent = `Resend in ${remaining}s`;
        }
    }, 1000);
}

function setSubmitLocked(locked) {
    if (!submitBtn) return;
    submitBtn.disabled = locked;
    submitBtn.innerHTML = locked
        ? '<i class="fas fa-lock"></i><span>Verify WhatsApp OTP to Send Message</span>'
        : '<i class="fas fa-paper-plane"></i><span>Send Message</span>';
}

function resetPhoneVerification() {
    phoneVerificationToken = '';
    verifiedPhoneRaw = '';
    clearInterval(otpCooldownTimer);
    setSubmitLocked(true);

    if (phoneInput) {
        phoneInput.readOnly = false;
        phoneInput.classList.remove('border-emerald-500', 'bg-emerald-50/40');
    }
    if (sendOtpBtn) {
        sendOtpBtn.classList.remove('hidden');
        sendOtpBtn.disabled = false;
        sendOtpBtn.innerHTML = '<i class="fab fa-whatsapp text-emerald-400 text-base"></i><span>Send OTP</span>';
    }
    if (phoneVerifiedBadge) {
        phoneVerifiedBadge.classList.add('hidden');
        phoneVerifiedBadge.classList.remove('inline-flex');
    }
    if (otpBox) otpBox.classList.add('hidden');
    if (otpInput) otpInput.value = '';
    if (otpStatus) otpStatus.classList.add('hidden');
}

async function requestWhatsAppOtp() {
    if (!phoneInput) return;
    const phone = phoneInput.value.trim();
    const digits = phone.replace(/\D/g, '');
    const website = document.getElementById('form-website') ? document.getElementById('form-website').value.trim() : '';

    if (digits.length < 10) {
        showStatus('error', 'Please enter a valid 10-digit WhatsApp mobile number.');
        phoneInput.focus();
        return;
    }

    if (sendOtpBtn) {
        sendOtpBtn.disabled = true;
        sendOtpBtn.innerHTML = '<i class="fas fa-circle-notch fa-spin"></i><span>Sending…</span>';
    }
    if (resendOtpBtn) resendOtpBtn.disabled = true;

    try {
        const res = await fetch('/api/send-otp.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ phone, website })
        });
        const result = await res.json().catch(() => ({ success: false, error: 'Malformed server response' }));

        if (res.ok && result.success) {
            if (otpBox) otpBox.classList.remove('hidden');
            if (otpHint && result.masked_phone) {
                otpHint.innerHTML = `<i class="fab fa-whatsapp text-emerald-600 mr-1"></i> Enter 6-digit OTP sent to <strong>${result.masked_phone}</strong>`;
            }
            if (otpStatus) otpStatus.classList.add('hidden');
            if (sendOtpBtn) {
                sendOtpBtn.innerHTML = '<i class="fab fa-whatsapp text-emerald-400 text-base"></i><span>OTP Sent</span>';
            }
            startOtpCooldown(result.cooldown || 45);
            if (otpInput) {
                otpInput.value = '';
                otpInput.focus();
            }
        } else {
            if (result.cooldown) startOtpCooldown(result.cooldown);
            throw new Error(result.error || 'Could not send WhatsApp OTP.');
        }
    } catch (err) {
        if (otpBox && !otpBox.classList.contains('hidden')) {
            showOtpFeedback('error', err.message || 'Could not send OTP.');
        } else {
            showStatus('error', err.message || 'Could not send WhatsApp OTP.');
        }
        if (sendOtpBtn) {
            sendOtpBtn.disabled = false;
            sendOtpBtn.innerHTML = '<i class="fab fa-whatsapp text-emerald-400 text-base"></i><span>Send OTP</span>';
        }
    }
}

async function confirmWhatsAppOtp() {
    if (!phoneInput || !otpInput) return;
    const phone = phoneInput.value.trim();
    const otp = otpInput.value.replace(/\D/g, '');

    if (otp.length !== 6) {
        showOtpFeedback('error', 'Please enter the 6-digit OTP from WhatsApp.');
        otpInput.focus();
        return;
    }

    if (verifyOtpBtn) {
        verifyOtpBtn.disabled = true;
        verifyOtpBtn.innerHTML = '<i class="fas fa-circle-notch fa-spin"></i><span>Verifying…</span>';
    }

    try {
        const res = await fetch('/api/verify-otp.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ phone, otp })
        });
        const result = await res.json().catch(() => ({ success: false, error: 'Malformed server response' }));

        if (res.ok && result.success && result.verification_token) {
            phoneVerificationToken = result.verification_token;
            verifiedPhoneRaw = phone;
            clearInterval(otpCooldownTimer);

            phoneInput.readOnly = true;
            phoneInput.classList.add('border-emerald-500', 'bg-emerald-50/40');
            if (sendOtpBtn) sendOtpBtn.classList.add('hidden');
            if (otpBox) otpBox.classList.add('hidden');
            if (phoneVerifiedBadge) {
                phoneVerifiedBadge.classList.remove('hidden');
                phoneVerifiedBadge.classList.add('inline-flex');
            }
            setSubmitLocked(false);
            if (formStatus) formStatus.classList.add('hidden');
        } else {
            throw new Error(result.error || 'Invalid OTP. Please try again.');
        }
    } catch (err) {
        showOtpFeedback('error', err.message || 'Invalid OTP.');
    }

    if (verifyOtpBtn) {
        verifyOtpBtn.disabled = false;
        verifyOtpBtn.innerHTML = '<i class="fas fa-check"></i><span>Verify</span>';
    }
}

if (sendOtpBtn) {
    sendOtpBtn.addEventListener('click', requestWhatsAppOtp);
}
if (resendOtpBtn) {
    resendOtpBtn.addEventListener('click', requestWhatsAppOtp);
}
if (verifyOtpBtn) {
    verifyOtpBtn.addEventListener('click', confirmWhatsAppOtp);
}
if (changePhoneBtn) {
    changePhoneBtn.addEventListener('click', () => {
        resetPhoneVerification();
        if (phoneInput) phoneInput.focus();
    });
}
if (phoneInput) {
    phoneInput.addEventListener('input', () => {
        if (phoneVerificationToken && phoneInput.value.trim() !== verifiedPhoneRaw) {
            resetPhoneVerification();
        } else if (sendOtpBtn && sendOtpBtn.disabled && (!otpBox || otpBox.classList.contains('hidden'))) {
            sendOtpBtn.disabled = false;
        }
    });
}
if (otpInput) {
    otpInput.addEventListener('input', () => {
        const cleaned = otpInput.value.replace(/\D/g, '').slice(0, 6);
        if (otpInput.value !== cleaned) otpInput.value = cleaned;
        if (cleaned.length === 6) {
            confirmWhatsAppOtp();
        }
    });
    otpInput.addEventListener('keydown', e => {
        if (e.key === 'Enter') {
            e.preventDefault();
            confirmWhatsAppOtp();
        }
    });
}

if (contactForm) {
    contactForm.addEventListener('submit', async e => {
        e.preventDefault();

        const name    = document.getElementById('form-name').value.trim();
        const email   = document.getElementById('form-email').value.trim();
        const phone   = phoneInput ? phoneInput.value.trim() : '';
        const service = document.getElementById('form-service') ? document.getElementById('form-service').value.trim() : '';
        const message = document.getElementById('form-message').value.trim();
        const website = document.getElementById('form-website') ? document.getElementById('form-website').value.trim() : '';

        if (!name || !email || !phone || !message) {
            showStatus('error', 'Please fill in all required fields including your WhatsApp phone number.');
            return;
        }

        if (!phoneVerificationToken) {
            showStatus('error', 'Please verify your phone number via WhatsApp OTP before sending your message.');
            if (otpBox && !otpBox.classList.contains('hidden') && otpInput) {
                otpInput.focus();
            } else if (sendOtpBtn) {
                sendOtpBtn.focus();
            }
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
                body: JSON.stringify({
                    name,
                    email,
                    phone,
                    service,
                    message,
                    website,
                    verification_token: phoneVerificationToken
                })
            });

            const result = await res.json().catch(() => ({ success: false, error: 'Malformed server response' }));

            if (res.ok && result.success) {
                showStatus('success', 'Your verified enquiry was sent! We will get back to you shortly.');
                contactForm.reset();
                resetPhoneVerification();
                return;
            } else {
                throw new Error(result.error || 'Could not send message. Please email us directly at leenaitsolutions@gmail.com');
            }
        } catch (err) {
            console.error('Email send error:', err);
            showStatus('error', err.message || 'Could not send message. Please email us directly at leenaitsolutions@gmail.com');
        }

        setSubmitLocked(!phoneVerificationToken);
    });
}

// Ensure submit button starts locked on page load until OTP is verified
setSubmitLocked(true);
