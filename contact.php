<?php
$page_name = "contact";
$path_prefix = "";
$page_title = 'Contact Us | Leena IT Solutions — Ambernath, Thane, Maharashtra';
$page_desc = 'Contact Leena IT Solutions (LITS) in Ambernath, Thane for web design, mobile app development, and IT services. Call +91 9096 189183 or email leenaitsolutions@gmail.com.';
$page_keywords = 'contact Leena IT Solutions, IT company contact Ambernath, web design enquiry Thane, IT services Maharashtra, LITS contact, Sandeep Rathod contact';
$canonical_url = 'https://www.leenaitsolutions.in/contact';
$schema_json = <<<'EOD'
{
      "@context": "https://schema.org",
      "@type": "ContactPage",
      "name": "Contact Leena IT Solutions",
      "url": "https://www.leenaitsolutions.in/contact",
      "breadcrumb": {
        "@type": "BreadcrumbList",
        "itemListElement": [
          {"@type": "ListItem", "position": 1, "name": "Home", "item": "https://www.leenaitsolutions.in"},
          {"@type": "ListItem", "position": 2, "name": "Contact", "item": "https://www.leenaitsolutions.in/contact"}
        ]
      },
      "mainEntity": {
        "@type": "LocalBusiness",
        "name": "Leena IT Solutions",
        "telephone": "+919096189183",
        "email": "leenaitsolutions@gmail.com",
        "address": {
          "@type": "PostalAddress",
          "addressLocality": "Ambernath",
          "addressRegion": "Maharashtra",
          "postalCode": "421501",
          "addressCountry": "IN"
        },
        "geo": {"@type": "GeoCoordinates", "latitude": "19.2086612", "longitude": "73.1799348"},
        "openingHours": "Mo-Sa 09:00-19:00"
      }
    }
EOD;

include $path_prefix . 'includes/header.php';
?>

<!-- ===== PAGE HERO ===== -->
    <section class="page-hero">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="breadcrumb-nav" aria-label="Breadcrumb">
                <a href="/">Home</a>
                <i class="fas fa-chevron-right text-[8px]"></i>
                <span>Contact</span>
            </nav>
            <span class="text-slate-900 text-sm font-bold tracking-widest uppercase">Reach Out</span>
            <h1 class="text-4xl md:text-5xl font-black text-gray-900 mt-2 mb-4">
                Get In <span class="text-primary">Touch</span>
            </h1>
            <p class="text-gray-500 text-lg max-w-2xl">Have a project in mind? We'd love to hear from you. Contact our team in Ambernath, Thane today.</p>
        </div>
    </section>

    <!-- ===== CONTACT INFO CARDS ===== -->
    <section class="py-14 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                <div class="info-card bg-white rounded-2xl p-7 shadow-lg text-center hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                    <div class="info-icon-box mx-auto mb-4"><i class="fas fa-map-marker-alt text-2xl text-slate-900"></i></div>
                    <h3 class="font-black text-gray-900 text-base mb-1">Address</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Ambernath, Thane<br>Maharashtra — 421501, India</p>
                </div>
                <div class="info-card bg-white rounded-2xl p-7 shadow-lg text-center hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                    <div class="info-icon-box mx-auto mb-4"><i class="fas fa-phone-alt text-2xl text-slate-900"></i></div>
                    <h3 class="font-black text-gray-900 text-base mb-1">Phone</h3>
                    <a href="tel:+919096189183" class="text-slate-900 font-bold hover:text-slate-700 transition-colors">+91 9096 189183</a>
                    <p class="text-gray-400 text-xs mt-1">Mon–Sat, 9am–7pm</p>
                </div>
                <div class="info-card bg-white rounded-2xl p-7 shadow-lg text-center hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                    <div class="info-icon-box mx-auto mb-4"><i class="fas fa-envelope text-2xl text-slate-900"></i></div>
                    <h3 class="font-black text-gray-900 text-base mb-1">Email</h3>
                    <a href="mailto:leenaitsolutions@gmail.com" class="text-slate-900 font-bold hover:text-slate-700 transition-colors text-sm break-all">leenaitsolutions@gmail.com</a>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== FORM + MAP ===== -->
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Contact Form -->
                <div class="bg-white rounded-2xl p-8 shadow-lg border border-gray-100">
                    <h3 class="text-2xl font-black text-gray-900 mb-7 flex items-center gap-2">
                        <i class="fas fa-paper-plane text-slate-900 text-xl"></i> Send a Message
                    </h3>
                    <form id="contact-form" class="space-y-5" novalidate>
                        <!-- Honeypot anti-spam field -->
                        <div class="hidden" aria-hidden="true">
                            <label for="form-website">Website</label>
                            <input type="text" id="form-website" name="website" tabindex="-1" autocomplete="off">
                        </div>
                        <div>
                            <label for="form-name" class="form-label">Full Name <span class="text-slate-900">*</span></label>
                            <input type="text" id="form-name" required placeholder="Your full name" class="form-input">
                        </div>
                        <div>
                            <label for="form-email" class="form-label">Email Address <span class="text-slate-900">*</span></label>
                            <input type="email" id="form-email" required placeholder="your@email.com" class="form-input">
                        </div>
                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <label for="form-phone" class="form-label mb-0">Phone Number (WhatsApp) <span class="text-slate-900">*</span></label>
                                <span id="phone-verified-badge" class="hidden items-center gap-2 text-xs font-bold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2.5 py-0.5 rounded-full">
                                    <i class="fas fa-check-circle"></i> Verified
                                    <button type="button" id="change-phone-btn" class="text-slate-500 hover:text-slate-900 underline ml-1 font-semibold">Change</button>
                                </span>
                            </div>
                            <div class="flex flex-col sm:flex-row gap-2.5">
                                <input type="tel" id="form-phone" inputmode="tel" required placeholder="10-digit WhatsApp number" class="form-input flex-1">
                                <button type="button" id="send-otp-btn"
                                    class="inline-flex items-center justify-center gap-2 bg-slate-900 text-white font-bold px-5 py-3 rounded-xl hover:bg-slate-800 transition-all text-sm whitespace-nowrap shadow-sm">
                                    <i class="fab fa-whatsapp text-emerald-400 text-base"></i>
                                    <span>Send OTP</span>
                                </button>
                            </div>
                            <!-- Inline OTP Verification Panel -->
                            <div id="otp-box" class="hidden mt-3 p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-2.5">
                                <div class="flex items-center justify-between text-xs">
                                    <span id="otp-hint" class="font-semibold text-slate-700"><i class="fab fa-whatsapp text-emerald-600 mr-1"></i> Enter 6-digit OTP sent on WhatsApp</span>
                                    <button type="button" id="resend-otp-btn" disabled class="font-bold text-slate-400 disabled:cursor-not-allowed hover:text-slate-900 transition-colors">Resend in 45s</button>
                                </div>
                                <div class="flex gap-2">
                                    <input type="text" id="form-otp" inputmode="numeric" autocomplete="one-time-code" maxlength="6" placeholder="• • • • • •"
                                        class="form-input flex-1 text-center font-black tracking-[0.35em] text-base bg-white">
                                    <button type="button" id="verify-otp-btn"
                                        class="inline-flex items-center justify-center gap-1.5 bg-emerald-600 text-white font-bold px-5 py-2.5 rounded-xl hover:bg-emerald-700 transition-all text-sm whitespace-nowrap shadow-sm">
                                        <i class="fas fa-check"></i>
                                        <span>Verify</span>
                                    </button>
                                </div>
                                <p id="otp-status" class="hidden text-xs font-semibold"></p>
                            </div>
                        </div>
                        <div>
                            <label for="form-service" class="form-label">Service Interested In</label>
                            <select id="form-service" class="form-input">
                                <option value="">Select a service…</option>
                                <option>Website Design</option>
                                <option>Web Application</option>
                                <option>API Integration</option>
                                <option>Android / iOS App</option>
                                <option>Embedded Systems</option>
                                <option>SaaS Services</option>
                                <option>Project Consultation</option>
                                <option>Software Products</option>
                                <option>Other</option>
                            </select>
                        </div>
                        <div>
                            <label for="form-message" class="form-label">Message <span class="text-slate-900">*</span></label>
                            <textarea id="form-message" required rows="4" placeholder="Tell us about your project…" class="form-input resize-none"></textarea>
                        </div>
                        <button type="submit" id="submit-btn" disabled
                            class="w-full bg-primary text-white font-bold py-4 px-8 rounded-xl hover:bg-primary-d transition-all transform hover:scale-[1.02] shadow-lg shadow-slate-900/10 disabled:bg-slate-200 disabled:text-slate-500 disabled:shadow-none disabled:cursor-not-allowed disabled:hover:scale-100 flex items-center justify-center gap-2 text-base">
                            <i class="fas fa-lock"></i>
                            <span>Verify WhatsApp OTP to Send Message</span>
                        </button>
                        <div id="form-status" class="hidden text-center py-3 px-4 rounded-xl font-semibold text-sm"></div>
                    </form>
                </div>

                <!-- Map -->
                <div class="rounded-2xl shadow-lg overflow-hidden min-h-[500px]">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3767.691750089862!2d73.17993481091892!3d19.2086612819485!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be79384130b3803%3A0x61a31096dee8d260!2sLITS%20%7C%20Website%20designing%20%7C%20Android%2C%20iOS%20App%20%7C%20eCommerce%20website!5e0!3m2!1sen!2sin!4v1775319444958!5m2!1sen!2sin"
                        width="100%" height="100%" style="border:0; min-height:500px; display:block;" allowfullscreen=""
                        loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                        title="Leena IT Solutions Location — Ambernath, Thane">
                    </iframe>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== SOCIAL + WHATSAPP ===== -->
    <section class="py-14 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h3 class="text-2xl font-black text-gray-900 mb-2">Connect With Us</h3>
            <p class="text-gray-500 mb-8">Follow us on social media or chat with us directly on WhatsApp.</p>
            <div class="flex justify-center gap-5 flex-wrap">
                <a href="https://wa.me/919096189183?text=Hello%2C%20I%20am%20interested%20in%20your%20IT%20services." target="_blank" rel="noopener"
                    class="social-pill bg-green-500 text-white hover:bg-green-600 shadow-lg shadow-green-200">
                    <i class="fab fa-whatsapp text-lg"></i>
                    <span class="hidden sm:inline font-semibold text-sm">WhatsApp</span>
                </a>
                <a href="https://www.youtube.com/@LeenaITSolutions" target="_blank" rel="noopener"
                    class="social-pill bg-red-600 text-white hover:bg-red-700 shadow-lg shadow-red-200">
                    <i class="fab fa-youtube text-lg"></i>
                    <span class="hidden sm:inline font-semibold text-sm">YouTube</span>
                </a>
                <a href="https://www.facebook.com/leenaitsolutions.in/" target="_blank" rel="noopener"
                    class="social-pill bg-blue-600 text-white hover:bg-blue-700 shadow-lg shadow-blue-200">
                    <i class="fab fa-facebook-f text-lg"></i>
                    <span class="hidden sm:inline font-semibold text-sm">Facebook</span>
                </a>
                <a href="https://www.instagram.com/leenaitsolutions/" target="_blank" rel="noopener"
                    class="social-pill instagram-gradient text-white shadow-lg shadow-pink-200">
                    <i class="fab fa-instagram text-lg"></i>
                    <span class="hidden sm:inline font-semibold text-sm">Instagram</span>
                </a>
                <a href="https://maps.app.goo.gl/xVcCtcweDjD4vSwQA" target="_blank" rel="noopener"
                    class="social-pill bg-green-600 text-white hover:bg-green-700 shadow-lg shadow-green-200">
                    <i class="fas fa-map-marker-alt text-lg"></i>
                    <span class="hidden sm:inline font-semibold text-sm">Google Maps</span>
                </a>
            </div>
        </div>
    </section>

<?php include $path_prefix . 'includes/footer.php'; ?>
