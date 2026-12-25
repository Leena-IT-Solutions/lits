<?php
$page_name = "products";
$path_prefix = "";
$page_title = 'Products & SaaS Platforms | Leena IT Solutions — Payroll, Wheelstr, EatsOnly';
$page_desc = 'Explore ready-to-deploy software products by Leena IT Solutions (LITS) — Payroll & Attendance SaaS, Wheelstr ride-hailing platform, EatsOnly restaurant ordering, TheYeshuaa community app, and Travel management.';
$page_keywords = 'LITS products, Wheelstr app, payroll attendance system Ambernath, EatsOnly food app, software products Thane, SaaS products Maharashtra, LITS software';
$canonical_url = 'https://www.leenaitsolutions.in/products';
$schema_json = <<<'EOD'
{
      "@context": "https://schema.org",
      "@type": "CollectionPage",
      "name": "Products by Leena IT Solutions",
      "url": "https://www.leenaitsolutions.in/products",
      "breadcrumb": {
        "@type": "BreadcrumbList",
        "itemListElement": [
          {"@type": "ListItem", "position": 1, "name": "Home", "item": "https://www.leenaitsolutions.in"},
          {"@type": "ListItem", "position": 2, "name": "Products", "item": "https://www.leenaitsolutions.in/products"}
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
            <span class="text-slate-900 text-sm font-bold tracking-widest uppercase">What We've Built</span>
            <h1 class="text-4xl md:text-5xl font-black text-gray-900 mt-2 mb-4">
                Our Flagship <span class="text-primary">Software Products</span>
            </h1>
            <p class="text-gray-500 text-lg max-w-2xl mb-8">
                Production-proven SaaS platforms and white-label mobile apps engineered by LITS — launch in days instead of building from scratch for months.
            </p>
            <!-- Quick Jump Pills -->
            <div class="flex flex-wrap gap-2.5">
                <a href="#payroll" class="tech-tag hover:bg-slate-100 no-underline"><i class="fas fa-user-clock text-slate-900"></i> Payroll &amp; Attendance</a>
                <a href="#wheelstr" class="tech-tag hover:bg-slate-100 no-underline"><i class="fas fa-car text-slate-900"></i> Wheelstr</a>
                <a href="#eatsonly" class="tech-tag hover:bg-slate-100 no-underline"><i class="fas fa-utensils text-slate-900"></i> EatsOnly</a>
                <a href="#theyeshuaa" class="tech-tag hover:bg-slate-100 no-underline"><i class="fas fa-users text-slate-900"></i> TheYeshuaa</a>
                <a href="#travel" class="tech-tag hover:bg-slate-100 no-underline"><i class="fas fa-plane text-slate-900"></i> Travel ERP</a>
            </div>
        </div>
    </section>

    <!-- ===== PRODUCTS SHOWCASE ===== -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-24">

            <!-- 1. PAYROLL & ATTENDANCE -->
            <div id="payroll" class="scroll-mt-24 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                <!-- Left: Details & Pricing Badge -->
                <div class="lg:col-span-6">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-extrabold uppercase tracking-wider mb-3">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Live Cloud SaaS
                    </div>
                    <h2 class="text-3xl sm:text-4xl font-black text-gray-900 mb-3">LITS Payroll &amp; Attendance</h2>
                    <p class="text-gray-600 leading-relaxed mb-5">
                        End-to-end HR, attendance, and statutory payroll automation built specifically for Indian SMEs, schools, hospitals, and multi-branch companies. Connect biometric devices or let field staff punch in with GPS selfie verification.
                    </p>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-6">
                        <div class="flex items-center gap-2.5 text-sm text-gray-700 font-medium"><i class="fas fa-check-circle text-slate-900"></i> Biometric &amp; GPS Punch-In</div>
                        <div class="flex items-center gap-2.5 text-sm text-gray-700 font-medium"><i class="fas fa-check-circle text-slate-900"></i> 1-Click Payslip PDF &amp; Email</div>
                        <div class="flex items-center gap-2.5 text-sm text-gray-700 font-medium"><i class="fas fa-check-circle text-slate-900"></i> PF, ESIC, PT &amp; TDS Compliance</div>
                        <div class="flex items-center gap-2.5 text-sm text-gray-700 font-medium"><i class="fas fa-check-circle text-slate-900"></i> Shifts, Overtime &amp; Leave Rules</div>
                        <div class="flex items-center gap-2.5 text-sm text-gray-700 font-medium"><i class="fas fa-check-circle text-slate-900"></i> Employee Self-Service Portal</div>
                        <div class="flex items-center gap-2.5 text-sm text-gray-700 font-medium"><i class="fas fa-check-circle text-slate-900"></i> Multi-Branch Admin Console</div>
                    </div>

                    <!-- Transparent Plan Strip -->
                    <div class="bg-slate-50 border border-slate-200 rounded-2xl p-4 mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <span class="text-xs font-extrabold uppercase tracking-wider text-slate-900 block">Flexible SaaS Plans</span>
                            <span class="text-sm text-gray-700 font-semibold">Cloud subscription per employee or one-time on-premise license</span>
                        </div>
                        <a href="/contact" class="text-xs font-extrabold uppercase tracking-wider text-slate-900 hover:underline whitespace-nowrap">
                            Request Pricing &rarr;
                        </a>
                    </div>

                    <div class="flex flex-wrap gap-3">
                        <a href="https://attendance.leenaitsolutions.in" target="_blank" rel="noopener"
                            class="inline-flex items-center gap-2 bg-primary text-white font-bold px-6 py-3.5 rounded-xl hover:bg-primary-d transition-all shadow-md text-sm">
                            <i class="fas fa-external-link-alt"></i> Launch Live Portal
                        </a>
                        <a href="https://wa.me/919096189183?text=Hello%20LITS%2C%20I%20want%20a%20demo%20of%20the%20Payroll%20%26%20Attendance%20system."
                            target="_blank" rel="noopener"
                            class="inline-flex items-center gap-2 border-2 border-gray-200 text-gray-700 font-bold px-6 py-3.5 rounded-xl hover:border-slate-900 hover:text-slate-900 transition-all text-sm">
                            <i class="fab fa-whatsapp text-emerald-600 text-base"></i> Book Free Demo
                        </a>
                    </div>
                </div>

                <!-- Right: Interactive Dashboard UI Mockup -->
                <div class="lg:col-span-6">
                    <div class="rounded-3xl bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 p-5 sm:p-7 shadow-2xl">
                        <!-- Browser Window Chrome -->
                        <div class="bg-white rounded-2xl overflow-hidden shadow-lg">
                            <div class="bg-gray-100 px-4 py-2.5 border-b border-gray-200 flex items-center justify-between">
                                <div class="flex items-center gap-1.5">
                                    <span class="w-2.5 h-2.5 rounded-full bg-red-400"></span>
                                    <span class="w-2.5 h-2.5 rounded-full bg-amber-400"></span>
                                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-400"></span>
                                </div>
                                <span class="text-[11px] font-semibold text-gray-500 bg-white px-3 py-0.5 rounded-md border border-gray-200">attendance.leenaitsolutions.in</span>
                                <i class="fas fa-lock text-emerald-600 text-xs"></i>
                            </div>
                            <div class="p-5 space-y-4">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-[11px] font-bold text-gray-400 uppercase">Monthly Payroll Run</p>
                                        <p class="text-base font-black text-gray-900">December Summary &middot; 128 Staff</p>
                                    </div>
                                    <span class="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 text-xs font-extrabold">PF / ESIC Ready</span>
                                </div>
                                <div class="grid grid-cols-3 gap-3">
                                    <div class="bg-slate-100 rounded-xl p-3">
                                        <p class="text-[10px] font-bold text-gray-500 uppercase">Present Today</p>
                                        <p class="text-xl font-black text-slate-900">96.4%</p>
                                    </div>
                                    <div class="bg-gray-50 rounded-xl p-3">
                                        <p class="text-[10px] font-bold text-gray-500 uppercase">On Leave</p>
                                        <p class="text-xl font-black text-gray-900">4</p>
                                    </div>
                                    <div class="bg-emerald-50 rounded-xl p-3">
                                        <p class="text-[10px] font-bold text-gray-500 uppercase">Payslips Sent</p>
                                        <p class="text-xl font-black text-emerald-700">128/128</p>
                                    </div>
                                </div>
                                <div class="space-y-2 pt-1">
                                    <div class="flex items-center justify-between text-xs py-2 px-3 rounded-lg bg-gray-50">
                                        <span class="font-bold text-gray-800"><i class="fas fa-fingerprint text-slate-900 mr-1.5"></i> Biometric Sync (Main Branch)</span>
                                        <span class="text-emerald-600 font-bold">Online &middot; Real-time</span>
                                    </div>
                                    <div class="flex items-center justify-between text-xs py-2 px-3 rounded-lg bg-gray-50">
                                        <span class="font-bold text-gray-800"><i class="fas fa-file-invoice-dollar text-slate-900 mr-1.5"></i> Bank Salary Sheet &amp; Challan</span>
                                        <span class="text-slate-900 font-bold">1-Click Export</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <hr class="border-gray-100">

            <!-- 2. WHEELSTR -->
            <div id="wheelstr" class="scroll-mt-24 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                <!-- Left: Mobile Ride Mockup -->
                <div class="lg:col-span-6 lg:order-1 order-2">
                    <div class="rounded-3xl bg-gradient-to-br from-slate-950 via-slate-900 to-slate-800 p-5 sm:p-7 shadow-2xl">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <!-- Phone Card 1: Rider -->
                            <div class="bg-white rounded-2xl p-4 shadow-lg">
                                <div class="flex items-center justify-between mb-3">
                                    <span class="text-[10px] font-extrabold uppercase tracking-wider bg-slate-100 text-slate-900 px-2.5 py-0.5 rounded-full">Passenger App</span>
                                    <i class="fas fa-location-arrow text-slate-900 text-xs"></i>
                                </div>
                                <div class="h-24 rounded-xl bg-gradient-to-tr from-slate-100 via-slate-50 to-emerald-50 border border-slate-200 flex items-center justify-center relative mb-3 overflow-hidden">
                                    <div class="flex items-center gap-2 bg-white px-3 py-1.5 rounded-full shadow text-xs font-bold text-gray-800">
                                        <i class="fas fa-car-side text-slate-900"></i> Driver 2 mins away
                                    </div>
                                </div>
                                <div class="space-y-1.5 text-xs">
                                    <div class="flex justify-between font-bold text-gray-800"><span>Prime Sedan</span><span class="text-slate-900">&#8377;185</span></div>
                                    <div class="flex justify-between text-gray-500"><span>Auto / Mini</span><span>&#8377;110</span></div>
                                </div>
                            </div>
                            <!-- Phone Card 2: Fleet Admin -->
                            <div class="bg-white rounded-2xl p-4 shadow-lg flex flex-col justify-between">
                                <div>
                                    <div class="flex items-center justify-between mb-3">
                                        <span class="text-[10px] font-extrabold uppercase tracking-wider bg-emerald-100 text-emerald-700 px-2.5 py-0.5 rounded-full">Driver &amp; Admin</span>
                                        <i class="fas fa-satellite-dish text-emerald-600 text-xs"></i>
                                    </div>
                                    <p class="text-xs font-bold text-gray-400 uppercase">Active Fleet</p>
                                    <p class="text-2xl font-black text-gray-900 mb-3">42 Vehicles Live</p>
                                </div>
                                <div class="space-y-1.5 text-xs">
                                    <div class="py-1.5 px-2.5 rounded-lg bg-gray-50 font-semibold text-gray-700 flex justify-between"><span>SOS &amp; OTP Trip Start</span><i class="fas fa-check text-emerald-600"></i></div>
                                    <div class="py-1.5 px-2.5 rounded-lg bg-gray-50 font-semibold text-gray-700 flex justify-between"><span>UPI / Wallet Payouts</span><i class="fas fa-check text-emerald-600"></i></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: Copy -->
                <div class="lg:col-span-6 lg:order-2 order-1">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-slate-100 border border-slate-200 text-slate-900 text-xs font-extrabold uppercase tracking-wider mb-3">
                        White-Label Mobility Suite
                    </div>
                    <h2 class="text-3xl sm:text-4xl font-black text-gray-900 mb-3">Wheelstr — Ride-Hailing Platform</h2>
                    <p class="text-gray-600 leading-relaxed mb-5">
                        Launch your own city cab, auto, corporate shuttle, or outstation rental platform under your own brand. Includes native Android &amp; iOS apps for passengers and drivers plus a real-time dispatch &amp; commission dashboard.
                    </p>
                    <div class="grid grid-cols-2 gap-3 mb-6">
                        <div class="flex items-center gap-2 text-sm text-gray-700 font-medium"><i class="fas fa-check-circle text-slate-900"></i> Passenger iOS &amp; Android</div>
                        <div class="flex items-center gap-2 text-sm text-gray-700 font-medium"><i class="fas fa-check-circle text-slate-900"></i> Driver Partner App</div>
                        <div class="flex items-center gap-2 text-sm text-gray-700 font-medium"><i class="fas fa-check-circle text-slate-900"></i> Live GPS &amp; Surge Pricing</div>
                        <div class="flex items-center gap-2 text-sm text-gray-700 font-medium"><i class="fas fa-check-circle text-slate-900"></i> Fleet &amp; Payout Console</div>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <a href="https://wheelstr.com" target="_blank" rel="noopener"
                            class="inline-flex items-center gap-2 bg-primary text-white font-bold px-6 py-3.5 rounded-xl hover:bg-primary-d transition-all shadow-md text-sm">
                            <i class="fas fa-external-link-alt"></i> Visit wheelstr.com
                        </a>
                        <a href="/contact"
                            class="inline-flex items-center gap-2 border-2 border-gray-200 text-gray-700 font-bold px-6 py-3.5 rounded-xl hover:border-slate-900 hover:text-slate-900 transition-all text-sm">
                            Enquire White-Label License
                        </a>
                    </div>
                </div>
            </div>

            <hr class="border-gray-100">

            <!-- 3. EATSONLY -->
            <div id="eatsonly" class="scroll-mt-24 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                <div class="lg:col-span-6">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-amber-50 border border-amber-200 text-amber-700 text-xs font-extrabold uppercase tracking-wider mb-3">
                        0% Aggregator Commission
                    </div>
                    <h2 class="text-3xl sm:text-4xl font-black text-gray-900 mb-3">EatsOnly — Direct Restaurant Ordering</h2>
                    <p class="text-gray-600 leading-relaxed mb-5">
                        Stop losing 25–30% margin on every food order. EatsOnly gives restaurants, cloud kitchens, and cafes their own branded ordering app, website, QR dine-in menu, and kitchen display system.
                    </p>
                    <div class="grid grid-cols-2 gap-3 mb-6">
                        <div class="flex items-center gap-2 text-sm text-gray-700 font-medium"><i class="fas fa-check-circle text-slate-900"></i> Branded Ordering App</div>
                        <div class="flex items-center gap-2 text-sm text-gray-700 font-medium"><i class="fas fa-check-circle text-slate-900"></i> QR Code Table Ordering</div>
                        <div class="flex items-center gap-2 text-sm text-gray-700 font-medium"><i class="fas fa-check-circle text-slate-900"></i> Kitchen Display (KOT)</div>
                        <div class="flex items-center gap-2 text-sm text-gray-700 font-medium"><i class="fas fa-check-circle text-slate-900"></i> Direct UPI &amp; Card Settlement</div>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <a href="https://eatsonly.com" target="_blank" rel="noopener"
                            class="inline-flex items-center gap-2 bg-primary text-white font-bold px-6 py-3.5 rounded-xl hover:bg-primary-d transition-all shadow-md text-sm">
                            <i class="fas fa-external-link-alt"></i> Visit eatsonly.com
                        </a>
                        <a href="/contact"
                            class="inline-flex items-center gap-2 border-2 border-gray-200 text-gray-700 font-bold px-6 py-3.5 rounded-xl hover:border-slate-900 hover:text-slate-900 transition-all text-sm">
                            Launch for Your Restaurant
                        </a>
                    </div>
                </div>

                <!-- Right: Restaurant UI Preview -->
                <div class="lg:col-span-6">
                    <div class="rounded-3xl bg-gradient-to-br from-slate-900 to-slate-950 p-5 sm:p-7 shadow-2xl">
                        <div class="bg-white rounded-2xl p-5 shadow-lg space-y-4">
                            <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-9 h-9 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center"><i class="fas fa-utensils"></i></div>
                                    <div>
                                        <p class="text-sm font-black text-gray-900">Live Kitchen &amp; Delivery Queue</p>
                                        <p class="text-[11px] text-gray-400">Direct Orders &middot; Zero Commission</p>
                                    </div>
                                </div>
                                <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-extrabold">Accepting Orders</span>
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <div class="rounded-xl border border-gray-100 p-3 bg-gray-50">
                                    <span class="text-[10px] font-bold text-slate-900 uppercase">Order #2048 &middot; QR Table 4</span>
                                    <p class="text-xs font-bold text-gray-900 mt-1">2x Woodfired Pizza, Cold Brew</p>
                                    <p class="text-[11px] text-emerald-600 font-semibold mt-1">Paid via UPI &middot; Preparing</p>
                                </div>
                                <div class="rounded-xl border border-gray-100 p-3 bg-gray-50">
                                    <span class="text-[10px] font-bold text-amber-600 uppercase">Order #2049 &middot; Home Delivery</span>
                                    <p class="text-xs font-bold text-gray-900 mt-1">Family Biryani Combo</p>
                                    <p class="text-[11px] text-slate-900 font-semibold mt-1">Rider Assigned &middot; 12 mins</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <hr class="border-gray-100">

            <!-- 4. THEYESHUAA & 5. TRAVEL ERP (2-Column Feature Row) -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-10">
                <!-- TheYeshuaa -->
                <div id="theyeshuaa" class="scroll-mt-24 product-card flex flex-col justify-between">
                    <div>
                        <div class="product-card-header">
                            <div class="flex items-center gap-4 mb-3 relative z-10">
                                <div class="bg-white/20 rounded-xl p-3">
                                    <i class="fas fa-users text-3xl text-white"></i>
                                </div>
                                <div>
                                    <span class="product-tag bg-white/20 text-white border-0">Live on Mobile &amp; Web</span>
                                    <h2 class="text-2xl font-black text-white mt-1">TheYeshuaa</h2>
                                </div>
                            </div>
                            <p class="text-slate-300 text-sm leading-relaxed relative z-10">
                                Community &amp; congregation platform for churches and organisations — live broadcasts, sermons, event RSVPs, prayer requests, and member directory.
                            </p>
                        </div>
                        <div class="product-card-body">
                            <div class="grid grid-cols-2 gap-3 mb-5">
                                <div class="flex items-center gap-2 text-sm text-gray-600"><i class="fas fa-check-circle text-slate-900 text-xs"></i> Sermon &amp; Media Library</div>
                                <div class="flex items-center gap-2 text-sm text-gray-600"><i class="fas fa-check-circle text-slate-900 text-xs"></i> Event Calendar</div>
                                <div class="flex items-center gap-2 text-sm text-gray-600"><i class="fas fa-check-circle text-slate-900 text-xs"></i> Push Notifications</div>
                                <div class="flex items-center gap-2 text-sm text-gray-600"><i class="fas fa-check-circle text-slate-900 text-xs"></i> Live Streaming</div>
                            </div>
                            <a href="https://theyeshuaa.com" target="_blank" rel="noopener"
                                class="inline-flex items-center gap-2 bg-primary text-white font-bold px-6 py-3 rounded-xl hover:bg-primary-d transition-all text-sm">
                                <i class="fas fa-external-link-alt"></i> Visit theyeshuaa.com
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Travel Management -->
                <div id="travel" class="scroll-mt-24 product-card flex flex-col justify-between">
                    <div>
                        <div class="product-card-header">
                            <div class="flex items-center gap-4 mb-3 relative z-10">
                                <div class="bg-white/20 rounded-xl p-3">
                                    <i class="fas fa-plane text-3xl text-white"></i>
                                </div>
                                <div>
                                    <span class="product-tag bg-white/20 text-white border-0">Early Access</span>
                                    <h2 class="text-2xl font-black text-white mt-1">Travel &amp; Tour ERP</h2>
                                </div>
                            </div>
                            <p class="text-slate-300 text-sm leading-relaxed relative z-10">
                                End-to-end travel CRM, itinerary builder, supplier ledger, and booking portal for tour operators, travel agencies, and corporate travel desks.
                            </p>
                        </div>
                        <div class="product-card-body">
                            <div class="grid grid-cols-2 gap-3 mb-5">
                                <div class="flex items-center gap-2 text-sm text-gray-600"><i class="fas fa-check-circle text-slate-900 text-xs"></i> PDF Itinerary Builder</div>
                                <div class="flex items-center gap-2 text-sm text-gray-600"><i class="fas fa-check-circle text-slate-900 text-xs"></i> Lead &amp; Booking CRM</div>
                                <div class="flex items-center gap-2 text-sm text-gray-600"><i class="fas fa-check-circle text-slate-900 text-xs"></i> Customer Payment Portal</div>
                                <div class="flex items-center gap-2 text-sm text-gray-600"><i class="fas fa-check-circle text-slate-900 text-xs"></i> Vendor Accounting</div>
                            </div>
                            <a href="/contact"
                                class="inline-flex items-center gap-2 bg-primary text-white font-bold px-6 py-3 rounded-xl hover:bg-primary-d transition-all text-sm">
                                <i class="fas fa-paper-plane"></i> Request Early Access
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- ===== CUSTOM PRODUCT CTA ===== -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="cta-banner p-10 md:p-14 text-center relative z-10">
                <i class="fas fa-code text-white/30 text-6xl mb-4 block"></i>
                <h2 class="text-3xl md:text-4xl font-black text-white mb-4">Have Your Own SaaS or App Idea?</h2>
                <p class="text-slate-300 text-lg mb-8">We engineer custom software products from scratch — UI/UX, backend APIs, Flutter mobile apps, and cloud deployment.</p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="/contact" class="inline-flex items-center justify-center gap-2 bg-white text-slate-900 font-bold px-9 py-4 rounded-full hover:bg-slate-100 transition-all shadow-lg text-base">
                        <i class="fas fa-rocket"></i> Discuss Your Product
                    </a>
                    <a href="/services/project-consultation" class="inline-flex items-center justify-center gap-2 border-2 border-white/40 text-white font-semibold px-9 py-4 rounded-full hover:bg-white/10 transition-all text-base">
                        <i class="fas fa-comments"></i> Book Free Consultation
                    </a>
                </div>
            </div>
        </div>
    </section>

<?php include $path_prefix . 'includes/footer.php'; ?>
