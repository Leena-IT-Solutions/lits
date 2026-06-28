<?php
$page_name = "products";
$path_prefix = "";
$page_title = 'Products | Leena IT Solutions — Software Products by LITS, Ambernath';
$page_desc = 'Explore software products by Leena IT Solutions (LITS) — Wheelstr ride platform, Payroll & Attendance system, EatsOnly food ordering, TheYeshuaa community app, and Travel management solutions.';
$page_keywords = 'LITS products, Wheelstr app, payroll attendance system Ambernath, EatsOnly food app, software products Thane, SaaS products Maharashtra, LITS software';
$canonical_url = 'https://www.leenaitsolutions.in/products.php';
$schema_json = <<<'EOD'
{
      "@context": "https://schema.org",
      "@type": "CollectionPage",
      "name": "Products by Leena IT Solutions",
      "url": "https://www.leenaitsolutions.in/products.html",
      "breadcrumb": {
        "@type": "BreadcrumbList",
        "itemListElement": [
          {"@type": "ListItem", "position": 1, "name": "Home", "item": "https://www.leenaitsolutions.in"},
          {"@type": "ListItem", "position": 2, "name": "Products", "item": "https://www.leenaitsolutions.in/products.html"}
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
                <span>Products</span>
            </nav>
            <span class="text-primary text-sm font-bold tracking-widest uppercase">What We've Built</span>
            <h1 class="text-4xl md:text-5xl font-black text-gray-900 mt-2 mb-4">
                Our <span class="text-primary">Products</span>
            </h1>
            <p class="text-gray-500 text-lg max-w-2xl">Ready-to-use software solutions built by the LITS team — from ride platforms and food apps to payroll systems and community platforms.</p>
        </div>
    </section>

    <!-- ===== PRODUCTS GRID ===== -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- WHEELSTR -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-center mb-20">
                <div class="product-card">
                    <div class="product-card-header">
                        <div class="flex items-center gap-4 mb-3 relative z-10">
                            <div class="bg-white/20 rounded-xl p-3">
                                <i class="fas fa-car text-3xl text-white"></i>
                            </div>
                            <div>
                                <span class="product-tag bg-white/20 text-white border-0">Live Product</span>
                                <h2 class="text-2xl font-black text-white mt-1">Wheelstr</h2>
                            </div>
                        </div>
                        <p class="text-purple-100 text-sm leading-relaxed relative z-10">Ride-hailing platform connecting passengers with drivers — a complete mobility solution for local transport businesses.</p>
                    </div>
                    <div class="product-card-body">
                        <div class="grid grid-cols-2 gap-3 mb-5">
                            <div class="flex items-center gap-2 text-sm text-gray-600"><i class="fas fa-check-circle text-primary text-xs"></i> Passenger App</div>
                            <div class="flex items-center gap-2 text-sm text-gray-600"><i class="fas fa-check-circle text-primary text-xs"></i> Driver App</div>
                            <div class="flex items-center gap-2 text-sm text-gray-600"><i class="fas fa-check-circle text-primary text-xs"></i> Admin Dashboard</div>
                            <div class="flex items-center gap-2 text-sm text-gray-600"><i class="fas fa-check-circle text-primary text-xs"></i> GPS Live Tracking</div>
                            <div class="flex items-center gap-2 text-sm text-gray-600"><i class="fas fa-check-circle text-primary text-xs"></i> In-App Payments</div>
                            <div class="flex items-center gap-2 text-sm text-gray-600"><i class="fas fa-check-circle text-primary text-xs"></i> Ride History</div>
                        </div>
                        <div class="flex flex-wrap gap-2 mb-5">
                            <span class="tech-tag">Android</span>
                            <span class="tech-tag">iOS</span>
                            <span class="tech-tag">GPS</span>
                            <span class="tech-tag">Real-time</span>
                        </div>
                        <a href="https://wheelstr.com" target="_blank" rel="noopener"
                            class="inline-flex items-center gap-2 bg-primary text-white font-bold px-6 py-3 rounded-xl hover:bg-primary-d transition-all text-sm">
                            <i class="fas fa-external-link-alt"></i> Visit wheelstr.com
                        </a>
                    </div>
                </div>
                <div class="p-6">
                    <span class="text-primary text-xs font-bold tracking-widest uppercase">Ride Platform</span>
                    <h3 class="text-3xl font-black text-gray-900 mt-2 mb-4">Your Own Ride-Hailing Business</h3>
                    <p class="text-gray-600 leading-relaxed mb-4">Wheelstr is a complete ride-hailing platform similar to Ola and Uber, built for local transport entrepreneurs who want to launch their own cab service business without starting from scratch.</p>
                    <p class="text-gray-600 leading-relaxed mb-6">The platform includes fully branded Android and iOS apps for both passengers and drivers, a powerful admin panel for fleet management, and real-time GPS tracking for every ride.</p>
                    <a href="contact.php" class="inline-flex items-center gap-2 text-primary font-bold hover:text-primary-d transition-colors text-sm">
                        Enquire about licensing <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>

            <!-- PAYROLL & ATTENDANCE -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-center mb-20">
                <div class="p-6 lg:order-2">
                    <span class="text-primary text-xs font-bold tracking-widest uppercase">HR Software</span>
                    <h3 class="text-3xl font-black text-gray-900 mt-2 mb-4">Simplify HR & Payroll Operations</h3>
                    <p class="text-gray-600 leading-relaxed mb-4">The LITS Payroll & Attendance system automates the most time-consuming HR tasks for small and medium businesses — from clocking attendance to generating payslips.</p>
                    <p class="text-gray-600 leading-relaxed mb-6">Built for Indian businesses with support for CTC structures, PF, ESIC, TDS deductions, and statutory compliance. Accessible from any device via a web browser.</p>
                    <a href="contact.php" class="inline-flex items-center gap-2 text-primary font-bold hover:text-primary-d transition-colors text-sm">
                        Get a demo <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
                <div class="product-card lg:order-1">
                    <div class="product-card-header">
                        <div class="flex items-center gap-4 mb-3 relative z-10">
                            <div class="bg-white/20 rounded-xl p-3">
                                <i class="fas fa-user-clock text-3xl text-white"></i>
                            </div>
                            <div>
                                <span class="product-tag bg-white/20 text-white border-0">Live Product</span>
                                <h2 class="text-2xl font-black text-white mt-1">Payroll & Attendance</h2>
                            </div>
                        </div>
                        <p class="text-purple-100 text-sm leading-relaxed relative z-10">Complete HR management — attendance tracking, payroll processing, and statutory compliance for Indian businesses.</p>
                    </div>
                    <div class="product-card-body">
                        <div class="grid grid-cols-2 gap-3 mb-5">
                            <div class="flex items-center gap-2 text-sm text-gray-600"><i class="fas fa-check-circle text-primary text-xs"></i> Attendance Tracking</div>
                            <div class="flex items-center gap-2 text-sm text-gray-600"><i class="fas fa-check-circle text-primary text-xs"></i> Payslip Generation</div>
                            <div class="flex items-center gap-2 text-sm text-gray-600"><i class="fas fa-check-circle text-primary text-xs"></i> Leave Management</div>
                            <div class="flex items-center gap-2 text-sm text-gray-600"><i class="fas fa-check-circle text-primary text-xs"></i> PF / ESIC / TDS</div>
                            <div class="flex items-center gap-2 text-sm text-gray-600"><i class="fas fa-check-circle text-primary text-xs"></i> Reports & Analytics</div>
                            <div class="flex items-center gap-2 text-sm text-gray-600"><i class="fas fa-check-circle text-primary text-xs"></i> Multi-branch Support</div>
                        </div>
                        <div class="flex flex-wrap gap-2 mb-5">
                            <span class="tech-tag">Web App</span>
                            <span class="tech-tag">Cloud</span>
                            <span class="tech-tag">India Compliant</span>
                        </div>
                        <a href="https://attendance.leenaitsolutions.in" target="_blank" rel="noopener"
                            class="inline-flex items-center gap-2 bg-primary text-white font-bold px-6 py-3 rounded-xl hover:bg-primary-d transition-all text-sm">
                            <i class="fas fa-external-link-alt"></i> Try the Product
                        </a>
                    </div>
                </div>
            </div>

            <!-- EATSONLY -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-center mb-20">
                <div class="product-card">
                    <div class="product-card-header">
                        <div class="flex items-center gap-4 mb-3 relative z-10">
                            <div class="bg-white/20 rounded-xl p-3">
                                <i class="fas fa-utensils text-3xl text-white"></i>
                            </div>
                            <div>
                                <span class="product-tag bg-white/20 text-white border-0">Live Product</span>
                                <h2 class="text-2xl font-black text-white mt-1">EatsOnly</h2>
                            </div>
                        </div>
                        <p class="text-purple-100 text-sm leading-relaxed relative z-10">Online food ordering platform for restaurants — your own branded food delivery solution without the Swiggy / Zomato commissions.</p>
                    </div>
                    <div class="product-card-body">
                        <div class="grid grid-cols-2 gap-3 mb-5">
                            <div class="flex items-center gap-2 text-sm text-gray-600"><i class="fas fa-check-circle text-primary text-xs"></i> Online Menu</div>
                            <div class="flex items-center gap-2 text-sm text-gray-600"><i class="fas fa-check-circle text-primary text-xs"></i> Order Management</div>
                            <div class="flex items-center gap-2 text-sm text-gray-600"><i class="fas fa-check-circle text-primary text-xs"></i> Customer App</div>
                            <div class="flex items-center gap-2 text-sm text-gray-600"><i class="fas fa-check-circle text-primary text-xs"></i> Kitchen Display</div>
                            <div class="flex items-center gap-2 text-sm text-gray-600"><i class="fas fa-check-circle text-primary text-xs"></i> Delivery Tracking</div>
                            <div class="flex items-center gap-2 text-sm text-gray-600"><i class="fas fa-check-circle text-primary text-xs"></i> Payment Gateway</div>
                        </div>
                        <div class="flex flex-wrap gap-2 mb-5">
                            <span class="tech-tag">Android</span>
                            <span class="tech-tag">iOS</span>
                            <span class="tech-tag">Web</span>
                        </div>
                        <a href="https://eatsonly.com" target="_blank" rel="noopener"
                            class="inline-flex items-center gap-2 bg-primary text-white font-bold px-6 py-3 rounded-xl hover:bg-primary-d transition-all text-sm">
                            <i class="fas fa-external-link-alt"></i> Visit eatsonly.com
                        </a>
                    </div>
                </div>
                <div class="p-6">
                    <span class="text-primary text-xs font-bold tracking-widest uppercase">Food Tech</span>
                    <h3 class="text-3xl font-black text-gray-900 mt-2 mb-4">Your Restaurant, Your Orders</h3>
                    <p class="text-gray-600 leading-relaxed mb-4">EatsOnly helps restaurants take online orders directly from customers — no third-party aggregator fees. Build your own loyal customer base with a branded app and website.</p>
                    <p class="text-gray-600 leading-relaxed mb-6">From a simple QR-code table ordering system to a full delivery app with real-time order tracking, EatsOnly is built for restaurants of all sizes.</p>
                    <a href="contact.php" class="inline-flex items-center gap-2 text-primary font-bold hover:text-primary-d transition-colors text-sm">
                        Start for your restaurant <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>

            <!-- THEYESHUAA -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-center mb-20">
                <div class="p-6 lg:order-2">
                    <span class="text-primary text-xs font-bold tracking-widest uppercase">Community App</span>
                    <h3 class="text-3xl font-black text-gray-900 mt-2 mb-4">Connect Your Community</h3>
                    <p class="text-gray-600 leading-relaxed mb-4">TheYeshuaa is a community platform built for churches and religious organisations to stay connected with their congregation — share sermons, announce events, and grow together.</p>
                    <p class="text-gray-600 leading-relaxed mb-6">Available as a mobile app, it brings your community closer with live streaming, event calendars, prayer requests, and push notifications.</p>
                    <a href="contact.php" class="inline-flex items-center gap-2 text-primary font-bold hover:text-primary-d transition-colors text-sm">
                        Build your community app <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
                <div class="product-card lg:order-1">
                    <div class="product-card-header">
                        <div class="flex items-center gap-4 mb-3 relative z-10">
                            <div class="bg-white/20 rounded-xl p-3">
                                <i class="fas fa-church text-3xl text-white"></i>
                            </div>
                            <div>
                                <span class="product-tag bg-white/20 text-white border-0">Live Product</span>
                                <h2 class="text-2xl font-black text-white mt-1">TheYeshuaa</h2>
                            </div>
                        </div>
                        <p class="text-purple-100 text-sm leading-relaxed relative z-10">Community platform for churches — events, sermons, announcements, and congregation management in one place.</p>
                    </div>
                    <div class="product-card-body">
                        <div class="grid grid-cols-2 gap-3 mb-5">
                            <div class="flex items-center gap-2 text-sm text-gray-600"><i class="fas fa-check-circle text-primary text-xs"></i> Sermon Library</div>
                            <div class="flex items-center gap-2 text-sm text-gray-600"><i class="fas fa-check-circle text-primary text-xs"></i> Event Calendar</div>
                            <div class="flex items-center gap-2 text-sm text-gray-600"><i class="fas fa-check-circle text-primary text-xs"></i> Push Notifications</div>
                            <div class="flex items-center gap-2 text-sm text-gray-600"><i class="fas fa-check-circle text-primary text-xs"></i> Prayer Requests</div>
                            <div class="flex items-center gap-2 text-sm text-gray-600"><i class="fas fa-check-circle text-primary text-xs"></i> Member Directory</div>
                            <div class="flex items-center gap-2 text-sm text-gray-600"><i class="fas fa-check-circle text-primary text-xs"></i> Live Streaming</div>
                        </div>
                        <div class="flex flex-wrap gap-2 mb-5">
                            <span class="tech-tag">Android</span>
                            <span class="tech-tag">iOS</span>
                            <span class="tech-tag">Web</span>
                        </div>
                        <a href="https://theyeshuaa.com" target="_blank" rel="noopener"
                            class="inline-flex items-center gap-2 bg-primary text-white font-bold px-6 py-3 rounded-xl hover:bg-primary-d transition-all text-sm">
                            <i class="fas fa-external-link-alt"></i> Visit theyeshuaa.com
                        </a>
                    </div>
                </div>
            </div>

            <!-- TRAVEL -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-10 items-center">
                <div class="product-card">
                    <div class="product-card-header">
                        <div class="flex items-center gap-4 mb-3 relative z-10">
                            <div class="bg-white/20 rounded-xl p-3">
                                <i class="fas fa-plane text-3xl text-white"></i>
                            </div>
                            <div>
                                <span class="product-tag bg-white/20 text-white border-0">In Development</span>
                                <h2 class="text-2xl font-black text-white mt-1">Travel Management</h2>
                            </div>
                        </div>
                        <p class="text-purple-100 text-sm leading-relaxed relative z-10">End-to-end travel booking and management platform for tour operators, travel agencies, and corporate travel desks.</p>
                    </div>
                    <div class="product-card-body">
                        <div class="grid grid-cols-2 gap-3 mb-5">
                            <div class="flex items-center gap-2 text-sm text-gray-600"><i class="fas fa-check-circle text-primary text-xs"></i> Package Booking</div>
                            <div class="flex items-center gap-2 text-sm text-gray-600"><i class="fas fa-check-circle text-primary text-xs"></i> Itinerary Builder</div>
                            <div class="flex items-center gap-2 text-sm text-gray-600"><i class="fas fa-check-circle text-primary text-xs"></i> Customer Portal</div>
                            <div class="flex items-center gap-2 text-sm text-gray-600"><i class="fas fa-check-circle text-primary text-xs"></i> Payment Tracking</div>
                            <div class="flex items-center gap-2 text-sm text-gray-600"><i class="fas fa-check-circle text-primary text-xs"></i> Supplier Management</div>
                            <div class="flex items-center gap-2 text-sm text-gray-600"><i class="fas fa-check-circle text-primary text-xs"></i> Reports</div>
                        </div>
                        <div class="flex flex-wrap gap-2 mb-5">
                            <span class="tech-tag">Web App</span>
                            <span class="tech-tag">Mobile</span>
                            <span class="tech-tag">Cloud</span>
                        </div>
                        <a href="contact.php"
                            class="inline-flex items-center gap-2 bg-primary text-white font-bold px-6 py-3 rounded-xl hover:bg-primary-d transition-all text-sm">
                            <i class="fas fa-paper-plane"></i> Request Early Access
                        </a>
                    </div>
                </div>
                <div class="p-6">
                    <span class="text-primary text-xs font-bold tracking-widest uppercase">Travel Tech</span>
                    <h3 class="text-3xl font-black text-gray-900 mt-2 mb-4">Modernise Your Travel Business</h3>
                    <p class="text-gray-600 leading-relaxed mb-4">Our Travel Management platform helps tour operators and travel agencies streamline operations — from lead capture and package creation to booking confirmation and customer communication.</p>
                    <p class="text-gray-600 leading-relaxed mb-6">Say goodbye to spreadsheets. Manage enquiries, bookings, payments, and supplier accounts from a single dashboard — accessible on any device.</p>
                    <a href="contact.php" class="inline-flex items-center gap-2 text-primary font-bold hover:text-primary-d transition-colors text-sm">
                        Join the waitlist <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>

        </div>
    </section>

    <!-- ===== CUSTOM PRODUCT CTA ===== -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="cta-banner p-10 md:p-14 text-center relative z-10">
                <i class="fas fa-code text-white/30 text-6xl mb-4 block"></i>
                <h2 class="text-3xl md:text-4xl font-black text-white mb-4">Need a Custom Product?</h2>
                <p class="text-purple-100 text-lg mb-8">We build software products from scratch — your idea, our engineering. Let's turn your vision into a market-ready product.</p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="contact.php" class="inline-flex items-center gap-2 bg-white text-primary font-bold px-9 py-4 rounded-full hover:bg-purple-50 transition-all shadow-lg text-base">
                        <i class="fas fa-rocket"></i> Start Your Product
                    </a>
                    <a href="services/project-consultation.php" class="inline-flex items-center gap-2 border-2 border-white/40 text-white font-semibold px-9 py-4 rounded-full hover:bg-white/10 transition-all text-base">
                        <i class="fas fa-comments"></i> Free Consultation
                    </a>
                </div>
            </div>
        </div>
    </section>

<?php include $path_prefix . 'includes/footer.php'; ?>
