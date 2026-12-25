<?php
$page_name = "";
$path_prefix = "../";
$page_title = 'Web Design & IT Services in Ambernath | Leena IT Solutions';
$page_desc = 'Leena IT Solutions — trusted IT company in Ambernath since 2007. Expert web design, mobile apps, API integration & embedded systems for Ambernath businesses. 500+ projects delivered.';
$page_keywords = 'web design company Ambernath, IT services Ambernath, website development Ambernath, mobile app development Ambernath, software company Ambernath, IT company Ambernath Maharashtra';
$canonical_url = 'https://www.leenaitsolutions.in/city/ambernath';
$schema_json = <<<'EOD'
[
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
          "streetAddress": "Ambernath",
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
          {"@type": "City", "name": "Pune"}
        ],
        "hasOfferCatalog": {
          "@type": "OfferCatalog",
          "name": "IT Services",
          "itemListElement": [
            {"@type": "Offer", "itemOffered": {"@type": "Service", "name": "Website Design in Ambernath"}},
            {"@type": "Offer", "itemOffered": {"@type": "Service", "name": "Web Application Development in Ambernath"}},
            {"@type": "Offer", "itemOffered": {"@type": "Service", "name": "Mobile App Development in Ambernath"}},
            {"@type": "Offer", "itemOffered": {"@type": "Service", "name": "API Integration in Ambernath"}},
            {"@type": "Offer", "itemOffered": {"@type": "Service", "name": "Embedded Systems in Ambernath"}},
            {"@type": "Offer", "itemOffered": {"@type": "Service", "name": "SaaS Services in Ambernath"}}
          ]
        }
      },
      {
        "@context": "https://schema.org",
        "@type": "BreadcrumbList",
        "itemListElement": [
          {"@type": "ListItem", "position": 1, "name": "Home", "item": "https://www.leenaitsolutions.in/"},
          {"@type": "ListItem", "position": 2, "name": "Cities We Serve", "item": "https://www.leenaitsolutions.in/about"},
          {"@type": "ListItem", "position": 3, "name": "IT Services in Ambernath", "item": "https://www.leenaitsolutions.in/city/ambernath"}
        ]
      },
      {
        "@context": "https://schema.org",
        "@type": "FAQPage",
        "mainEntity": [
          {
            "@type": "Question",
            "name": "Do you provide web design services in Ambernath?",
            "acceptedAnswer": {"@type": "Answer", "text": "Yes, Leena IT Solutions is headquartered in Ambernath and has been serving local businesses since 2007. We provide website design, web application development, mobile apps, API integration, SaaS and embedded systems to businesses in Ambernath and the surrounding MIDC industrial area."}
          },
          {
            "@type": "Question",
            "name": "How much does a website cost in Ambernath?",
            "acceptedAnswer": {"@type": "Answer", "text": "Website costs in Ambernath vary by requirements. A basic business website starts from ₹8,000–₹15,000. E-commerce websites range from ₹20,000–₹60,000. Custom web applications are priced based on scope. Contact us for a free quote tailored to your business needs."}
          },
          {
            "@type": "Question",
            "name": "Which IT company is best in Ambernath?",
            "acceptedAnswer": {"@type": "Answer", "text": "Leena IT Solutions (LITS) is one of the oldest and most experienced IT companies in Ambernath, established in 2007 by Sandeep Rathod. With 19+ years of experience and 500+ successful projects across web, mobile, SaaS and embedded systems, LITS is a trusted technology partner for Ambernath businesses."}
          },
          {
            "@type": "Question",
            "name": "Can you develop a mobile app for my Ambernath business?",
            "acceptedAnswer": {"@type": "Answer", "text": "Absolutely. We develop native Android, iOS, and cross-platform mobile applications for businesses in Ambernath. From customer-facing apps to internal tools, we handle design, development, and App Store/Play Store submission."}
          }
        ]
      }
    ]
EOD;

include $path_prefix . 'includes/header.php';
?>

<!-- PAGE HERO -->
    <section class="page-hero pt-32 pb-14 text-center">
        <div class="max-w-4xl mx-auto px-4">
            <nav class="flex justify-center mb-4" aria-label="Breadcrumb">
                <ol class="flex items-center gap-2 text-sm text-gray-400">
                    <li><a href="/" class="hover:text-slate-900 transition-colors">Home</a></li>
                    <li><i class="fas fa-chevron-right text-[10px]"></i></li>
                    <li class="text-slate-900 font-semibold">IT Services in Ambernath</li>
                </ol>
            </nav>
            <h1 class="text-4xl sm:text-5xl font-black text-gray-900 mb-4">IT Services in <span class="text-primary">Ambernath</span></h1>
            <p class="text-gray-500 text-lg max-w-2xl mx-auto">Leena IT Solutions — your hometown technology partner since 2007. We build websites, apps and digital products for businesses right here in Ambernath and across Maharashtra.</p>
        </div>
    </section>

    <!-- WHY LITS IN AMBERNATH -->
    <section class="py-16 bg-white">
        <div class="max-w-6xl mx-auto px-4 sm:px-8">
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div>
                    <span class="text-slate-900 text-sm font-bold tracking-widest uppercase">Local Expertise</span>
                    <h2 class="text-3xl sm:text-4xl font-black text-gray-900 mt-2 mb-5">Serving Ambernath Businesses Since 2007</h2>
                    <p class="text-gray-600 leading-relaxed mb-4">Based right in Ambernath, we understand the local business landscape — from the MIDC industrial estates to retail shops on the main market road. We've helped manufacturers, traders, schools, clinics, and service businesses across Ambernath establish a powerful online presence.</p>
                    <p class="text-gray-600 leading-relaxed mb-6">With 19+ years of experience and 500+ projects delivered, Leena IT Solutions is one of the most experienced IT companies you'll find locally. Our founder Sandeep Rathod is based here — you can meet us in person, not just on a call.</p>
                    <div class="flex flex-wrap gap-3">
                        <span class="bg-slate-100 text-slate-900 text-sm font-semibold px-4 py-2 rounded-full border border-slate-200">19+ Years Local</span>
                        <span class="bg-slate-100 text-slate-900 text-sm font-semibold px-4 py-2 rounded-full border border-slate-200">500+ Projects</span>
                        <span class="bg-slate-100 text-slate-900 text-sm font-semibold px-4 py-2 rounded-full border border-slate-200">In-Person Meetings</span>
                        <span class="bg-slate-100 text-slate-900 text-sm font-semibold px-4 py-2 rounded-full border border-slate-200">Full Support</span>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div class="feature-card p-6 rounded-2xl border border-gray-100"><div class="icon-box mb-4"><i class="fas fa-map-marker-alt text-xl text-slate-900"></i></div><h3 class="font-black text-gray-900 mb-1">Locally Based</h3><p class="text-gray-500 text-sm">Our office is in Ambernath — we're a local company, not a distant agency.</p></div>
                    <div class="feature-card p-6 rounded-2xl border border-gray-100"><div class="icon-box mb-4"><i class="fas fa-handshake text-xl text-slate-900"></i></div><h3 class="font-black text-gray-900 mb-1">Direct Access</h3><p class="text-gray-500 text-sm">Meet the developer directly. No middlemen, no outsourcing.</p></div>
                    <div class="feature-card p-6 rounded-2xl border border-gray-100"><div class="icon-box mb-4"><i class="fas fa-rupee-sign text-xl text-slate-900"></i></div><h3 class="font-black text-gray-900 mb-1">Local Pricing</h3><p class="text-gray-500 text-sm">Affordable rates suited for Ambernath SMEs and startups.</p></div>
                    <div class="feature-card p-6 rounded-2xl border border-gray-100"><div class="icon-box mb-4"><i class="fas fa-headset text-xl text-slate-900"></i></div><h3 class="font-black text-gray-900 mb-1">WhatsApp Support</h3><p class="text-gray-500 text-sm">Reach us instantly on WhatsApp for quick support and updates.</p></div>
                </div>
            </div>
        </div>
    </section>

    <!-- SERVICES GRID -->
    <section class="py-16 bg-gray-50">
        <div class="max-w-6xl mx-auto px-4 sm:px-8">
            <div class="text-center mb-12">
                <span class="text-slate-900 text-sm font-bold tracking-widest uppercase">What We Do</span>
                <h2 class="text-3xl sm:text-4xl font-black text-gray-900 mt-2 mb-3">Our Services in Ambernath</h2>
                <p class="text-gray-500 max-w-xl mx-auto">Complete technology solutions for every Ambernath business — from website to mobile app to SaaS platform.</p>
                <div class="divider-line mt-5 mx-auto"></div>
            </div>
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <a href="../services/website-design" class="feature-card p-7 rounded-2xl border border-gray-100 bg-white group no-underline block">
                    <div class="icon-box mb-5 group-hover:bg-slate-900 transition-colors"><i class="fas fa-globe text-xl text-slate-900 group-hover:text-white transition-colors"></i></div>
                    <h3 class="font-black text-gray-900 text-lg mb-2">Website Design</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Modern, responsive business websites that convert visitors into customers. Designed for Ambernath businesses of all sizes.</p>
                    <span class="inline-flex items-center gap-1 text-slate-900 text-xs font-bold mt-4">Learn More <i class="fas fa-arrow-right"></i></span>
                </a>
                <a href="../services/web-application" class="feature-card p-7 rounded-2xl border border-gray-100 bg-white group no-underline block">
                    <div class="icon-box mb-5 group-hover:bg-slate-900 transition-colors"><i class="fas fa-laptop-code text-xl text-slate-900 group-hover:text-white transition-colors"></i></div>
                    <h3 class="font-black text-gray-900 text-lg mb-2">Web Application</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Custom web apps that automate and digitize your business operations — billing, inventory, CRM and more.</p>
                    <span class="inline-flex items-center gap-1 text-slate-900 text-xs font-bold mt-4">Learn More <i class="fas fa-arrow-right"></i></span>
                </a>
                <a href="../services/mobile-app" class="feature-card p-7 rounded-2xl border border-gray-100 bg-white group no-underline block">
                    <div class="icon-box mb-5 group-hover:bg-slate-900 transition-colors"><i class="fas fa-mobile-alt text-xl text-slate-900 group-hover:text-white transition-colors"></i></div>
                    <h3 class="font-black text-gray-900 text-lg mb-2">Android / iOS App</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Native and cross-platform mobile apps for your Ambernath business — listed on Google Play and Apple App Store.</p>
                    <span class="inline-flex items-center gap-1 text-slate-900 text-xs font-bold mt-4">Learn More <i class="fas fa-arrow-right"></i></span>
                </a>
                <a href="../services/api-integration" class="feature-card p-7 rounded-2xl border border-gray-100 bg-white group no-underline block">
                    <div class="icon-box mb-5 group-hover:bg-slate-900 transition-colors"><i class="fas fa-plug text-xl text-slate-900 group-hover:text-white transition-colors"></i></div>
                    <h3 class="font-black text-gray-900 text-lg mb-2">API Integration</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Connect payment gateways, logistics APIs, WhatsApp Business API, Tally, and third-party services seamlessly.</p>
                    <span class="inline-flex items-center gap-1 text-slate-900 text-xs font-bold mt-4">Learn More <i class="fas fa-arrow-right"></i></span>
                </a>
                <a href="../services/embedded-systems" class="feature-card p-7 rounded-2xl border border-gray-100 bg-white group no-underline block">
                    <div class="icon-box mb-5 group-hover:bg-slate-900 transition-colors"><i class="fas fa-microchip text-xl text-slate-900 group-hover:text-white transition-colors"></i></div>
                    <h3 class="font-black text-gray-900 text-lg mb-2">Embedded Systems</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">IoT and embedded system development for Ambernath's manufacturing and industrial sector businesses.</p>
                    <span class="inline-flex items-center gap-1 text-slate-900 text-xs font-bold mt-4">Learn More <i class="fas fa-arrow-right"></i></span>
                </a>
                <a href="../services/saas-services" class="feature-card p-7 rounded-2xl border border-gray-100 bg-white group no-underline block">
                    <div class="icon-box mb-5 group-hover:bg-slate-900 transition-colors"><i class="fas fa-cloud text-xl text-slate-900 group-hover:text-white transition-colors"></i></div>
                    <h3 class="font-black text-gray-900 text-lg mb-2">SaaS Services</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Subscription software products, payroll systems, attendance management and more — built and maintained by us.</p>
                    <span class="inline-flex items-center gap-1 text-slate-900 text-xs font-bold mt-4">Learn More <i class="fas fa-arrow-right"></i></span>
                </a>
            </div>
        </div>
    </section>

    <!-- AREAS COVERED -->
    <section class="py-14 bg-white">
        <div class="max-w-5xl mx-auto px-4 sm:px-8 text-center">
            <span class="text-slate-900 text-sm font-bold tracking-widest uppercase">Coverage</span>
            <h2 class="text-3xl font-black text-gray-900 mt-2 mb-3">We Also Serve Nearby Areas</h2>
            <p class="text-gray-500 mb-8 max-w-xl mx-auto">Based in Ambernath, we serve the entire Kalyan-Badlapur-Ulhasnagar belt and beyond.</p>
            <div class="flex flex-wrap justify-center gap-3">
                <a href="badlapur" class="px-5 py-2.5 rounded-full border border-slate-200 text-slate-900 font-semibold text-sm hover:bg-slate-900 hover:text-white transition-all">Badlapur</a>
                <a href="ulhasnagar" class="px-5 py-2.5 rounded-full border border-slate-200 text-slate-900 font-semibold text-sm hover:bg-slate-900 hover:text-white transition-all">Ulhasnagar</a>
                <a href="kalyan" class="px-5 py-2.5 rounded-full border border-slate-200 text-slate-900 font-semibold text-sm hover:bg-slate-900 hover:text-white transition-all">Kalyan</a>
                <a href="dombivali" class="px-5 py-2.5 rounded-full border border-slate-200 text-slate-900 font-semibold text-sm hover:bg-slate-900 hover:text-white transition-all">Dombivali</a>
                <a href="thane" class="px-5 py-2.5 rounded-full border border-slate-200 text-slate-900 font-semibold text-sm hover:bg-slate-900 hover:text-white transition-all">Thane</a>
                <a href="mumbai" class="px-5 py-2.5 rounded-full border border-slate-200 text-slate-900 font-semibold text-sm hover:bg-slate-900 hover:text-white transition-all">Mumbai</a>
                <a href="navi-mumbai" class="px-5 py-2.5 rounded-full border border-slate-200 text-slate-900 font-semibold text-sm hover:bg-slate-900 hover:text-white transition-all">Navi Mumbai</a>
                <a href="pune" class="px-5 py-2.5 rounded-full border border-slate-200 text-slate-900 font-semibold text-sm hover:bg-slate-900 hover:text-white transition-all">Pune</a>
            </div>
        </div>
    </section>

    <!-- FAQ -->
    <section class="py-16 bg-gray-50">
        <div class="max-w-3xl mx-auto px-4 sm:px-8">
            <div class="text-center mb-10">
                <span class="text-slate-900 text-sm font-bold tracking-widest uppercase">FAQ</span>
                <h2 class="text-3xl font-black text-gray-900 mt-2">Frequently Asked Questions</h2>
            </div>
            <div class="space-y-4">
                <details class="bg-white rounded-2xl border border-gray-100 p-6 group">
                    <summary class="font-black text-gray-900 cursor-pointer list-none flex items-center justify-between">Do you provide web design services in Ambernath?<i class="fas fa-chevron-down text-slate-900 text-sm transition-transform group-open:rotate-180"></i></summary>
                    <p class="text-gray-600 text-sm leading-relaxed mt-4">Yes — Leena IT Solutions is headquartered in Ambernath and has been serving local businesses since 2007. We provide website design, web apps, mobile apps, API integration, SaaS and embedded systems to businesses in Ambernath and the surrounding MIDC industrial area.</p>
                </details>
                <details class="bg-white rounded-2xl border border-gray-100 p-6 group">
                    <summary class="font-black text-gray-900 cursor-pointer list-none flex items-center justify-between">How much does a website cost in Ambernath?<i class="fas fa-chevron-down text-slate-900 text-sm transition-transform group-open:rotate-180"></i></summary>
                    <p class="text-gray-600 text-sm leading-relaxed mt-4">A basic business website starts from ₹8,000–₹15,000. E-commerce websites range from ₹20,000–₹60,000. Custom web applications are priced based on scope. Contact us for a free quote tailored to your Ambernath business.</p>
                </details>
                <details class="bg-white rounded-2xl border border-gray-100 p-6 group">
                    <summary class="font-black text-gray-900 cursor-pointer list-none flex items-center justify-between">Which IT company is best in Ambernath?<i class="fas fa-chevron-down text-slate-900 text-sm transition-transform group-open:rotate-180"></i></summary>
                    <p class="text-gray-600 text-sm leading-relaxed mt-4">Leena IT Solutions (LITS) is one of the oldest and most experienced IT companies in Ambernath, established in 2007. With 19+ years of experience and 500+ successful projects, LITS is a trusted technology partner for businesses across Ambernath, Badlapur and Ulhasnagar.</p>
                </details>
                <details class="bg-white rounded-2xl border border-gray-100 p-6 group">
                    <summary class="font-black text-gray-900 cursor-pointer list-none flex items-center justify-between">Can I visit your office in Ambernath?<i class="fas fa-chevron-down text-slate-900 text-sm transition-transform group-open:rotate-180"></i></summary>
                    <p class="text-gray-600 text-sm leading-relaxed mt-4">Yes, we welcome in-person meetings. Call or WhatsApp us at +91 9096 189183 to schedule a visit. We believe face-to-face discussion leads to better projects, especially for local Ambernath businesses.</p>
                </details>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="cta-banner py-16 text-white text-center">
        <div class="max-w-3xl mx-auto px-4">
            <h2 class="text-3xl sm:text-4xl font-black mb-4">Ready to Grow Your Ambernath Business Online?</h2>
            <p class="text-white/80 text-lg mb-8">Get a free consultation with our Ambernath team. No commitment — just honest advice on what technology can do for your business.</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="../contact" class="inline-flex items-center gap-2 bg-white text-slate-900 font-bold px-8 py-4 rounded-full hover:bg-slate-100 transition-all shadow-lg"><i class="fas fa-rocket"></i> Get Free Quote</a>
                <a href="tel:+919096189183" class="inline-flex items-center gap-2 border-2 border-white/50 text-white font-semibold px-8 py-4 rounded-full hover:bg-white/10 transition-all"><i class="fas fa-phone"></i> Call Now</a>
            </div>
        </div>
    </section>

<?php include $path_prefix . 'includes/footer.php'; ?>
