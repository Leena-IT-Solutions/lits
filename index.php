<?php
$page_name = "home";
$path_prefix = "";
$page_title = 'Leena IT Solutions | Web Design, Mobile Apps, SaaS & Embedded Systems — Ambernath, Thane';
$page_desc = 'Leena IT Solutions (LITS) — Trusted IT company since 2007 (19+ years, 500+ projects). Expert in Website Design, Web Applications, Android/iOS Apps, API Integration, SaaS Products & Embedded Systems in Ambernath, Thane, Maharashtra.';
$page_keywords = 'IT solutions Ambernath, web design Thane, web development Maharashtra, Android app development, iOS app development, API integration, embedded systems, SaaS services, project consultation, LITS, Leena IT Solutions, Sandeep Rathod';
$canonical_url = 'https://www.leenaitsolutions.in/';
$schema_json = <<<'EOD'
{
      "@context": "https://schema.org",
      "@type": "LocalBusiness",
      "name": "Leena IT Solutions",
      "alternateName": "LITS",
      "url": "https://www.leenaitsolutions.in",
      "logo": "https://www.leenaitsolutions.in/lits_logo.png",
      "image": "https://www.leenaitsolutions.in/assets/images/og-banner.png",
      "description": "Expert IT company offering Website Design, Web Applications, API Integration, Mobile App Development, SaaS Services and Embedded Systems since 2007.",
      "foundingDate": "2007",
      "founder": { "@type": "Person", "name": "Sandeep Rathod" },
      "address": {
        "@type": "PostalAddress",
        "addressLocality": "Ambernath",
        "addressRegion": "Maharashtra",
        "postalCode": "421501",
        "addressCountry": "IN"
      },
      "telephone": "+919096189183",
      "email": "leenaitsolutions@gmail.com",
      "priceRange": "$$",
      "areaServed": [
        {"@type": "City", "name": "Ambernath"},
        {"@type": "City", "name": "Badlapur"},
        {"@type": "City", "name": "Ulhasnagar"},
        {"@type": "City", "name": "Kalyan"},
        {"@type": "City", "name": "Dombivali"},
        {"@type": "City", "name": "Thane"},
        {"@type": "City", "name": "Mumbai"},
        {"@type": "City", "name": "Navi Mumbai"},
        {"@type": "City", "name": "Pune"},
        {"@type": "State", "name": "Maharashtra"}
      ],
      "sameAs": [
        "https://www.facebook.com/leenaitsolutions.in/",
        "https://www.instagram.com/leenaitsolutions/",
        "https://www.youtube.com/@LeenaITSolutions"
      ],
      "hasOfferCatalog": {
        "@type": "OfferCatalog",
        "name": "IT Services",
        "itemListElement": [
          { "@type": "Offer", "itemOffered": { "@type": "Service", "name": "Website Design" } },
          { "@type": "Offer", "itemOffered": { "@type": "Service", "name": "Web Application Development" } },
          { "@type": "Offer", "itemOffered": { "@type": "Service", "name": "API Integration" } },
          { "@type": "Offer", "itemOffered": { "@type": "Service", "name": "Android & iOS App Development" } },
          { "@type": "Offer", "itemOffered": { "@type": "Service", "name": "Embedded System Development" } },
          { "@type": "Offer", "itemOffered": { "@type": "Service", "name": "SaaS Services" } },
          { "@type": "Offer", "itemOffered": { "@type": "Service", "name": "Project Consultation" } }
        ]
      }
    }
EOD;

include $path_prefix . 'includes/header.php';
?>

<!-- ===== HERO SECTION (Responsive 2-Column Conversion Layout) ===== -->
    <section id="home" class="relative min-h-[100dvh] flex items-center overflow-hidden hero-bg pt-24 pb-16">

        <!-- Aurora orbs -->
        <div class="aurora-orb aurora-orb-1"></div>
        <div class="aurora-orb aurora-orb-2"></div>
        <div class="aurora-orb aurora-orb-3"></div>
        <div class="aurora-orb aurora-orb-4"></div>

        <!-- Particle canvas -->
        <canvas id="particle-canvas" class="absolute inset-0 w-full h-full pointer-events-none opacity-35"></canvas>

        <!-- Grid overlay -->
        <div class="absolute inset-0 hero-grid-overlay pointer-events-none"></div>

        <!-- Main content -->
        <div class="relative z-10 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-8 items-center">

                <!-- LEFT COLUMN: Value Proposition, CTAs & Stats -->
                <div class="lg:col-span-7 text-center lg:text-left">

                    <!-- Badge -->
                    <div class="animate-logo-pop mb-6 inline-block">
                        <div class="hero-badge">
                            <span class="hero-badge-dot"></span>
                            Est. 2007 &nbsp;&middot;&nbsp; 19+ Years of Engineering Excellence
                        </div>
                    </div>

                    <!-- Headline -->
                    <h1 class="text-4xl sm:text-5xl xl:text-6xl font-black tracking-tight leading-[1.1] animate-fade-up mb-5">
                        <span class="text-white block mb-1">Web, Mobile Apps &amp;</span>
                        <span class="hero-headline">Custom Software Built to Scale</span>
                    </h1>

                    <!-- Subtitle + Rotating tagline -->
                    <p class="text-slate-300 text-base sm:text-lg leading-relaxed max-w-2xl mx-auto lg:mx-0 mb-3 animate-fade-up-delay">
                        <strong class="text-white font-bold">Leena IT Solutions (LITS)</strong> builds high-converting websites, Android &amp; iOS apps, SaaS platforms, and IoT embedded systems for growing businesses across Maharashtra &amp; India.
                    </p>

                    <div class="h-8 flex items-center justify-center lg:justify-start mb-8 animate-fade-up-delay">
                        <span class="inline-block w-2 h-2 rounded-full bg-primary mr-2.5"></span>
                        <p id="hero-tagline"
                            class="text-sm sm:text-base text-slate-300 font-medium italic tagline-fade">
                        </p>
                    </div>

                    <!-- CTAs -->
                    <div class="flex flex-col sm:flex-row gap-3.5 justify-center lg:justify-start items-center animate-fade-up-delay2 mb-10">
                        <a href="/contact" class="btn-hero-primary w-full sm:w-auto justify-center">
                            <i class="fas fa-rocket"></i> Start Your Project
                        </a>
                        <a href="/products" class="btn-hero-secondary w-full sm:w-auto justify-center">
                            <i class="fas fa-layer-group"></i> Explore Our Products
                        </a>
                        <a href="https://wa.me/919096189183?text=Hello%20LITS%2C%20I%20would%20like%20to%20discuss%20a%20project."
                            target="_blank" rel="noopener"
                            class="inline-flex items-center justify-center gap-2 text-emerald-300 hover:text-emerald-200 font-semibold text-sm px-4 py-3 transition-colors">
                            <i class="fab fa-whatsapp text-lg"></i> WhatsApp Us
                        </a>
                    </div>

                    <!-- Stats strip -->
                    <div class="animate-fade-up-delay2 flex justify-center lg:justify-start">
                        <div class="hero-stats">
                            <div class="hero-stat">
                                <span class="hero-stat-num">500+</span>
                                <span class="hero-stat-label">Projects</span>
                            </div>
                            <div class="hero-stat-sep"></div>
                            <div class="hero-stat">
                                <span class="hero-stat-num">19+</span>
                                <span class="hero-stat-label">Years</span>
                            </div>
                            <div class="hero-stat-sep"></div>
                            <div class="hero-stat">
                                <span class="hero-stat-num">5+</span>
                                <span class="hero-stat-label">SaaS Products</span>
                            </div>
                            <div class="hero-stat-sep"></div>
                            <div class="hero-stat">
                                <span class="hero-stat-num">100%</span>
                                <span class="hero-stat-label">Committed</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- RIGHT COLUMN: Orbit Visual Showcase -->
                <div class="lg:col-span-5 flex flex-col items-center justify-center">
                    <div class="orbit-system animate-logo-pop">

                        <!-- Glowing center (logo) -->
                        <div class="orbit-center">
                            <picture class="relative z-10">
                                <source srcset="assets/images/lits_logo.webp" type="image/webp">
                                <img src="lits_logo.png" alt="Leena IT Solutions" width="56" height="56" fetchpriority="high" class="h-14 w-auto">
                            </picture>
                        </div>

                        <!-- Ring 1 — 10 s CW — Web Design -->
                        <div class="orbit-ring orbit-r1">
                            <div class="onode r1-n0">
                                <div class="onode-icon cr1" title="Web Design">
                                    <i class="fas fa-globe"></i>
                                </div>
                            </div>
                        </div>

                        <!-- Ring 2 — 16 s CCW — Mobile App + API -->
                        <div class="orbit-ring orbit-r2">
                            <div class="onode r2-n0">
                                <div class="onode-icon cr2" title="Mobile Apps">
                                    <i class="fas fa-mobile-alt"></i>
                                </div>
                            </div>
                            <div class="onode r2-n1">
                                <div class="onode-icon cr2" title="API Integration">
                                    <i class="fas fa-plug"></i>
                                </div>
                            </div>
                        </div>

                        <!-- Ring 3 — 25 s CW — IoT / SaaS / Web App -->
                        <div class="orbit-ring orbit-r3">
                            <div class="onode r3-n0">
                                <div class="onode-icon cr3" title="Embedded / IoT">
                                    <i class="fas fa-microchip"></i>
                                </div>
                            </div>
                            <div class="onode r3-n1">
                                <div class="onode-icon cr3" title="SaaS Services">
                                    <i class="fas fa-cloud"></i>
                                </div>
                            </div>
                            <div class="onode r3-n2">
                                <div class="onode-icon cr3" title="Web Application">
                                    <i class="fas fa-laptop-code"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Floating capability pills under orbit -->
                    <div class="mt-6 flex flex-wrap justify-center gap-2 max-w-sm animate-fade-up-delay2">
                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-white/5 border border-slate-700 text-slate-300">Laravel &amp; PHP</span>
                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-white/5 border border-slate-700 text-slate-300">Flutter (iOS &amp; Android)</span>
                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-white/5 border border-slate-700 text-slate-300">React &amp; Cloud SaaS</span>
                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-white/5 border border-slate-700 text-slate-300">IoT &amp; Firmware</span>
                    </div>
                </div>

            </div>
        </div>

        <!-- Scroll indicator -->
        <div class="hidden sm:block absolute bottom-4 left-1/2 -translate-x-1/2 animate-bounce z-10">
            <a href="#services" class="flex flex-col items-center gap-0.5 text-slate-400 hover:text-slate-300 transition-colors">
                <span class="text-[8px] tracking-[0.4em] uppercase font-semibold">Scroll</span>
                <i class="fas fa-chevron-down text-sm"></i>
            </a>
        </div>
    </section>

    <!-- ===== TRUSTED BY / CLIENT SECTORS STRIP ===== -->
    <section class="py-10 bg-white border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <p class="text-center text-xs font-extrabold tracking-[0.2em] text-gray-400 uppercase mb-6">
                Trusted Across Industries &amp; Local Enterprises Since 2007
            </p>
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
                <div class="flex items-center justify-center gap-2.5 py-3 px-4 rounded-xl bg-gray-50 border border-gray-100 text-gray-700 font-bold text-sm">
                    <i class="fas fa-desktop text-slate-900"></i> AR Computers
                </div>
                <div class="flex items-center justify-center gap-2.5 py-3 px-4 rounded-xl bg-gray-50 border border-gray-100 text-gray-700 font-bold text-sm">
                    <i class="fas fa-futbol text-slate-900"></i> Cornerstone Turfs
                </div>
                <div class="flex items-center justify-center gap-2.5 py-3 px-4 rounded-xl bg-gray-50 border border-gray-100 text-gray-700 font-bold text-sm">
                    <i class="fas fa-graduation-cap text-slate-900"></i> Sarvodaya Vidyalay
                </div>
                <div class="flex items-center justify-center gap-2.5 py-3 px-4 rounded-xl bg-gray-50 border border-gray-100 text-gray-700 font-bold text-sm">
                    <i class="fas fa-school text-slate-900"></i> Grace Heart School
                </div>
                <div class="flex items-center justify-center gap-2.5 py-3 px-4 rounded-xl bg-gray-50 border border-gray-100 text-gray-700 font-bold text-sm">
                    <i class="fas fa-chalkboard-teacher text-slate-900"></i> GoClass EdTech
                </div>
                <div class="flex items-center justify-center gap-2.5 py-3 px-4 rounded-xl bg-gray-50 border border-gray-100 text-gray-700 font-bold text-sm">
                    <i class="fas fa-industry text-slate-900"></i> MIDC Enterprises
                </div>
            </div>
        </div>
    </section>

    <!-- ===== SERVICES SECTION (Modern Scannable Bento Grid) ===== -->
    <section id="services" class="py-24 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-14">
                <span class="text-slate-900 text-sm font-bold tracking-widest uppercase">What We Do</span>
                <h2 class="text-4xl md:text-5xl font-black text-gray-900 mt-2 mb-4">
                    End-to-End <span class="text-primary">IT Services</span>
                </h2>
                <p class="text-gray-500 text-lg max-w-2xl mx-auto">
                    Everything your business needs under one roof — from customer-facing websites and mobile apps to cloud SaaS and industrial IoT hardware.
                </p>
                <div class="divider-line mt-5 mx-auto"></div>
            </div>

            <!-- Bento Grid: 7 Services -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                <!-- Featured Bento Card (Spans 2 columns on lg) -->
                <a href="services/web-application"
                    class="lg:col-span-2 bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 text-white rounded-3xl p-8 sm:p-10 shadow-xl hover:shadow-2xl hover:-translate-y-1.5 transition-all duration-300 group no-underline relative overflow-hidden flex flex-col justify-between">
                    <div class="deco-circle deco-circle-1"></div>
                    <div class="relative z-10">
                        <div class="flex items-center justify-between gap-4 mb-6">
                            <div class="w-14 h-14 rounded-2xl bg-white/15 backdrop-blur-sm flex items-center justify-center">
                                <i class="fas fa-laptop-code text-2xl text-white"></i>
                            </div>
                            <span class="px-3.5 py-1 rounded-full text-xs font-extrabold uppercase tracking-wider bg-white/15 text-slate-300">
                                Most Popular
                            </span>
                        </div>
                        <h3 class="text-2xl sm:text-3xl font-black mb-3">Custom Web Applications &amp; ERP / CRM</h3>
                        <p class="text-slate-300 leading-relaxed text-sm sm:text-base max-w-2xl mb-6">
                            Powerful, scalable web platforms built with Laravel, React, and MySQL to automate billing, inventory, HR/payroll, customer portals, and multi-branch operations.
                        </p>
                    </div>
                    <div class="relative z-10 flex flex-wrap items-center justify-between gap-4 pt-4 border-t border-white/15">
                        <div class="flex flex-wrap gap-2">
                            <span class="text-xs font-semibold px-3 py-1 rounded-full bg-white/10 text-slate-300">Custom Dashboards</span>
                            <span class="text-xs font-semibold px-3 py-1 rounded-full bg-white/10 text-slate-300">Role-Based Access</span>
                            <span class="text-xs font-semibold px-3 py-1 rounded-full bg-white/10 text-slate-300">Cloud Hosted</span>
                        </div>
                        <span class="inline-flex items-center gap-1.5 text-white text-sm font-bold group-hover:translate-x-1 transition-transform">
                            Explore Service <i class="fas fa-arrow-right"></i>
                        </span>
                    </div>
                </a>

                <!-- Card 2: Website Design -->
                <a href="services/website-design"
                    class="service-card bg-white rounded-3xl p-8 shadow-card hover:shadow-card-hover transition-all duration-300 border border-gray-100 group no-underline flex flex-col justify-between">
                    <div>
                        <div class="icon-box mb-6 group-hover:bg-primary transition-colors">
                            <i class="fas fa-globe text-2xl text-slate-900 group-hover:text-white transition-colors"></i>
                        </div>
                        <h3 class="text-xl font-black text-gray-900 mb-3">Website Design</h3>
                        <p class="text-gray-500 leading-relaxed text-sm">
                            Fast, mobile-responsive, SEO-optimised corporate websites and e-commerce stores crafted to turn visitors into enquiries.
                        </p>
                    </div>
                    <span class="inline-flex items-center gap-1.5 text-slate-900 text-xs font-extrabold uppercase tracking-wider mt-6 group-hover:translate-x-1 transition-transform">
                        Learn More <i class="fas fa-arrow-right"></i>
                    </span>
                </a>

                <!-- Card 3: Mobile Apps -->
                <a href="services/mobile-app"
                    class="service-card bg-white rounded-3xl p-8 shadow-card hover:shadow-card-hover transition-all duration-300 border border-gray-100 group no-underline flex flex-col justify-between">
                    <div>
                        <div class="icon-box mb-6 group-hover:bg-primary transition-colors">
                            <i class="fas fa-mobile-alt text-2xl text-slate-900 group-hover:text-white transition-colors"></i>
                        </div>
                        <h3 class="text-xl font-black text-gray-900 mb-3">Android &amp; iOS Apps</h3>
                        <p class="text-gray-500 leading-relaxed text-sm">
                            High-performance native and Flutter mobile apps with real-time GPS, push notifications, payments, and Play Store / App Store publishing.
                        </p>
                    </div>
                    <span class="inline-flex items-center gap-1.5 text-slate-900 text-xs font-extrabold uppercase tracking-wider mt-6 group-hover:translate-x-1 transition-transform">
                        Learn More <i class="fas fa-arrow-right"></i>
                    </span>
                </a>

                <!-- Card 4: SaaS Services -->
                <a href="services/saas-services"
                    class="service-card bg-white rounded-3xl p-8 shadow-card hover:shadow-card-hover transition-all duration-300 border border-gray-100 group no-underline flex flex-col justify-between">
                    <div>
                        <div class="icon-box mb-6 group-hover:bg-primary transition-colors">
                            <i class="fas fa-cloud text-2xl text-slate-900 group-hover:text-white transition-colors"></i>
                        </div>
                        <h3 class="text-xl font-black text-gray-900 mb-3">SaaS Product Engineering</h3>
                        <p class="text-gray-500 leading-relaxed text-sm">
                            End-to-end multi-tenant SaaS development — from architecture and subscription billing to cloud deployment and scaling.
                        </p>
                    </div>
                    <span class="inline-flex items-center gap-1.5 text-slate-900 text-xs font-extrabold uppercase tracking-wider mt-6 group-hover:translate-x-1 transition-transform">
                        Learn More <i class="fas fa-arrow-right"></i>
                    </span>
                </a>

                <!-- Card 5: API Integration -->
                <a href="services/api-integration"
                    class="service-card bg-white rounded-3xl p-8 shadow-card hover:shadow-card-hover transition-all duration-300 border border-gray-100 group no-underline flex flex-col justify-between">
                    <div>
                        <div class="icon-box mb-6 group-hover:bg-primary transition-colors">
                            <i class="fas fa-plug text-2xl text-slate-900 group-hover:text-white transition-colors"></i>
                        </div>
                        <h3 class="text-xl font-black text-gray-900 mb-3">API Integration</h3>
                        <p class="text-gray-500 leading-relaxed text-sm">
                            Connect Razorpay/PhonePe, WhatsApp Business API, Tally, shipping providers, biometrics, and custom REST APIs seamlessly.
                        </p>
                    </div>
                    <span class="inline-flex items-center gap-1.5 text-slate-900 text-xs font-extrabold uppercase tracking-wider mt-6 group-hover:translate-x-1 transition-transform">
                        Learn More <i class="fas fa-arrow-right"></i>
                    </span>
                </a>

                <!-- Card 6: Embedded Systems -->
                <a href="services/embedded-systems"
                    class="service-card bg-white rounded-3xl p-8 shadow-card hover:shadow-card-hover transition-all duration-300 border border-gray-100 group no-underline flex flex-col justify-between lg:col-span-2">
                    <div class="flex flex-col sm:flex-row sm:items-start gap-6">
                        <div class="icon-box flex-shrink-0 group-hover:bg-primary transition-colors">
                            <i class="fas fa-microchip text-2xl text-slate-900 group-hover:text-white transition-colors"></i>
                        </div>
                        <div>
                            <span class="inline-block text-[11px] font-extrabold uppercase tracking-wider text-slate-900 bg-slate-100 px-3 py-1 rounded-full mb-2">Hardware + Cloud</span>
                            <h3 class="text-xl font-black text-gray-900 mb-2">Embedded Systems &amp; Industrial IoT</h3>
                            <p class="text-gray-500 leading-relaxed text-sm">
                                Microcontroller firmware, sensor telemetry, GPS/GSM trackers, smart controllers, and real-time cloud dashboards built for manufacturers and MIDC industries.
                            </p>
                            <span class="inline-flex items-center gap-1.5 text-slate-900 text-xs font-extrabold uppercase tracking-wider mt-4 group-hover:translate-x-1 transition-transform">
                                Learn More <i class="fas fa-arrow-right"></i>
                            </span>
                        </div>
                    </div>
                </a>

                <!-- Card 7: Project Consultation -->
                <a href="services/project-consultation"
                    class="service-card bg-white rounded-3xl p-8 shadow-card hover:shadow-card-hover transition-all duration-300 border border-gray-100 group no-underline flex flex-col justify-between">
                    <div>
                        <div class="icon-box mb-6 group-hover:bg-primary transition-colors">
                            <i class="fas fa-comments text-2xl text-slate-900 group-hover:text-white transition-colors"></i>
                        </div>
                        <h3 class="text-xl font-black text-gray-900 mb-3">Project Consultation</h3>
                        <p class="text-gray-500 leading-relaxed text-sm">
                            Honest technical guidance on architecture, tech stack, timelines, and budgets — make the right decisions from day one.
                        </p>
                    </div>
                    <span class="inline-flex items-center gap-1.5 text-slate-900 text-xs font-extrabold uppercase tracking-wider mt-6 group-hover:translate-x-1 transition-transform">
                        Book Consultation <i class="fas fa-arrow-right"></i>
                    </span>
                </a>

            </div>
        </div>
    </section>

    <!-- ===== FLAGSHIP PRODUCTS SHOWCASE ===== -->
    <section id="products-showcase" class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-14 gap-6">
                <div>
                    <span class="text-slate-900 text-sm font-bold tracking-widest uppercase">Ready-to-Deploy Platforms</span>
                    <h2 class="text-4xl md:text-5xl font-black text-gray-900 mt-2">
                        Our Flagship <span class="text-primary">Products</span>
                    </h2>
                    <div class="divider-line mt-4"></div>
                </div>
                <a href="/products"
                    class="inline-flex items-center gap-2 self-start md:self-auto bg-slate-100 text-slate-900 hover:bg-slate-900 hover:text-white font-bold px-6 py-3 rounded-full transition-all text-sm">
                    View All 5 Products <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

                <!-- Product 1: Payroll & Attendance -->
                <div class="rounded-3xl border border-gray-100 bg-gray-50/70 p-8 hover:bg-white hover:shadow-xl hover:border-slate-200 transition-all duration-300 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-4 mb-5">
                            <div class="flex items-center gap-3.5">
                                <div class="w-12 h-12 rounded-2xl bg-primary text-white flex items-center justify-center shadow-md">
                                    <i class="fas fa-user-clock text-xl"></i>
                                </div>
                                <div>
                                    <h3 class="text-xl font-black text-gray-900">LITS Payroll &amp; Attendance</h3>
                                    <p class="text-xs font-bold text-slate-900 uppercase tracking-wider">HR &amp; Compliance SaaS</p>
                                </div>
                            </div>
                            <span class="px-3 py-1 rounded-full text-[11px] font-extrabold uppercase bg-emerald-50 text-emerald-700 border border-emerald-200">Live SaaS</span>
                        </div>
                        <p class="text-gray-600 text-sm leading-relaxed mb-5">
                            Automate biometric/mobile attendance, shift rosters, leave approvals, CTC structures, PF/ESIC/TDS compliance, and 1-click payslip generation for Indian SMEs and schools.
                        </p>
                        <div class="flex flex-wrap gap-2 mb-6">
                            <span class="tech-tag text-xs">Biometric &amp; Geo-Attendance</span>
                            <span class="tech-tag text-xs">PF / ESIC / TDS</span>
                            <span class="tech-tag text-xs">Auto Payslips</span>
                        </div>
                    </div>
                    <div class="flex items-center justify-between pt-4 border-t border-gray-200/70">
                        <a href="https://attendance.leenaitsolutions.in" target="_blank" rel="noopener" class="text-slate-900 font-extrabold text-sm hover:underline inline-flex items-center gap-1.5">
                            Try Live Portal <i class="fas fa-external-link-alt text-xs"></i>
                        </a>
                        <a href="/products#payroll" class="text-gray-600 hover:text-slate-900 font-bold text-sm inline-flex items-center gap-1">
                            Features &amp; Plans <i class="fas fa-chevron-right text-xs"></i>
                        </a>
                    </div>
                </div>

                <!-- Product 2: Wheelstr -->
                <div class="rounded-3xl border border-gray-100 bg-gray-50/70 p-8 hover:bg-white hover:shadow-xl hover:border-slate-200 transition-all duration-300 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-4 mb-5">
                            <div class="flex items-center gap-3.5">
                                <div class="w-12 h-12 rounded-2xl bg-primary text-white flex items-center justify-center shadow-md">
                                    <i class="fas fa-car text-xl"></i>
                                </div>
                                <div>
                                    <h3 class="text-xl font-black text-gray-900">Wheelstr</h3>
                                    <p class="text-xs font-bold text-slate-900 uppercase tracking-wider">White-Label Ride-Hailing Platform</p>
                                </div>
                            </div>
                            <span class="px-3 py-1 rounded-full text-[11px] font-extrabold uppercase bg-emerald-50 text-emerald-700 border border-emerald-200">Live Product</span>
                        </div>
                        <p class="text-gray-600 text-sm leading-relaxed mb-5">
                            Launch your own Ola/Uber-style cab or fleet business with branded Passenger &amp; Driver mobile apps, live GPS dispatch, fare wallet, and admin fleet console.
                        </p>
                        <div class="flex flex-wrap gap-2 mb-6">
                            <span class="tech-tag text-xs">Passenger + Driver Apps</span>
                            <span class="tech-tag text-xs">Live GPS Dispatch</span>
                            <span class="tech-tag text-xs">Fleet Admin</span>
                        </div>
                    </div>
                    <div class="flex items-center justify-between pt-4 border-t border-gray-200/70">
                        <a href="https://wheelstr.com" target="_blank" rel="noopener" class="text-slate-900 font-extrabold text-sm hover:underline inline-flex items-center gap-1.5">
                            Visit wheelstr.com <i class="fas fa-external-link-alt text-xs"></i>
                        </a>
                        <a href="/products#wheelstr" class="text-gray-600 hover:text-slate-900 font-bold text-sm inline-flex items-center gap-1">
                            Details <i class="fas fa-chevron-right text-xs"></i>
                        </a>
                    </div>
                </div>

                <!-- Product 3: EatsOnly -->
                <div class="rounded-3xl border border-gray-100 bg-gray-50/70 p-8 hover:bg-white hover:shadow-xl hover:border-slate-200 transition-all duration-300 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-4 mb-5">
                            <div class="flex items-center gap-3.5">
                                <div class="w-12 h-12 rounded-2xl bg-primary text-white flex items-center justify-center shadow-md">
                                    <i class="fas fa-utensils text-xl"></i>
                                </div>
                                <div>
                                    <h3 class="text-xl font-black text-gray-900">EatsOnly</h3>
                                    <p class="text-xs font-bold text-slate-900 uppercase tracking-wider">Direct Restaurant Ordering</p>
                                </div>
                            </div>
                            <span class="px-3 py-1 rounded-full text-[11px] font-extrabold uppercase bg-emerald-50 text-emerald-700 border border-emerald-200">0% Commission</span>
                        </div>
                        <p class="text-gray-600 text-sm leading-relaxed mb-5">
                            Branded online food ordering website, QR table ordering, kitchen display system, and delivery tracking — helping restaurants grow without aggregator commissions.
                        </p>
                        <div class="flex flex-wrap gap-2 mb-6">
                            <span class="tech-tag text-xs">QR Table Ordering</span>
                            <span class="tech-tag text-xs">Kitchen Display</span>
                            <span class="tech-tag text-xs">Direct Payments</span>
                        </div>
                    </div>
                    <div class="flex items-center justify-between pt-4 border-t border-gray-200/70">
                        <a href="https://eatsonly.com" target="_blank" rel="noopener" class="text-slate-900 font-extrabold text-sm hover:underline inline-flex items-center gap-1.5">
                            Visit eatsonly.com <i class="fas fa-external-link-alt text-xs"></i>
                        </a>
                        <a href="/products#eatsonly" class="text-gray-600 hover:text-slate-900 font-bold text-sm inline-flex items-center gap-1">
                            Details <i class="fas fa-chevron-right text-xs"></i>
                        </a>
                    </div>
                </div>

                <!-- Product 4: TheYeshuaa -->
                <div class="rounded-3xl border border-gray-100 bg-gray-50/70 p-8 hover:bg-white hover:shadow-xl hover:border-slate-200 transition-all duration-300 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-4 mb-5">
                            <div class="flex items-center gap-3.5">
                                <div class="w-12 h-12 rounded-2xl bg-primary text-white flex items-center justify-center shadow-md">
                                    <i class="fas fa-users text-xl"></i>
                                </div>
                                <div>
                                    <h3 class="text-xl font-black text-gray-900">TheYeshuaa</h3>
                                    <p class="text-xs font-bold text-slate-900 uppercase tracking-wider">Community &amp; Congregation App</p>
                                </div>
                            </div>
                            <span class="px-3 py-1 rounded-full text-[11px] font-extrabold uppercase bg-emerald-50 text-emerald-700 border border-emerald-200">iOS &amp; Android</span>
                        </div>
                        <p class="text-gray-600 text-sm leading-relaxed mb-5">
                            Dedicated community engagement mobile app featuring live streaming, event calendars, media library, member directory, and instant push notifications.
                        </p>
                        <div class="flex flex-wrap gap-2 mb-6">
                            <span class="tech-tag text-xs">Live Stream</span>
                            <span class="tech-tag text-xs">Events &amp; Media</span>
                            <span class="tech-tag text-xs">Push Alerts</span>
                        </div>
                    </div>
                    <div class="flex items-center justify-between pt-4 border-t border-gray-200/70">
                        <a href="https://theyeshuaa.com" target="_blank" rel="noopener" class="text-slate-900 font-extrabold text-sm hover:underline inline-flex items-center gap-1.5">
                            Visit theyeshuaa.com <i class="fas fa-external-link-alt text-xs"></i>
                        </a>
                        <a href="/products#theyeshuaa" class="text-gray-600 hover:text-slate-900 font-bold text-sm inline-flex items-center gap-1">
                            Details <i class="fas fa-chevron-right text-xs"></i>
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- ===== ABOUT SECTION ===== -->
    <section id="about" class="py-24 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">

                <!-- Left: Text -->
                <div>
                    <span class="text-slate-900 text-sm font-bold tracking-widest uppercase">Who We Are</span>
                    <h2 class="text-4xl md:text-5xl font-black text-gray-900 mt-2 mb-4">
                        About <span class="text-primary">LITS</span>
                    </h2>
                    <div class="divider-line mb-8"></div>

                    <p class="text-gray-600 text-lg leading-relaxed mb-5">
                        Founded in <strong class="text-gray-900">2007</strong> by <strong class="text-gray-900">Sandeep
                            Rathod</strong>, Leena IT Solutions has grown into one of the most trusted technology
                        partners for businesses across Maharashtra and India. With <strong class="text-gray-900">19+ years</strong> of hands-on engineering experience, we bring
                        deep technical expertise and genuine accountability to every project.
                    </p>
                    <p class="text-gray-600 text-lg leading-relaxed mb-10">
                        Whether you need a high-converting business website, a custom ERP/CRM web application, Android &amp; iOS mobile apps, or custom IoT embedded hardware — you work directly with experienced engineers based right here in Ambernath, Thane.
                    </p>

                    <!-- Stats Grid -->
                    <div class="grid grid-cols-2 gap-4">
                        <div
                            class="stat-card bg-white rounded-2xl p-5 text-center border border-slate-200 hover:border-slate-300">
                            <div class="text-3xl font-black text-primary mb-1" id="counter-projects">500+</div>
                            <div class="text-gray-500 text-sm font-semibold">Projects Completed</div>
                        </div>
                        <div
                            class="stat-card bg-white rounded-2xl p-5 text-center border border-slate-200 hover:border-slate-300">
                            <div class="text-3xl font-black text-primary mb-1" id="counter-years">19+</div>
                            <div class="text-gray-500 text-sm font-semibold">Years of Experience</div>
                        </div>
                        <div
                            class="stat-card bg-white rounded-2xl p-5 text-center border border-slate-200 hover:border-slate-300">
                            <div class="text-3xl font-black text-primary mb-1">5+</div>
                            <div class="text-gray-500 text-sm font-semibold">Own SaaS Products</div>
                        </div>
                        <div
                            class="stat-card bg-white rounded-2xl p-5 text-center border border-slate-200 hover:border-slate-300">
                            <div class="text-3xl font-black text-primary mb-1">100%</div>
                            <div class="text-gray-500 text-sm font-semibold">Client Satisfaction</div>
                        </div>
                    </div>
                </div>

                <!-- Right: Visual Card -->
                <div class="relative">
                    <div
                        class="about-card bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 rounded-3xl p-10 text-white shadow-2xl shadow-slate-900/25 relative overflow-hidden">
                        <!-- Decorative circles -->
                        <div class="deco-circle deco-circle-1"></div>
                        <div class="deco-circle deco-circle-2"></div>

                        <div class="relative z-10 text-center">
                            <div class="bg-white rounded-2xl p-4 inline-block mb-6 shadow-xl">
                                <picture>
                                    <source srcset="assets/images/lits_logo.webp" type="image/webp">
                                    <img src="lits_logo.png" alt="Leena IT Solutions" width="80" height="80" loading="lazy" class="h-20 w-auto mx-auto">
                                </picture>
                            </div>
                            <h3 class="text-2xl font-black mb-2">Leena IT Solutions</h3>
                            <p class="text-slate-300 text-sm tracking-widest mb-8 uppercase">Technology . Innovation .
                                Excellence</p>

                            <div class="grid grid-cols-3 gap-3">
                                <div class="bg-white/10 rounded-2xl p-4 backdrop-blur-sm">
                                    <i class="fas fa-globe text-3xl text-slate-300 mb-2 block"></i>
                                    <p class="text-xs text-slate-300 font-semibold">Web Dev</p>
                                </div>
                                <div class="bg-white/10 rounded-2xl p-4 backdrop-blur-sm">
                                    <i class="fas fa-mobile-alt text-3xl text-slate-300 mb-2 block"></i>
                                    <p class="text-xs text-slate-300 font-semibold">Mobile</p>
                                </div>
                                <div class="bg-white/10 rounded-2xl p-4 backdrop-blur-sm">
                                    <i class="fas fa-microchip text-3xl text-slate-300 mb-2 block"></i>
                                    <p class="text-xs text-slate-300 font-semibold">IoT</p>
                                </div>
                                <div class="bg-white/10 rounded-2xl p-4 backdrop-blur-sm">
                                    <i class="fas fa-plug text-3xl text-slate-300 mb-2 block"></i>
                                    <p class="text-xs text-slate-300 font-semibold">APIs</p>
                                </div>
                                <div class="bg-white/10 rounded-2xl p-4 backdrop-blur-sm">
                                    <i class="fas fa-laptop-code text-3xl text-slate-300 mb-2 block"></i>
                                    <p class="text-xs text-slate-300 font-semibold">SaaS</p>
                                </div>
                                <div class="bg-white/10 rounded-2xl p-4 backdrop-blur-sm">
                                    <i class="fas fa-shield-alt text-3xl text-slate-300 mb-2 block"></i>
                                    <p class="text-xs text-slate-300 font-semibold">Quality</p>
                                </div>
                            </div>

                            <div class="mt-8 text-center">
                                <p class="text-slate-300 text-xs font-semibold tracking-widest uppercase">Est. 2007 ·
                                    Ambernath, India</p>
                            </div>
                        </div>
                    </div>
                    <!-- Offset accent blocks -->
                    <div class="absolute -top-4 -right-4 w-20 h-20 bg-slate-100 rounded-2xl -z-10"></div>
                    <div class="absolute -bottom-4 -left-4 w-28 h-28 bg-slate-100 rounded-2xl -z-10"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== CLIENT TESTIMONIALS & SOCIAL PROOF ===== -->
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-14">
                <span class="text-slate-900 text-sm font-bold tracking-widest uppercase">Client Success</span>
                <h2 class="text-4xl md:text-5xl font-black text-gray-900 mt-2 mb-4">
                    Why Businesses <span class="text-primary">Trust LITS</span>
                </h2>
                <p class="text-gray-500 text-lg max-w-2xl mx-auto">
                    Long-term partnerships built on clean engineering, transparent pricing, and fast local support.
                </p>
                <div class="divider-line mt-5 mx-auto"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Testimonial 1 -->
                <div class="bg-gray-50 rounded-3xl p-8 border border-gray-100 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center gap-1 text-amber-400 text-sm mb-4" aria-label="5 out of 5 stars">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        </div>
                        <p class="text-gray-600 text-sm leading-relaxed mb-6">
                            "LITS built our online turf booking website and mobile management system from scratch. Customers book slots effortlessly and our daily operations are completely automated."
                        </p>
                    </div>
                    <div class="flex items-center gap-3 pt-4 border-t border-gray-200/70">
                        <div class="w-10 h-10 rounded-full bg-slate-100 text-slate-900 font-black flex items-center justify-center text-sm">CT</div>
                        <div>
                            <div class="font-black text-gray-900 text-sm">Cornerstone Turfs</div>
                            <div class="text-xs text-gray-500">Sports Booking Web &amp; App</div>
                        </div>
                    </div>
                </div>

                <!-- Testimonial 2 -->
                <div class="bg-gray-50 rounded-3xl p-8 border border-gray-100 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center gap-1 text-amber-400 text-sm mb-4" aria-label="5 out of 5 stars">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        </div>
                        <p class="text-gray-600 text-sm leading-relaxed mb-6">
                            "Their Payroll &amp; Attendance platform simplified our entire staff attendance and monthly salary processing. Whenever we need support, Sandeep and the team respond immediately."
                        </p>
                    </div>
                    <div class="flex items-center gap-3 pt-4 border-t border-gray-200/70">
                        <div class="w-10 h-10 rounded-full bg-slate-100 text-slate-900 font-black flex items-center justify-center text-sm">SV</div>
                        <div>
                            <div class="font-black text-gray-900 text-sm">Sarvodaya Vidyalay</div>
                            <div class="text-xs text-gray-500">School Website &amp; Payroll System</div>
                        </div>
                    </div>
                </div>

                <!-- Testimonial 3 -->
                <div class="bg-gray-50 rounded-3xl p-8 border border-gray-100 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center gap-1 text-amber-400 text-sm mb-4" aria-label="5 out of 5 stars">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        </div>
                        <p class="text-gray-600 text-sm leading-relaxed mb-6">
                            "Working with a seasoned local IT company in Ambernath made all the difference. Clear communication, modern responsive design, and reliable post-launch support."
                        </p>
                    </div>
                    <div class="flex items-center gap-3 pt-4 border-t border-gray-200/70">
                        <div class="w-10 h-10 rounded-full bg-slate-100 text-slate-900 font-black flex items-center justify-center text-sm">AR</div>
                        <div>
                            <div class="font-black text-gray-900 text-sm">AR Computers</div>
                            <div class="text-xs text-gray-500">Retail &amp; Service Portal, Ambernath</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-10 text-center">
                <a href="https://maps.app.goo.gl/xVcCtcweDjD4vSwQA" target="_blank" rel="noopener"
                    class="inline-flex items-center gap-2 text-sm font-bold text-slate-900 hover:text-slate-700 transition-colors">
                    <i class="fas fa-map-marker-alt"></i> View Our Location &amp; Reviews on Google Maps <i class="fas fa-external-link-alt text-xs"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- ===== CONTACT SECTION ===== -->
    <section id="contact" class="py-24 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-14">
                <span class="text-slate-900 text-sm font-bold tracking-widest uppercase">Reach Out</span>
                <h2 class="text-4xl md:text-5xl font-black text-gray-900 mt-2 mb-4">
                    Get In <span class="text-primary">Touch</span>
                </h2>
                <p class="text-gray-500 text-lg">Have a project in mind? Get a free consultation and transparent quote.</p>
                <div class="divider-line mt-5 mx-auto"></div>
            </div>

            <!-- Contact Info Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-12">
                <div
                    class="info-card bg-white rounded-2xl p-7 shadow-lg text-center hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                    <div class="info-icon-box mx-auto mb-4">
                        <i class="fas fa-map-marker-alt text-2xl text-slate-900"></i>
                    </div>
                    <h3 class="font-black text-gray-900 text-base mb-1">Address</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Ambernath, Thane<br>Maharashtra, India</p>
                </div>

                <div
                    class="info-card bg-white rounded-2xl p-7 shadow-lg text-center hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                    <div class="info-icon-box mx-auto mb-4">
                        <i class="fas fa-phone-alt text-2xl text-slate-900"></i>
                    </div>
                    <h3 class="font-black text-gray-900 text-base mb-1">Phone</h3>
                    <a href="tel:+919096189183"
                        class="text-slate-900 font-bold hover:text-slate-700 transition-colors">+91 9096 189183</a>
                </div>

                <div
                    class="info-card bg-white rounded-2xl p-7 shadow-lg text-center hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                    <div class="info-icon-box mx-auto mb-4">
                        <i class="fas fa-envelope text-2xl text-slate-900"></i>
                    </div>
                    <h3 class="font-black text-gray-900 text-base mb-1">Email</h3>
                    <a href="mailto:leenaitsolutions@gmail.com"
                        class="text-slate-900 font-bold hover:text-slate-700 transition-colors text-sm break-all">leenaitsolutions@gmail.com</a>
                </div>
            </div>

            <!-- Form + Map -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-14">

                <!-- Contact Form -->
                <div class="bg-white rounded-2xl p-8 shadow-lg">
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
                            <input type="email" id="form-email" required placeholder="your@email.com"
                                class="form-input">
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
                            <textarea id="form-message" required rows="4" placeholder="Tell us about your project..."
                                class="form-input resize-none"></textarea>
                        </div>
                        <button type="submit" id="submit-btn" disabled
                            class="w-full bg-primary text-white font-bold py-4 px-8 rounded-xl hover:bg-primary-d transition-all transform hover:scale-[1.02] shadow-lg shadow-slate-900/10 disabled:bg-slate-200 disabled:text-slate-500 disabled:shadow-none disabled:cursor-not-allowed disabled:hover:scale-100 flex items-center justify-center gap-2 text-base">
                            <i class="fas fa-lock"></i>
                            <span>Verify WhatsApp OTP to Send Message</span>
                        </button>
                        <div id="form-status" class="hidden text-center py-3 px-4 rounded-xl font-semibold text-sm">
                        </div>
                    </form>
                </div>

                <!-- Google Maps -->
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden min-h-[400px]">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3767.691750089862!2d73.17993481091892!3d19.2086612819485!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be79384130b3803%3A0x61a31096dee8d260!2sLITS%20%7C%20Website%20designing%20%7C%20Android%2C%20iOS%20App%20%7C%20eCommerce%20website!5e0!3m2!1sen!2sin!4v1775319444958!5m2!1sen!2sin"
                        width="100%" height="100%" style="border:0; min-height:400px; display:block;" allowfullscreen=""
                        loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                        title="Leena IT Solutions Location — Ambernath, Thane">
                    </iframe>
                </div>
            </div>


            <!-- Social Media -->
            <div class="text-center">
                <h3 class="text-2xl font-black text-gray-900 mb-6">Connect With Us</h3>
                <div class="flex justify-center gap-5 flex-wrap">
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
                        <span class="hidden sm:inline font-semibold text-sm">Maps</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

<?php include $path_prefix . 'includes/footer.php'; ?>
