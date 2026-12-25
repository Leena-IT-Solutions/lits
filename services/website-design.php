<?php
$page_name = "services";
$path_prefix = "../";
$page_title = 'Website Design in Ambernath, Thane | Leena IT Solutions';
$page_desc = 'Professional website design services in Ambernath, Thane, Maharashtra. Leena IT Solutions creates responsive, SEO-friendly websites for businesses across India. Call +91 9096 189183.';
$page_keywords = 'website design Ambernath, web design Thane, website development Maharashtra, responsive website design, affordable website design India, LITS web design, website design near me';
$canonical_url = 'https://www.leenaitsolutions.in/services/website-design';
$schema_json = <<<'EOD'
{
      "@context": "https://schema.org",
      "@type": "Service",
      "name": "Website Design",
      "description": "Professional responsive website design services for businesses in Ambernath, Thane, and Maharashtra.",
      "provider": {
        "@type": "LocalBusiness",
        "name": "Leena IT Solutions",
        "address": {"@type": "PostalAddress", "addressLocality": "Ambernath", "addressRegion": "Maharashtra", "addressCountry": "IN"},
        "telephone": "+919096189183"
      },
      "areaServed": ["Ambernath", "Thane", "Mumbai", "Maharashtra"],
      "breadcrumb": {
        "@type": "BreadcrumbList",
        "itemListElement": [
          {"@type": "ListItem", "position": 1, "name": "Home", "item": "https://www.leenaitsolutions.in"},
          {"@type": "ListItem", "position": 2, "name": "Services", "item": "https://www.leenaitsolutions.in"},
          {"@type": "ListItem", "position": 3, "name": "Website Design", "item": "https://www.leenaitsolutions.in/services/website-design"}
        ]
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
                <a href="/#services">Services</a>
                <i class="fas fa-chevron-right text-[8px]"></i>
                <span>Website Design</span>
            </nav>
            <span class="text-slate-900 text-sm font-bold tracking-widest uppercase">Our Services</span>
            <h1 class="text-4xl md:text-5xl font-black text-gray-900 mt-2 mb-4">
                Website Design in <span class="text-primary">Ambernath, Thane</span>
            </h1>
            <p class="text-gray-500 text-lg max-w-2xl mb-8">Responsive, SEO-friendly websites that captivate your audience and convert visitors into customers. Serving businesses across Maharashtra since 2007.</p>
            <div class="flex flex-wrap gap-4">
                <a href="../contact" class="inline-flex items-center gap-2 bg-primary text-white font-bold px-8 py-3.5 rounded-full hover:bg-primary-d transition-all shadow-lg shadow-slate-900/10 text-sm">
                    <i class="fas fa-rocket"></i> Get a Free Quote
                </a>
                <a href="tel:+919096189183" class="inline-flex items-center gap-2 border-2 border-gray-200 text-gray-700 font-semibold px-8 py-3.5 rounded-full hover:border-slate-900 hover:text-slate-900 transition-all text-sm">
                    <i class="fas fa-phone-alt"></i> +91 9096 189183
                </a>
            </div>
        </div>
    </section>

    <!-- ===== FEATURES ===== -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-14">
                <span class="text-slate-900 text-sm font-bold tracking-widest uppercase">What We Offer</span>
                <h2 class="text-3xl md:text-4xl font-black text-gray-900 mt-2 mb-4">Complete Website <span class="text-primary">Design Services</span></h2>
                <div class="divider-line mx-auto mt-4"></div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-mobile-alt text-xl text-slate-900"></i></div>
                    <h3 class="text-lg font-black text-gray-900 mb-2">Responsive Design</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Your website looks and works perfectly on every device — mobile, tablet, and desktop — for every visitor.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-search text-xl text-slate-900"></i></div>
                    <h3 class="text-lg font-black text-gray-900 mb-2">SEO Optimised</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Built with proper meta tags, structured data, fast load speeds, and local SEO best practices to rank on Google.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-shopping-cart text-xl text-slate-900"></i></div>
                    <h3 class="text-lg font-black text-gray-900 mb-2">E-Commerce Websites</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Full-featured online stores with product catalogs, cart, payment gateway integration, and order management.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-paint-brush text-xl text-slate-900"></i></div>
                    <h3 class="text-lg font-black text-gray-900 mb-2">Custom UI / UX Design</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Unique, brand-aligned design that makes a lasting impression — not generic templates, but truly custom layouts.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-tachometer-alt text-xl text-slate-900"></i></div>
                    <h3 class="text-lg font-black text-gray-900 mb-2">Fast Load Speed</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Optimised images, clean code, and smart caching ensure your site loads in under 3 seconds for better conversions.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-lock text-xl text-slate-900"></i></div>
                    <h3 class="text-lg font-black text-gray-900 mb-2">SSL & Security</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Every website comes with SSL certificate, secure hosting setup, and best practices for protecting your visitors' data.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-edit text-xl text-slate-900"></i></div>
                    <h3 class="text-lg font-black text-gray-900 mb-2">CMS Integration</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Easily update content yourself with WordPress or a custom admin panel — no technical knowledge required.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-chart-line text-xl text-slate-900"></i></div>
                    <h3 class="text-lg font-black text-gray-900 mb-2">Analytics Integration</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Google Analytics and Search Console setup so you always know how your website is performing.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-headset text-xl text-slate-900"></i></div>
                    <h3 class="text-lg font-black text-gray-900 mb-2">Ongoing Support</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">We don't disappear after launch. Our team is available for updates, maintenance, and technical support.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== WHY CHOOSE US ===== -->
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-14 items-center">
                <div>
                    <span class="text-slate-900 text-sm font-bold tracking-widest uppercase">Why LITS</span>
                    <h2 class="text-3xl md:text-4xl font-black text-gray-900 mt-2 mb-6">Why Choose Us for <span class="text-primary">Website Design?</span></h2>
                    <div class="space-y-5">
                        <div class="process-step">
                            <div class="process-num"><i class="fas fa-check text-sm"></i></div>
                            <div>
                                <h4 class="font-black text-gray-900 mb-1">19+ Years of Local Experience</h4>
                                <p class="text-gray-500 text-sm leading-relaxed">We've been building websites for businesses in Ambernath, Thane, and across Maharashtra since 2007. We understand local business needs.</p>
                            </div>
                        </div>
                        <div class="process-step">
                            <div class="process-num"><i class="fas fa-check text-sm"></i></div>
                            <div>
                                <h4 class="font-black text-gray-900 mb-1">500+ Projects Delivered</h4>
                                <p class="text-gray-500 text-sm leading-relaxed">Our portfolio spans industries — retail, hospitality, healthcare, education, manufacturing, and more.</p>
                            </div>
                        </div>
                        <div class="process-step">
                            <div class="process-num"><i class="fas fa-check text-sm"></i></div>
                            <div>
                                <h4 class="font-black text-gray-900 mb-1">Transparent Pricing</h4>
                                <p class="text-gray-500 text-sm leading-relaxed">No hidden charges. We provide detailed quotes upfront so you know exactly what you're getting.</p>
                            </div>
                        </div>
                        <div class="process-step">
                            <div class="process-num"><i class="fas fa-check text-sm"></i></div>
                            <div>
                                <h4 class="font-black text-gray-900 mb-1">On-Time Delivery</h4>
                                <p class="text-gray-500 text-sm leading-relaxed">We set realistic timelines and stick to them. Your website launches when we say it will.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div>
                    <span class="text-slate-900 text-sm font-bold tracking-widest uppercase">Our Process</span>
                    <h2 class="text-3xl font-black text-gray-900 mt-2 mb-6">How We <span class="text-primary">Build Your Website</span></h2>
                    <div class="space-y-6">
                        <div class="process-step">
                            <div class="process-num text-sm">1</div>
                            <div>
                                <h4 class="font-black text-gray-900 mb-1">Discovery & Planning</h4>
                                <p class="text-gray-500 text-sm">We understand your business, target audience, and goals before designing a single pixel.</p>
                            </div>
                        </div>
                        <div class="process-step">
                            <div class="process-num text-sm">2</div>
                            <div>
                                <h4 class="font-black text-gray-900 mb-1">Design Mockup</h4>
                                <p class="text-gray-500 text-sm">We create visual designs for your approval before development — no surprises.</p>
                            </div>
                        </div>
                        <div class="process-step">
                            <div class="process-num text-sm">3</div>
                            <div>
                                <h4 class="font-black text-gray-900 mb-1">Development & Testing</h4>
                                <p class="text-gray-500 text-sm">Your website is built, tested on all devices and browsers, and optimised for speed and SEO.</p>
                            </div>
                        </div>
                        <div class="process-step">
                            <div class="process-num text-sm">4</div>
                            <div>
                                <h4 class="font-black text-gray-900 mb-1">Launch & Handover</h4>
                                <p class="text-gray-500 text-sm">We deploy your site, set up hosting, and train you to manage your content confidently.</p>
                            </div>
                        </div>
                        <div class="process-step">
                            <div class="process-num text-sm">5</div>
                            <div>
                                <h4 class="font-black text-gray-900 mb-1">Support & Growth</h4>
                                <p class="text-gray-500 text-sm">Ongoing maintenance, updates, and SEO improvements to keep your site performing at its best.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== TECH STACK ===== -->
    <section class="py-14 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <span class="text-slate-900 text-sm font-bold tracking-widest uppercase">Technologies</span>
            <h2 class="text-2xl font-black text-gray-900 mt-2 mb-8">Tools & Technologies We Use</h2>
            <div class="flex flex-wrap justify-center gap-3">
                <span class="tech-tag">HTML5</span>
                <span class="tech-tag">CSS3</span>
                <span class="tech-tag">JavaScript</span>
                <span class="tech-tag">WordPress</span>
                <span class="tech-tag">PHP</span>
                <span class="tech-tag">React</span>
                <span class="tech-tag">Tailwind CSS</span>
                <span class="tech-tag">Bootstrap</span>
                <span class="tech-tag">WooCommerce</span>
                <span class="tech-tag">MySQL</span>
                <span class="tech-tag">Figma</span>
                <span class="tech-tag">Google Analytics</span>
            </div>
        </div>
    </section>

    <!-- ===== CTA ===== -->
    <section class="py-16 bg-gray-50">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="cta-banner p-10 md:p-14 text-center relative z-10">
                <h2 class="text-3xl md:text-4xl font-black text-white mb-4">Ready for a New Website?</h2>
                <p class="text-slate-300 text-lg mb-8">Get a professional website designed for your business in Ambernath, Thane, or anywhere in Maharashtra. Free consultation, no obligation.</p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="../contact" class="inline-flex items-center gap-2 bg-white text-slate-900 font-bold px-9 py-4 rounded-full hover:bg-slate-100 transition-all shadow-lg text-base">
                        <i class="fas fa-paper-plane"></i> Get a Free Quote
                    </a>
                    <a href="tel:+919096189183" class="inline-flex items-center gap-2 border-2 border-white/40 text-white font-semibold px-9 py-4 rounded-full hover:bg-white/10 transition-all text-base">
                        <i class="fas fa-phone-alt"></i> Call Us Now
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== OTHER SERVICES ===== -->
    <section class="py-14 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h3 class="text-2xl font-black text-gray-900 mb-8 text-center">Explore Our Other Services</h3>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
                <a href="web-application" class="feature-card text-center group">
                    <div class="feature-icon mx-auto"><i class="fas fa-laptop-code text-slate-900 text-xl"></i></div>
                    <p class="text-sm font-black text-gray-900">Web Application</p>
                </a>
                <a href="api-integration" class="feature-card text-center group">
                    <div class="feature-icon mx-auto"><i class="fas fa-plug text-slate-900 text-xl"></i></div>
                    <p class="text-sm font-black text-gray-900">API Integration</p>
                </a>
                <a href="mobile-app" class="feature-card text-center group">
                    <div class="feature-icon mx-auto"><i class="fas fa-mobile-alt text-slate-900 text-xl"></i></div>
                    <p class="text-sm font-black text-gray-900">Mobile App</p>
                </a>
                <a href="embedded-systems" class="feature-card text-center group">
                    <div class="feature-icon mx-auto"><i class="fas fa-microchip text-slate-900 text-xl"></i></div>
                    <p class="text-sm font-black text-gray-900">Embedded Systems</p>
                </a>
                <a href="saas-services" class="feature-card text-center group">
                    <div class="feature-icon mx-auto"><i class="fas fa-cloud text-slate-900 text-xl"></i></div>
                    <p class="text-sm font-black text-gray-900">SaaS Services</p>
                </a>
                <a href="project-consultation" class="feature-card text-center group">
                    <div class="feature-icon mx-auto"><i class="fas fa-comments text-slate-900 text-xl"></i></div>
                    <p class="text-sm font-black text-gray-900">Consultation</p>
                </a>
            </div>
        </div>
    </section>

<?php include $path_prefix . 'includes/footer.php'; ?>
