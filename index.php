<?php
$page_name = "home";
$path_prefix = "";
$page_title = 'Leena IT Solutions | Web Design, App Development & Embedded Systems — Ambernath, Thane';
$page_desc = 'Leena IT Solutions (LITS) — Trusted IT company since 2007. Expert in Website Design, Web Applications, API Integration, Android/iOS Apps, SaaS & Embedded Systems. Based in Ambernath, Thane, Maharashtra, India.';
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
      "image": "https://www.leenaitsolutions.in/lits_logo.png",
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

<!-- ===== HERO SECTION ===== -->
    <section id="home" class="relative min-h-screen flex items-center justify-center overflow-hidden hero-bg">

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
        <div class="relative z-10 w-full max-w-6xl mx-auto px-4 sm:px-8 pt-20 pb-16 flex flex-col items-center text-center">

            <!-- Badge -->
            <div class="animate-logo-pop mb-6">
                <div class="hero-badge">
                    <span class="hero-badge-dot"></span>
                    Est. 2007 &nbsp;&middot;&nbsp; Ambernath, Maharashtra
                </div>
            </div>

            <!-- ── ORBIT SYSTEM ── -->
            <div class="orbit-system animate-logo-pop mb-4">

                <!-- Glowing center (logo) -->
                <div class="orbit-center">
                    <img src="lits_logo.png" alt="Leena IT Solutions" class="h-14 w-auto relative z-10">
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
            <!-- ── / ORBIT SYSTEM ── -->

            <!-- Headline -->
            <h1 class="text-4xl sm:text-5xl md:text-6xl lg:text-7xl font-black tracking-tight leading-none animate-fade-up mb-3">
                <span class="hero-headline">Leena IT Solutions</span>
            </h1>
            <p class="text-purple-400 text-[0.65rem] tracking-[0.5em] font-bold uppercase mb-5 animate-fade-up-delay">
                &mdash;&ensp;LITS&ensp;&mdash;
            </p>

            <!-- Rotating tagline -->
            <div class="h-9 sm:h-11 flex items-center justify-center mb-7 animate-fade-up-delay">
                <p id="hero-tagline"
                    class="text-base sm:text-xl text-purple-100/85 font-light italic max-w-lg leading-relaxed tagline-fade">
                </p>
            </div>

            <!-- Stats strip -->
            <div class="animate-fade-up-delay mb-8">
                <div class="hero-stats">
                    <div class="hero-stat">
                        <span class="hero-stat-num">500+</span>
                        <span class="hero-stat-label">Projects</span>
                    </div>
                    <div class="hero-stat-sep"></div>
                    <div class="hero-stat">
                        <span class="hero-stat-num">17+</span>
                        <span class="hero-stat-label">Years</span>
                    </div>
                    <div class="hero-stat-sep"></div>
                    <div class="hero-stat">
                        <span class="hero-stat-num">7</span>
                        <span class="hero-stat-label">Services</span>
                    </div>
                    <div class="hero-stat-sep"></div>
                    <div class="hero-stat">
                        <span class="hero-stat-num">100%</span>
                        <span class="hero-stat-label">Committed</span>
                    </div>
                </div>
            </div>

            <!-- CTAs -->
            <div class="flex flex-col sm:flex-row gap-3 sm:gap-4 justify-center items-center animate-fade-up-delay2">
                <a href="contact" class="btn-hero-primary">
                    <i class="fas fa-rocket"></i> Start Your Project
                </a>
                <a href="#services" class="btn-hero-secondary">
                    <i class="fas fa-th-large"></i> Our Services
                </a>
            </div>
        </div>

        <!-- Scroll indicator -->
        <div class="absolute bottom-5 left-1/2 -translate-x-1/2 animate-bounce z-10">
            <a href="#services" class="flex flex-col items-center gap-0.5 text-purple-400/50 hover:text-purple-300/80 transition-colors">
                <span class="text-[8px] tracking-[0.4em] uppercase font-semibold">Scroll</span>
                <i class="fas fa-chevron-down text-sm"></i>
            </a>
        </div>
    </section>

    <!-- ===== SERVICES SECTION ===== -->
    <section id="services" class="py-24 bg-gray-50 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-14">
                <span class="text-primary text-sm font-bold tracking-widest uppercase">What We Do</span>
                <h2 class="text-4xl md:text-5xl font-black text-gray-900 mt-2 mb-4">
                    Our <span class="text-primary">Services</span>
                </h2>
                <p class="text-gray-500 text-lg max-w-xl mx-auto">Comprehensive technology solutions tailored to drive
                    your business forward</p>
                <div class="divider-line mt-5 mx-auto"></div>
            </div>
        </div>

        <!-- Infinite Carousel — full width -->
        <div class="carousel-mask overflow-hidden">
            <div class="services-track flex gap-6 px-6" id="services-track">

                <a href="services/website-design"
                    class="service-card flex-shrink-0 w-72 md:w-80 bg-white rounded-2xl p-8 shadow-card hover:shadow-card-hover transition-all duration-300 border border-gray-100 group cursor-pointer no-underline">
                    <div class="icon-box mb-6 group-hover:bg-primary transition-colors">
                        <i class="fas fa-globe text-2xl text-primary group-hover:text-white transition-colors"></i>
                    </div>
                    <h3 class="text-xl font-black text-gray-900 mb-3">Website Design</h3>
                    <p class="text-gray-500 leading-relaxed text-sm">Stunning, responsive websites that captivate your
                        audience and drive conversions with modern UI/UX design.</p>
                    <span class="inline-flex items-center gap-1 text-primary text-xs font-bold mt-4">Learn More <i class="fas fa-arrow-right"></i></span>
                </a>

                <a href="services/web-application"
                    class="service-card flex-shrink-0 w-72 md:w-80 bg-white rounded-2xl p-8 shadow-card hover:shadow-card-hover transition-all duration-300 border border-gray-100 group cursor-pointer no-underline">
                    <div class="icon-box mb-6 group-hover:bg-primary transition-colors">
                        <i class="fas fa-laptop-code text-2xl text-primary group-hover:text-white transition-colors"></i>
                    </div>
                    <h3 class="text-xl font-black text-gray-900 mb-3">Web Application</h3>
                    <p class="text-gray-500 leading-relaxed text-sm">Powerful, scalable web applications built with
                        cutting-edge technologies to streamline your business operations.</p>
                    <span class="inline-flex items-center gap-1 text-primary text-xs font-bold mt-4">Learn More <i class="fas fa-arrow-right"></i></span>
                </a>

                <a href="services/api-integration"
                    class="service-card flex-shrink-0 w-72 md:w-80 bg-white rounded-2xl p-8 shadow-card hover:shadow-card-hover transition-all duration-300 border border-gray-100 group cursor-pointer no-underline">
                    <div class="icon-box mb-6 group-hover:bg-primary transition-colors">
                        <i class="fas fa-plug text-2xl text-primary group-hover:text-white transition-colors"></i>
                    </div>
                    <h3 class="text-xl font-black text-gray-900 mb-3">API Integration</h3>
                    <p class="text-gray-500 leading-relaxed text-sm">Seamless API integrations connecting your systems
                        and third-party services for enhanced functionality and automation.</p>
                    <span class="inline-flex items-center gap-1 text-primary text-xs font-bold mt-4">Learn More <i class="fas fa-arrow-right"></i></span>
                </a>

                <a href="services/mobile-app"
                    class="service-card flex-shrink-0 w-72 md:w-80 bg-white rounded-2xl p-8 shadow-card hover:shadow-card-hover transition-all duration-300 border border-gray-100 group cursor-pointer no-underline">
                    <div class="icon-box mb-6 group-hover:bg-primary transition-colors">
                        <i class="fas fa-mobile-alt text-2xl text-primary group-hover:text-white transition-colors"></i>
                    </div>
                    <h3 class="text-xl font-black text-gray-900 mb-3">Android / iOS App</h3>
                    <p class="text-gray-500 leading-relaxed text-sm">Native and cross-platform mobile applications
                        delivering exceptional user experiences on every device.</p>
                    <span class="inline-flex items-center gap-1 text-primary text-xs font-bold mt-4">Learn More <i class="fas fa-arrow-right"></i></span>
                </a>

                <a href="services/embedded-systems"
                    class="service-card flex-shrink-0 w-72 md:w-80 bg-white rounded-2xl p-8 shadow-card hover:shadow-card-hover transition-all duration-300 border border-gray-100 group cursor-pointer no-underline">
                    <div class="icon-box mb-6 group-hover:bg-primary transition-colors">
                        <i class="fas fa-microchip text-2xl text-primary group-hover:text-white transition-colors"></i>
                    </div>
                    <h3 class="text-xl font-black text-gray-900 mb-3">Embedded Systems</h3>
                    <p class="text-gray-500 leading-relaxed text-sm">Specialized embedded system development for IoT
                        devices, industrial automation, and hardware-software integration.</p>
                    <span class="inline-flex items-center gap-1 text-primary text-xs font-bold mt-4">Learn More <i class="fas fa-arrow-right"></i></span>
                </a>

                <a href="services/saas-services"
                    class="service-card flex-shrink-0 w-72 md:w-80 bg-white rounded-2xl p-8 shadow-card hover:shadow-card-hover transition-all duration-300 border border-gray-100 group cursor-pointer no-underline">
                    <div class="icon-box mb-6 group-hover:bg-primary transition-colors">
                        <i class="fas fa-cloud text-2xl text-primary group-hover:text-white transition-colors"></i>
                    </div>
                    <h3 class="text-xl font-black text-gray-900 mb-3">SaaS Services</h3>
                    <p class="text-gray-500 leading-relaxed text-sm">Cloud-based SaaS product development — from
                        architecture and multi-tenancy design to subscription billing and deployment.</p>
                    <span class="inline-flex items-center gap-1 text-primary text-xs font-bold mt-4">Learn More <i class="fas fa-arrow-right"></i></span>
                </a>

                <a href="services/project-consultation"
                    class="service-card flex-shrink-0 w-72 md:w-80 bg-white rounded-2xl p-8 shadow-card hover:shadow-card-hover transition-all duration-300 border border-gray-100 group cursor-pointer no-underline">
                    <div class="icon-box mb-6 group-hover:bg-primary transition-colors">
                        <i class="fas fa-comments text-2xl text-primary group-hover:text-white transition-colors"></i>
                    </div>
                    <h3 class="text-xl font-black text-gray-900 mb-3">Project Consultation</h3>
                    <p class="text-gray-500 leading-relaxed text-sm">Expert technology consultation to define scope,
                        architecture, timelines and budgets — helping you make the right decisions from day one.</p>
                    <span class="inline-flex items-center gap-1 text-primary text-xs font-bold mt-4">Learn More <i class="fas fa-arrow-right"></i></span>
                </a>

            </div>
        </div>
    </section>

    <!-- ===== ABOUT SECTION ===== -->
    <section id="about" class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">

                <!-- Left: Text -->
                <div>
                    <span class="text-primary text-sm font-bold tracking-widest uppercase">Who We Are</span>
                    <h2 class="text-4xl md:text-5xl font-black text-gray-900 mt-2 mb-4">
                        About <span class="text-primary">LITS</span>
                    </h2>
                    <div class="divider-line mb-8"></div>

                    <p class="text-gray-600 text-lg leading-relaxed mb-5">
                        Founded in <strong class="text-gray-900">2007</strong> by <strong class="text-gray-900">Sandeep
                            Rathod</strong>, Leena IT Solutions has grown into one of the most trusted technology
                        partners for businesses across India. With nearly two decades of hands-on experience, we bring
                        deep expertise and genuine passion to every project we undertake.
                    </p>
                    <p class="text-gray-600 text-lg leading-relaxed mb-10">
                        From eye-catching websites and scalable web applications to mobile apps and cutting-edge
                        embedded systems — our team delivers end-to-end technology solutions that create real,
                        measurable impact for your business.
                    </p>

                    <!-- Stats Grid -->
                    <div class="grid grid-cols-2 gap-4">
                        <div
                            class="stat-card bg-purple-50 rounded-2xl p-5 text-center border border-purple-100 hover:border-purple-300">
                            <div class="text-3xl font-black text-primary mb-1" id="counter-projects">0</div>
                            <div class="text-gray-500 text-sm font-semibold">Projects Completed</div>
                        </div>
                        <div
                            class="stat-card bg-purple-50 rounded-2xl p-5 text-center border border-purple-100 hover:border-purple-300">
                            <div class="text-3xl font-black text-primary mb-1" id="counter-years">0</div>
                            <div class="text-gray-500 text-sm font-semibold">Years of Experience</div>
                        </div>
                        <div
                            class="stat-card bg-purple-50 rounded-2xl p-5 text-center border border-purple-100 hover:border-purple-300">
                            <div class="text-3xl font-black text-primary mb-1">7</div>
                            <div class="text-gray-500 text-sm font-semibold">Core Services</div>
                        </div>
                        <div
                            class="stat-card bg-purple-50 rounded-2xl p-5 text-center border border-purple-100 hover:border-purple-300">
                            <div class="text-3xl font-black text-primary mb-1">100%</div>
                            <div class="text-gray-500 text-sm font-semibold">Client Satisfaction</div>
                        </div>
                    </div>
                </div>

                <!-- Right: Visual Card -->
                <div class="relative">
                    <div
                        class="about-card bg-gradient-to-br from-primary to-purple-900 rounded-3xl p-10 text-white shadow-2xl shadow-purple-900/40 relative overflow-hidden">
                        <!-- Decorative circles -->
                        <div class="deco-circle deco-circle-1"></div>
                        <div class="deco-circle deco-circle-2"></div>

                        <div class="relative z-10 text-center">
                            <div class="bg-white rounded-2xl p-4 inline-block mb-6 shadow-xl">
                                <img src="lits_logo.png" alt="Leena IT Solutions" class="h-20 w-auto mx-auto">
                            </div>
                            <h3 class="text-2xl font-black mb-2">Leena IT Solutions</h3>
                            <p class="text-purple-200 text-sm tracking-widest mb-8 uppercase">Technology . Innovation .
                                Excellence</p>

                            <div class="grid grid-cols-3 gap-3">
                                <div class="bg-white/10 rounded-2xl p-4 backdrop-blur-sm">
                                    <i class="fas fa-globe text-3xl text-purple-300 mb-2 block"></i>
                                    <p class="text-xs text-purple-200 font-semibold">Web Dev</p>
                                </div>
                                <div class="bg-white/10 rounded-2xl p-4 backdrop-blur-sm">
                                    <i class="fas fa-mobile-alt text-3xl text-purple-300 mb-2 block"></i>
                                    <p class="text-xs text-purple-200 font-semibold">Mobile</p>
                                </div>
                                <div class="bg-white/10 rounded-2xl p-4 backdrop-blur-sm">
                                    <i class="fas fa-microchip text-3xl text-purple-300 mb-2 block"></i>
                                    <p class="text-xs text-purple-200 font-semibold">IoT</p>
                                </div>
                                <div class="bg-white/10 rounded-2xl p-4 backdrop-blur-sm">
                                    <i class="fas fa-plug text-3xl text-purple-300 mb-2 block"></i>
                                    <p class="text-xs text-purple-200 font-semibold">APIs</p>
                                </div>
                                <div class="bg-white/10 rounded-2xl p-4 backdrop-blur-sm">
                                    <i class="fas fa-laptop-code text-3xl text-purple-300 mb-2 block"></i>
                                    <p class="text-xs text-purple-200 font-semibold">Apps</p>
                                </div>
                                <div class="bg-white/10 rounded-2xl p-4 backdrop-blur-sm">
                                    <i class="fas fa-shield-alt text-3xl text-purple-300 mb-2 block"></i>
                                    <p class="text-xs text-purple-200 font-semibold">Quality</p>
                                </div>
                            </div>

                            <div class="mt-8 text-center">
                                <p class="text-purple-200 text-xs font-semibold tracking-widest uppercase">Est. 2007 ·
                                    Ambernath, India</p>
                            </div>
                        </div>
                    </div>
                    <!-- Offset accent blocks -->
                    <div class="absolute -top-4 -right-4 w-20 h-20 bg-purple-100 rounded-2xl -z-10"></div>
                    <div class="absolute -bottom-4 -left-4 w-28 h-28 bg-purple-50 rounded-2xl -z-10"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== CONTACT SECTION ===== -->
    <section id="contact" class="py-24 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-14">
                <span class="text-primary text-sm font-bold tracking-widest uppercase">Reach Out</span>
                <h2 class="text-4xl md:text-5xl font-black text-gray-900 mt-2 mb-4">
                    Get In <span class="text-primary">Touch</span>
                </h2>
                <p class="text-gray-500 text-lg">Have a project in mind? We'd love to hear from you.</p>
                <div class="divider-line mt-5 mx-auto"></div>
            </div>

            <!-- Contact Info Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-12">
                <div
                    class="info-card bg-white rounded-2xl p-7 shadow-lg text-center hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                    <div class="info-icon-box mx-auto mb-4">
                        <i class="fas fa-map-marker-alt text-2xl text-primary"></i>
                    </div>
                    <h3 class="font-black text-gray-900 text-base mb-1">Address</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Ambernath, Thane<br>Maharashtra, India</p>
                </div>

                <div
                    class="info-card bg-white rounded-2xl p-7 shadow-lg text-center hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                    <div class="info-icon-box mx-auto mb-4">
                        <i class="fas fa-phone-alt text-2xl text-primary"></i>
                    </div>
                    <h3 class="font-black text-gray-900 text-base mb-1">Phone</h3>
                    <a href="tel:+919096189183"
                        class="text-primary font-bold hover:text-primary-d transition-colors">+91 9096 189183</a>
                </div>

                <div
                    class="info-card bg-white rounded-2xl p-7 shadow-lg text-center hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                    <div class="info-icon-box mx-auto mb-4">
                        <i class="fas fa-envelope text-2xl text-primary"></i>
                    </div>
                    <h3 class="font-black text-gray-900 text-base mb-1">Email</h3>
                    <a href="mailto:leenaitsolutions@gmail.com"
                        class="text-primary font-bold hover:text-primary-d transition-colors text-sm break-all">leenaitsolutions@gmail.com</a>
                </div>
            </div>

            <!-- Form + Map -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-14">

                <!-- Contact Form -->
                <div class="bg-white rounded-2xl p-8 shadow-lg">
                    <h3 class="text-2xl font-black text-gray-900 mb-7 flex items-center gap-2">
                        <i class="fas fa-paper-plane text-primary text-xl"></i> Send a Message
                    </h3>
                    <form id="contact-form" class="space-y-5" novalidate>
                        <!-- Honeypot anti-spam field -->
                        <div class="hidden" aria-hidden="true">
                            <label for="form-website">Website</label>
                            <input type="text" id="form-website" name="website" tabindex="-1" autocomplete="off">
                        </div>
                        <div>
                            <label for="form-name" class="form-label">Full Name <span class="text-primary">*</span></label>
                            <input type="text" id="form-name" required placeholder="Your full name" class="form-input">
                        </div>
                        <div>
                            <label for="form-email" class="form-label">Email Address <span class="text-primary">*</span></label>
                            <input type="email" id="form-email" required placeholder="your@email.com"
                                class="form-input">
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="form-phone" class="form-label">Phone Number</label>
                                <input type="tel" id="form-phone" placeholder="+91 XXXXX XXXXX" class="form-input">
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
                        </div>
                        <div>
                            <label for="form-message" class="form-label">Message <span class="text-primary">*</span></label>
                            <textarea id="form-message" required rows="4" placeholder="Tell us about your project..."
                                class="form-input resize-none"></textarea>
                        </div>
                        <button type="submit" id="submit-btn"
                            class="w-full bg-primary text-white font-bold py-4 px-8 rounded-xl hover:bg-primary-d transition-all transform hover:scale-[1.02] shadow-lg shadow-purple-200 flex items-center justify-center gap-2 text-base">
                            <i class="fas fa-paper-plane"></i>
                            <span>Send Message</span>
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
                <div class="flex justify-center gap-5">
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
