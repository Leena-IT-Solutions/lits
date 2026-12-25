<?php
$page_name = "about";
$path_prefix = "";
$page_title = 'About Us | Leena IT Solutions — IT Company Since 2007, Ambernath, Thane';
$page_desc = 'Learn about Leena IT Solutions (LITS) — an IT company founded in 2007 by Sandeep Rathod in Ambernath, Thane. 500+ projects, 19+ years of expertise in web design, mobile apps, and embedded systems across Maharashtra.';
$page_keywords = 'about Leena IT Solutions, LITS Ambernath, IT company Thane, web development company Maharashtra, Sandeep Rathod, IT company since 2007, technology company Ambernath';
$canonical_url = 'https://www.leenaitsolutions.in/about';
$schema_json = <<<'EOD'
{
      "@context": "https://schema.org",
      "@type": "AboutPage",
      "name": "About Leena IT Solutions",
      "url": "https://www.leenaitsolutions.in/about",
      "breadcrumb": {
        "@type": "BreadcrumbList",
        "itemListElement": [
          {"@type": "ListItem", "position": 1, "name": "Home", "item": "https://www.leenaitsolutions.in"},
          {"@type": "ListItem", "position": 2, "name": "About", "item": "https://www.leenaitsolutions.in/about"}
        ]
      },
      "mainEntity": {
        "@type": "LocalBusiness",
        "name": "Leena IT Solutions",
        "foundingDate": "2007",
        "founder": {"@type": "Person", "name": "Sandeep Rathod"},
        "address": {
          "@type": "PostalAddress",
          "addressLocality": "Ambernath",
          "addressRegion": "Maharashtra",
          "postalCode": "421501",
          "addressCountry": "IN"
        },
        "telephone": "+919096189183",
        "email": "leenaitsolutions@gmail.com"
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
                <span>About Us</span>
            </nav>
            <span class="text-slate-900 text-sm font-bold tracking-widest uppercase">Who We Are</span>
            <h1 class="text-4xl md:text-5xl font-black text-gray-900 mt-2 mb-4">
                About <span class="text-primary">Leena IT Solutions</span>
            </h1>
            <p class="text-gray-500 text-lg max-w-2xl">Trusted IT partner since 2007, delivering innovative technology solutions to businesses across Ambernath, Thane, and Maharashtra.</p>
        </div>
    </section>

    <!-- ===== STORY SECTION ===== -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div>
                    <span class="text-slate-900 text-sm font-bold tracking-widest uppercase">Our Story</span>
                    <h2 class="text-3xl md:text-4xl font-black text-gray-900 mt-2 mb-4">
                        Nearly Two Decades of <span class="text-primary">Digital Excellence</span>
                    </h2>
                    <div class="divider-line mb-8"></div>
                    <p class="text-gray-600 text-lg leading-relaxed mb-5">
                        Founded in <strong class="text-gray-900">2007</strong> by <strong class="text-gray-900">Sandeep Rathod</strong>, Leena IT Solutions (LITS) was born with a single mission — to make world-class technology accessible to every business in India.
                    </p>
                    <p class="text-gray-600 leading-relaxed mb-5">
                        Starting from Ambernath, Thane, we've grown into one of the most trusted IT partners across Maharashtra, delivering over 500 projects for clients ranging from local startups to established enterprises.
                    </p>
                    <p class="text-gray-600 leading-relaxed mb-8">
                        From eye-catching websites and powerful web applications to mobile apps, API integrations, and cutting-edge embedded systems — we bring deep expertise and genuine passion to every project we undertake.
                    </p>
                    <a href="contact" class="inline-flex items-center gap-2 bg-primary text-white font-bold px-8 py-3.5 rounded-full hover:bg-primary-d transition-all shadow-lg shadow-slate-900/10">
                        <i class="fas fa-rocket"></i> Work With Us
                    </a>
                </div>
                <div class="relative">
                    <div class="about-card bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 rounded-3xl p-10 text-white shadow-2xl shadow-slate-900/25 relative overflow-hidden">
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
                            <p class="text-slate-300 text-sm tracking-widest mb-8 uppercase">Technology · Innovation · Excellence</p>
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
                                    <p class="text-xs text-slate-300 font-semibold">Apps</p>
                                </div>
                                <div class="bg-white/10 rounded-2xl p-4 backdrop-blur-sm">
                                    <i class="fas fa-shield-alt text-3xl text-slate-300 mb-2 block"></i>
                                    <p class="text-xs text-slate-300 font-semibold">Quality</p>
                                </div>
                            </div>
                            <p class="text-slate-300 text-xs font-semibold tracking-widest uppercase mt-8">Est. 2007 · Ambernath, India</p>
                        </div>
                    </div>
                    <div class="absolute -top-4 -right-4 w-20 h-20 bg-slate-100 rounded-2xl -z-10"></div>
                    <div class="absolute -bottom-4 -left-4 w-28 h-28 bg-slate-100 rounded-2xl -z-10"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== STATS ===== -->
    <section id="about" class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <div class="stat-card bg-white rounded-2xl p-6 text-center border border-slate-200 hover:border-slate-300 shadow-sm">
                    <div class="text-4xl font-black text-primary mb-1" id="counter-projects">500+</div>
                    <div class="text-gray-500 text-sm font-semibold">Projects Completed</div>
                </div>
                <div class="stat-card bg-white rounded-2xl p-6 text-center border border-slate-200 hover:border-slate-300 shadow-sm">
                    <div class="text-4xl font-black text-primary mb-1" id="counter-years">19+</div>
                    <div class="text-gray-500 text-sm font-semibold">Years of Experience</div>
                </div>
                <div class="stat-card bg-white rounded-2xl p-6 text-center border border-slate-200 hover:border-slate-300 shadow-sm">
                    <div class="text-4xl font-black text-primary mb-1">7</div>
                    <div class="text-gray-500 text-sm font-semibold">Core Services</div>
                </div>
                <div class="stat-card bg-white rounded-2xl p-6 text-center border border-slate-200 hover:border-slate-300 shadow-sm">
                    <div class="text-4xl font-black text-primary mb-1">100%</div>
                    <div class="text-gray-500 text-sm font-semibold">Client Satisfaction</div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== VALUES ===== -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-14">
                <span class="text-slate-900 text-sm font-bold tracking-widest uppercase">What Drives Us</span>
                <h2 class="text-3xl md:text-4xl font-black text-gray-900 mt-2 mb-4">Our <span class="text-primary">Core Values</span></h2>
                <div class="divider-line mx-auto mt-4"></div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="feature-card text-center">
                    <div class="feature-icon mx-auto"><i class="fas fa-handshake text-xl text-slate-900"></i></div>
                    <h3 class="text-lg font-black text-gray-900 mb-2">Client First</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Every decision we make is guided by what's best for our clients. Your success is our success.</p>
                </div>
                <div class="feature-card text-center">
                    <div class="feature-icon mx-auto"><i class="fas fa-medal text-xl text-slate-900"></i></div>
                    <h3 class="text-lg font-black text-gray-900 mb-2">Quality Delivery</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">We never compromise on quality. Every line of code, every design element meets our high standards.</p>
                </div>
                <div class="feature-card text-center">
                    <div class="feature-icon mx-auto"><i class="fas fa-lightbulb text-xl text-slate-900"></i></div>
                    <h3 class="text-lg font-black text-gray-900 mb-2">Innovation</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">We stay current with the latest technologies to build future-proof solutions for your business.</p>
                </div>
                <div class="feature-card text-center">
                    <div class="feature-icon mx-auto"><i class="fas fa-clock text-xl text-slate-900"></i></div>
                    <h3 class="text-lg font-black text-gray-900 mb-2">On-Time Delivery</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">We respect your timeline. Projects are delivered on schedule without cutting corners.</p>
                </div>
                <div class="feature-card text-center">
                    <div class="feature-icon mx-auto"><i class="fas fa-comments text-xl text-slate-900"></i></div>
                    <h3 class="text-lg font-black text-gray-900 mb-2">Clear Communication</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">No jargon, no surprises. We keep you informed at every stage of the project.</p>
                </div>
                <div class="feature-card text-center">
                    <div class="feature-icon mx-auto"><i class="fas fa-shield-alt text-xl text-slate-900"></i></div>
                    <h3 class="text-lg font-black text-gray-900 mb-2">Long-term Support</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">We build lasting partnerships. Our support doesn't end at project delivery.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== WHY AMBERNATH ===== -->
    <section class="py-16 bg-gray-50">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <span class="text-slate-900 text-sm font-bold tracking-widest uppercase">Local Expertise</span>
            <h2 class="text-3xl md:text-4xl font-black text-gray-900 mt-2 mb-4">Serving <span class="text-primary">Ambernath, Thane & Beyond</span></h2>
            <p class="text-gray-500 text-lg leading-relaxed max-w-3xl mx-auto mb-10">
                Based in Ambernath, Thane District, we proudly serve businesses across the Mumbai Metropolitan Region — from local shops in Ulhasnagar and Badlapur to enterprises in Thane city and Mumbai. Our deep local roots mean we understand the unique needs of businesses in this region.
            </p>
            <div class="flex flex-wrap justify-center gap-3">
                <span class="tech-tag"><i class="fas fa-map-marker-alt text-slate-900 text-xs"></i> Ambernath</span>
                <span class="tech-tag"><i class="fas fa-map-marker-alt text-slate-900 text-xs"></i> Thane</span>
                <span class="tech-tag"><i class="fas fa-map-marker-alt text-slate-900 text-xs"></i> Ulhasnagar</span>
                <span class="tech-tag"><i class="fas fa-map-marker-alt text-slate-900 text-xs"></i> Badlapur</span>
                <span class="tech-tag"><i class="fas fa-map-marker-alt text-slate-900 text-xs"></i> Kalyan</span>
                <span class="tech-tag"><i class="fas fa-map-marker-alt text-slate-900 text-xs"></i> Dombivli</span>
                <span class="tech-tag"><i class="fas fa-map-marker-alt text-slate-900 text-xs"></i> Mumbai</span>
                <span class="tech-tag"><i class="fas fa-map-marker-alt text-slate-900 text-xs"></i> Navi Mumbai</span>
                <span class="tech-tag"><i class="fas fa-map-marker-alt text-slate-900 text-xs"></i> Pune</span>
            </div>
        </div>
    </section>

    <!-- ===== CTA ===== -->
    <section class="py-20 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="cta-banner p-10 md:p-14 text-center relative z-10">
                <h2 class="text-3xl md:text-4xl font-black text-white mb-4">Ready to Build Something Great?</h2>
                <p class="text-slate-300 text-lg mb-8">Let's discuss your project and create a solution that drives real results for your business.</p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="contact" class="inline-flex items-center gap-2 bg-white text-slate-900 font-bold px-9 py-4 rounded-full hover:bg-slate-100 transition-all shadow-lg text-base">
                        <i class="fas fa-paper-plane"></i> Get In Touch
                    </a>
                    <a href="tel:+919096189183" class="inline-flex items-center gap-2 border-2 border-white/40 text-white font-semibold px-9 py-4 rounded-full hover:bg-white/10 transition-all text-base">
                        <i class="fas fa-phone-alt"></i> Call Us Now
                    </a>
                </div>
            </div>
        </div>
    </section>

<?php include $path_prefix . 'includes/footer.php'; ?>
