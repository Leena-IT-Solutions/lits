<?php
$page_name = "";
$path_prefix = "../";
$page_title = 'Web Design & IT Services in Pune | Leena IT Solutions';
$page_desc = 'Leena IT Solutions — IT services in Pune since 2007. Web design, mobile app development, SaaS, API integration & project consultation for Pune startups and businesses.';
$page_keywords = 'web design company Pune, IT services Pune, website development Pune, mobile app development Pune, SaaS company Pune, software company Pune Maharashtra';
$canonical_url = 'https://www.leenaitsolutions.in/city/pune';
$schema_json = <<<'EOD'
[
      {
        "@context": "https://schema.org",
        "@type": "LocalBusiness",
        "name": "Leena IT Solutions",
        "url": "https://www.leenaitsolutions.in",
        "logo": "https://www.leenaitsolutions.in/lits_logo.png",
        "description": "Expert IT company since 2007. Website Design, Web Applications, Mobile Apps, API Integration, SaaS and Embedded Systems.",
        "foundingDate": "2007",
        "founder": {"@type": "Person", "name": "Sandeep Rathod"},
        "address": {"@type": "PostalAddress", "addressLocality": "Ambernath", "addressRegion": "Maharashtra", "postalCode": "421501", "addressCountry": "IN"},
        "telephone": "+919096189183",
        "email": "leenaitsolutions@gmail.com",
        "areaServed": [{"@type": "City", "name": "Ambernath"}, {"@type": "City", "name": "Badlapur"}, {"@type": "City", "name": "Ulhasnagar"}, {"@type": "City", "name": "Kalyan"}, {"@type": "City", "name": "Dombivali"}, {"@type": "City", "name": "Mumbai"}, {"@type": "City", "name": "Navi Mumbai"}, {"@type": "City", "name": "Thane"}, {"@type": "City", "name": "Pune"}]
      },
      {
        "@context": "https://schema.org",
        "@type": "BreadcrumbList",
        "itemListElement": [
          {"@type": "ListItem", "position": 1, "name": "Home", "item": "https://www.leenaitsolutions.in/"},
          {"@type": "ListItem", "position": 2, "name": "IT Services in Pune", "item": "https://www.leenaitsolutions.in/city/pune"}
        ]
      },
      {
        "@context": "https://schema.org",
        "@type": "FAQPage",
        "mainEntity": [{"@type":"Question","name":'Do you provide IT services in Pune?',"acceptedAnswer":{"@type":"Answer","text":'Yes, Leena IT Solutions serves Pune businesses and startups with web design, web applications, mobile apps, SaaS development, API integration and project consultation. We serve clients across Hinjewadi, Baner, Kothrud, Viman Nagar, Pune Camp, Hadapsar and beyond.'}},
          {"@type":"Question","name":'Can you help Pune startups build their MVP?',"acceptedAnswer":{"@type":"Answer","text":'Yes, startup MVP development is a core service. We take your product idea from concept to a working prototype — handling UI/UX design, backend, mobile and web frontend, and helping you go to market faster.'}},
          {"@type":"Question","name":'Do you offer project consultation in Pune?',"acceptedAnswer":{"@type":"Answer","text":'Absolutely. Our Project Consultation service is ideal for Pune entrepreneurs and product managers who need expert guidance on technology stack, architecture, cost estimation and build vs. buy decisions before committing budget.'}},
          {"@type":"Question","name":'What makes Leena IT Solutions different from Pune IT companies?',"acceptedAnswer":{"@type":"Answer","text":"With 19+ years of experience and a genuine full-service capability (web, mobile, embedded, SaaS, API) under one roof, we offer depth that most single-service Pune agencies can't match — at competitive rates with personal attention."}}]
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
                    <li class="text-slate-900 font-semibold">IT Services in Pune</li>
                </ol>
            </nav>
            <h1 class="text-4xl sm:text-5xl font-black text-gray-900 mb-4">IT Services in <span class="text-primary">Pune</span></h1>
            <p class="text-gray-500 text-lg max-w-2xl mx-auto">Leena IT Solutions — your trusted local technology partner since 2007. We build websites, apps, and robust digital platforms for businesses in Pune and across Maharashtra.</p>
        </div>
    </section>

    <!-- WHY LITS IN PUNE -->
    <section class="py-16 bg-white">
        <div class="max-w-6xl mx-auto px-4 sm:px-8">
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div>
                    <span class="text-slate-900 text-sm font-bold tracking-widest uppercase">Local Expertise</span>
                    <h2 class="text-3xl sm:text-4xl font-black text-gray-900 mt-2 mb-5">Serving Pune Businesses Since 2007</h2>
                    <p class="text-gray-600 leading-relaxed mb-4">Based near Pune, we proudly serve the entire Pune commercial sector and industrial belts. We've helped retail outlets, manufacturers, hospitals, schools, and service firms in Pune West, Pune East, and MIDC hubs build a high-performance, responsive online brand presence.</p>
                    <p class="text-gray-600 leading-relaxed mb-6">With 19+ years of core tech experience and a portfolio of 500+ successful developments, Leena IT Solutions (LITS) is a trusted technology partner for Pune businesses. Founded by Sandeep Rathod, we deal with you transparently, offering outstanding direct engineer access and WhatsApp project support.</p>
                    <div class="flex flex-wrap gap-3">
                        <span class="bg-slate-100 text-slate-900 text-sm font-semibold px-4 py-2 rounded-full border border-slate-200">19+ Years Local</span>
                        <span class="bg-slate-100 text-slate-900 text-sm font-semibold px-4 py-2 rounded-full border border-slate-200">500+ Projects</span>
                        <span class="bg-slate-100 text-slate-900 text-sm font-semibold px-4 py-2 rounded-full border border-slate-200">In-Person Meetings</span>
                        <span class="bg-slate-100 text-slate-900 text-sm font-semibold px-4 py-2 rounded-full border border-slate-200">Full Support</span>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div class="feature-card p-6 rounded-2xl border border-gray-100"><div class="icon-box mb-4"><i class="fas fa-map-marker-alt text-xl text-slate-900"></i></div><h3 class="font-black text-gray-900 mb-1">Locally Based</h3><p class="text-gray-500 text-sm">We're fully operational in this region — not a remote, uncontactable agency.</p></div>
                    <div class="feature-card p-6 rounded-2xl border border-gray-100"><div class="icon-box mb-4"><i class="fas fa-handshake text-xl text-slate-900"></i></div><h3 class="font-black text-gray-900 mb-1">Direct Access</h3><p class="text-gray-500 text-sm">Talk directly to the chief developer. Clear communication, no middleman.</p></div>
                    <div class="feature-card p-6 rounded-2xl border border-gray-100"><div class="icon-box mb-4"><i class="fas fa-rupee-sign text-xl text-slate-900"></i></div><h3 class="font-black text-gray-900 mb-1">Local Pricing</h3><p class="text-gray-500 text-sm">Reasonable and competitive rates scaled for Pune business budgets.</p></div>
                    <div class="feature-card p-6 rounded-2xl border border-gray-100"><div class="icon-box mb-4"><i class="fas fa-headset text-xl text-slate-900"></i></div><h3 class="font-black text-gray-900 mb-1">WhatsApp Support</h3><p class="text-gray-500 text-sm">Connect instantly on WhatsApp for support, status reports, and revisions.</p></div>
                </div>
            </div>
        </div>
    </section>

    <!-- SERVICES GRID -->
    <section class="py-16 bg-gray-50">
        <div class="max-w-6xl mx-auto px-4 sm:px-8">
            <div class="text-center mb-12">
                <span class="text-slate-900 text-sm font-bold tracking-widest uppercase">What We Do</span>
                <h2 class="text-3xl sm:text-4xl font-black text-gray-900 mt-2 mb-3">Our Services in Pune</h2>
                <p class="text-gray-500 max-w-xl mx-auto">Complete technology solutions for every business in Pune — from eye-catching website design to cloud platforms.</p>
                <div class="divider-line mt-5 mx-auto"></div>
            </div>
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <a href="../services/website-design" class="feature-card p-7 rounded-2xl border border-gray-100 bg-white group no-underline block">
                    <div class="icon-box mb-5 group-hover:bg-slate-900 transition-colors"><i class="fas fa-globe text-xl text-slate-900 group-hover:text-white transition-colors"></i></div>
                    <h3 class="font-black text-gray-900 text-lg mb-2">Website Design</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Modern, responsive business websites that convert visitors into customers. Crafted precisely for your Pune business.</p>
                    <span class="inline-flex items-center gap-1 text-slate-900 text-xs font-bold mt-4">Learn More <i class="fas fa-arrow-right"></i></span>
                </a>
                <a href="../services/web-application" class="feature-card p-7 rounded-2xl border border-gray-100 bg-white group no-underline block">
                    <div class="icon-box mb-5 group-hover:bg-slate-900 transition-colors"><i class="fas fa-laptop-code text-xl text-slate-900 group-hover:text-white transition-colors"></i></div>
                    <h3 class="font-black text-gray-900 text-lg mb-2">Web Application</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Custom, secure web apps that automate and digitalize your workflows — billing, inventory, dashboards, CRM.</p>
                    <span class="inline-flex items-center gap-1 text-slate-900 text-xs font-bold mt-4">Learn More <i class="fas fa-arrow-right"></i></span>
                </a>
                <a href="../services/mobile-app" class="feature-card p-7 rounded-2xl border border-gray-100 bg-white group no-underline block">
                    <div class="icon-box mb-5 group-hover:bg-slate-900 transition-colors"><i class="fas fa-mobile-alt text-xl text-slate-900 group-hover:text-white transition-colors"></i></div>
                    <h3 class="font-black text-gray-900 text-lg mb-2">Android / iOS App</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Native and cross-platform mobile apps for your business — listed successfully on Google Play and Apple App Store.</p>
                    <span class="inline-flex items-center gap-1 text-slate-900 text-xs font-bold mt-4">Learn More <i class="fas fa-arrow-right"></i></span>
                </a>
                <a href="../services/api-integration" class="feature-card p-7 rounded-2xl border border-gray-100 bg-white group no-underline block">
                    <div class="icon-box mb-5 group-hover:bg-slate-900 transition-colors"><i class="fas fa-plug text-xl text-slate-900 group-hover:text-white transition-colors"></i></div>
                    <h3 class="font-black text-gray-900 text-lg mb-2">API Integration</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Connect secure payment gateways, WhatsApp Business APIs, shipping logistics modules, and SaaS tools seamlessly.</p>
                    <span class="inline-flex items-center gap-1 text-slate-900 text-xs font-bold mt-4">Learn More <i class="fas fa-arrow-right"></i></span>
                </a>
                <a href="../services/embedded-systems" class="feature-card p-7 rounded-2xl border border-gray-100 bg-white group no-underline block">
                    <div class="icon-box mb-5 group-hover:bg-slate-900 transition-colors"><i class="fas fa-microchip text-xl text-slate-900 group-hover:text-white transition-colors"></i></div>
                    <h3 class="font-black text-gray-900 text-lg mb-2">Embedded Systems</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Custom hardware microcontroller programming, firmware development, and industrial IoT designs for factories.</p>
                    <span class="inline-flex items-center gap-1 text-slate-900 text-xs font-bold mt-4">Learn More <i class="fas fa-arrow-right"></i></span>
                </a>
                <a href="../services/saas-services" class="feature-card p-7 rounded-2xl border border-gray-100 bg-white group no-underline block">
                    <div class="icon-box mb-5 group-hover:bg-slate-900 transition-colors"><i class="fas fa-cloud text-xl text-slate-900 group-hover:text-white transition-colors"></i></div>
                    <h3 class="font-black text-gray-900 text-lg mb-2">SaaS Services</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Multi-tenant software platforms, subscription portals, recurring billing systems built to scale with ease.</p>
                    <span class="inline-flex items-center gap-1 text-slate-900 text-xs font-bold mt-4">Learn More <i class="fas fa-arrow-right"></i></span>
                </a>
            </div>
        </div>
    </section>

    <!-- AREAS COVERED -->
    <section class="py-14 bg-white">
        <div class="max-w-5xl mx-auto px-4 sm:px-8 text-center">
            <span class="text-slate-900 text-sm font-bold tracking-widest uppercase">Coverage</span>
            <h2 class="text-3xl font-black text-gray-900 mt-2 mb-3">We Also Serve Nearby Cities</h2>
            <p class="text-gray-500 mb-8 max-w-xl mx-auto">Providing expert web development and IT solutions across the entire Kalyan-Badlapur-Mumbai-Pune region.</p>
            <div class="flex flex-wrap justify-center gap-3">
                <a href="ambernath" class="px-5 py-2.5 rounded-full border border-slate-200 text-slate-900 font-semibold text-sm hover:bg-slate-900 hover:text-white transition-all">Ambernath</a>
                <a href="badlapur" class="px-5 py-2.5 rounded-full border border-slate-200 text-slate-900 font-semibold text-sm hover:bg-slate-900 hover:text-white transition-all">Badlapur</a>
                <a href="ulhasnagar" class="px-5 py-2.5 rounded-full border border-slate-200 text-slate-900 font-semibold text-sm hover:bg-slate-900 hover:text-white transition-all">Ulhasnagar</a>
                <a href="kalyan" class="px-5 py-2.5 rounded-full border border-slate-200 text-slate-900 font-semibold text-sm hover:bg-slate-900 hover:text-white transition-all">Kalyan</a>
                <a href="dombivali" class="px-5 py-2.5 rounded-full border border-slate-200 text-slate-900 font-semibold text-sm hover:bg-slate-900 hover:text-white transition-all">Dombivali</a>
                <a href="thane" class="px-5 py-2.5 rounded-full border border-slate-200 text-slate-900 font-semibold text-sm hover:bg-slate-900 hover:text-white transition-all">Thane</a>
                <a href="mumbai" class="px-5 py-2.5 rounded-full border border-slate-200 text-slate-900 font-semibold text-sm hover:bg-slate-900 hover:text-white transition-all">Mumbai</a>
                <a href="navi-mumbai" class="px-5 py-2.5 rounded-full border border-slate-200 text-slate-900 font-semibold text-sm hover:bg-slate-900 hover:text-white transition-all">Navi Mumbai</a>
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
                    <summary class="font-black text-gray-900 cursor-pointer list-none flex items-center justify-between">Do you provide IT services in Pune?<i class="fas fa-chevron-down text-slate-900 text-sm transition-transform group-open:rotate-180"></i></summary>
                    <p class="text-gray-600 text-sm leading-relaxed mt-4">Yes, Leena IT Solutions serves Pune businesses and startups with web design, web applications, mobile apps, SaaS development, API integration and project consultation. We serve clients across Hinjewadi, Baner, Kothrud, Viman Nagar, Pune Camp, Hadapsar and beyond.</p>
                </details>
                <details class="bg-white rounded-2xl border border-gray-100 p-6 group">
                    <summary class="font-black text-gray-900 cursor-pointer list-none flex items-center justify-between">Can you help Pune startups build their MVP?<i class="fas fa-chevron-down text-slate-900 text-sm transition-transform group-open:rotate-180"></i></summary>
                    <p class="text-gray-600 text-sm leading-relaxed mt-4">Yes, startup MVP development is a core service. We take your product idea from concept to a working prototype — handling UI/UX design, backend, mobile and web frontend, and helping you go to market faster.</p>
                </details>
                <details class="bg-white rounded-2xl border border-gray-100 p-6 group">
                    <summary class="font-black text-gray-900 cursor-pointer list-none flex items-center justify-between">Do you offer project consultation in Pune?<i class="fas fa-chevron-down text-slate-900 text-sm transition-transform group-open:rotate-180"></i></summary>
                    <p class="text-gray-600 text-sm leading-relaxed mt-4">Absolutely. Our Project Consultation service is ideal for Pune entrepreneurs and product managers who need expert guidance on technology stack, architecture, cost estimation and build vs. buy decisions before committing budget.</p>
                </details>
                <details class="bg-white rounded-2xl border border-gray-100 p-6 group">
                    <summary class="font-black text-gray-900 cursor-pointer list-none flex items-center justify-between">What makes Leena IT Solutions different from Pune IT companies?<i class="fas fa-chevron-down text-slate-900 text-sm transition-transform group-open:rotate-180"></i></summary>
                    <p class="text-gray-600 text-sm leading-relaxed mt-4">With 19+ years of experience and a genuine full-service capability (web, mobile, embedded, SaaS, API) under one roof, we offer depth that most single-service Pune agencies can't match — at competitive rates with personal attention.</p>
                </details>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="cta-banner py-16 text-white text-center">
        <div class="max-w-3xl mx-auto px-4">
            <h2 class="text-3xl sm:text-4xl font-black mb-4">Ready to Grow Your Pune Business Online?</h2>
            <p class="text-white/80 text-lg mb-8">Get a free, transparent technical discussion with our expert local team. No commitment, no complex tech jargon.</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="../contact" class="inline-flex items-center gap-2 bg-white text-slate-900 font-bold px-8 py-4 rounded-full hover:bg-slate-100 transition-all shadow-lg"><i class="fas fa-rocket"></i> Get Free Quote</a>
                <a href="tel:+919096189183" class="inline-flex items-center gap-2 border-2 border-white/50 text-white font-semibold px-8 py-4 rounded-full hover:bg-white/10 transition-all"><i class="fas fa-phone"></i> Call Now</a>
            </div>
        </div>
    </section>

<?php include $path_prefix . 'includes/footer.php'; ?>
