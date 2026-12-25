<?php
$page_name = "privacy";
$path_prefix = "";
$page_title = 'Privacy Policy | Leena IT Solutions — Web Design, Apps & IT Services';
$page_desc = 'Privacy Policy for Leena IT Solutions (LITS). Learn how we collect, process, and protect your personal information on our website.';
$page_keywords = 'privacy policy Leena IT Solutions, data privacy, LITS privacy, web design company Ambernath privacy';
$canonical_url = 'https://www.leenaitsolutions.in/privacy';
$schema_json = <<<'EOD'
{
      "@context": "https://schema.org",
      "@type": "WebPage",
      "name": "Privacy Policy - Leena IT Solutions",
      "url": "https://www.leenaitsolutions.in/privacy",
      "breadcrumb": {
        "@type": "BreadcrumbList",
        "itemListElement": [
          {"@type": "ListItem", "position": 1, "name": "Home", "item": "https://www.leenaitsolutions.in"},
          {"@type": "ListItem", "position": 2, "name": "Privacy Policy", "item": "https://www.leenaitsolutions.in/privacy"}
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
                <span>Privacy Policy</span>
            </nav>
            <span class="text-slate-900 text-sm font-bold tracking-widest uppercase">Privacy & Safety</span>
            <h1 class="text-4xl md:text-5xl font-black text-gray-900 mt-2 mb-4">
                Privacy <span class="text-primary">Policy</span>
            </h1>
            <p class="text-gray-500 text-lg max-w-2xl">We value your privacy. Learn how we handle, collect, and protect your information when using our website.</p>
        </div>
    </section>

    <!-- ===== PRIVACY CONTENT ===== -->
    <section class="py-16 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-3xl p-8 sm:p-12 shadow-xl border border-gray-100 space-y-8 font-outfit text-gray-600 leading-relaxed text-sm">
                
                <!-- Last Updated -->
                <div class="text-gray-400 text-xs flex items-center gap-2 pb-4 border-b border-gray-100">
                    <i class="far fa-calendar-alt"></i>
                    <span>Last Updated: <?php echo date("F d, Y"); ?></span>
                </div>

                <!-- Introduction -->
                <div class="space-y-3">
                    <h2 class="text-xl font-black text-gray-900 flex items-center gap-2.5">
                        <span class="w-1.5 h-6 bg-primary rounded-full"></span>
                        1. Introduction
                    </h2>
                    <p>
                        Welcome to <strong>Leena IT Solutions</strong> (referred to as "we", "us", "our", or "LITS"). We operate the website located at <a href="https://www.leenaitsolutions.in" class="text-slate-900 hover:underline font-semibold">https://www.leenaitsolutions.in</a>. This Privacy Policy is designed to inform you of our practices regarding the collection, use, and disclosure of personal data when you visit our website or interact with our services.
                    </p>
                </div>

                <!-- Information We Collect -->
                <div class="space-y-3">
                    <h2 class="text-xl font-black text-gray-900 flex items-center gap-2.5">
                        <span class="w-1.5 h-6 bg-primary rounded-full"></span>
                        2. Information We Collect
                    </h2>
                    <p>We may collect information under the following categories when you use our site:</p>
                    <ul class="space-y-2 mt-2 pl-4">
                        <li class="flex items-start gap-2.5">
                            <i class="fas fa-check text-xs text-slate-900 mt-1 flex-shrink-0"></i>
                            <span><strong>Personal Contact Details:</strong> When you use our contact form or inquire about services, we collect information such as your name, mobile/phone number, email address, and message details.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <i class="fas fa-check text-xs text-slate-900 mt-1 flex-shrink-0"></i>
                            <span><strong>Technical & Usage Data:</strong> We collect details about how you navigate our site, including IP address, browser type, referral pages, device type, and page visit duration.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <i class="fas fa-check text-xs text-slate-900 mt-1 flex-shrink-0"></i>
                            <span><strong>Cookies & Tracking:</strong> We use cookies to analyze web traffic trends and improve overall user experience.</span>
                        </li>
                    </ul>
                </div>

                <!-- How We Use Your Information -->
                <div class="space-y-3">
                    <h2 class="text-xl font-black text-gray-900 flex items-center gap-2.5">
                        <span class="w-1.5 h-6 bg-primary rounded-full"></span>
                        3. How We Use Your Information
                    </h2>
                    <p>The information collected is used for the following purposes:</p>
                    <ul class="space-y-2 mt-2 pl-4">
                        <li class="flex items-start gap-2.5">
                            <i class="fas fa-check text-xs text-slate-900 mt-1 flex-shrink-0"></i>
                            <span>To reply to inquiries, requests, and provide customer support.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <i class="fas fa-check text-xs text-slate-900 mt-1 flex-shrink-0"></i>
                            <span>To generate project proposals, quotations, and contract agreements.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <i class="fas fa-check text-xs text-slate-900 mt-1 flex-shrink-0"></i>
                            <span>To maintain, monitor, and optimize our website design and performance.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <i class="fas fa-check text-xs text-slate-900 mt-1 flex-shrink-0"></i>
                            <span>To comply with legal obligations.</span>
                        </li>
                    </ul>
                </div>

                <!-- Third-Party Services -->
                <div class="space-y-3">
                    <h2 class="text-xl font-black text-gray-900 flex items-center gap-2.5">
                        <span class="w-1.5 h-6 bg-primary rounded-full"></span>
                        4. Third-Party Services
                    </h2>
                    <p>We work with trusted external service providers to enable website functionality:</p>
                    <ul class="space-y-2 mt-2 pl-4">
                        <li class="flex items-start gap-2.5">
                            <i class="fas fa-check text-xs text-slate-900 mt-1 flex-shrink-0"></i>
                            <span><strong>Mailgun API:</strong> Used to securely deliver contact queries filled on our website form directly to our email mailbox.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <i class="fas fa-check text-xs text-slate-900 mt-1 flex-shrink-0"></i>
                            <span><strong>Google Analytics:</strong> Helps us analyze site traffic and user behavior patterns anonymously to make the website faster and easier to navigate.</span>
                        </li>
                    </ul>
                </div>

                <!-- Data Protection & Security -->
                <div class="space-y-3">
                    <h2 class="text-xl font-black text-gray-900 flex items-center gap-2.5">
                        <span class="w-1.5 h-6 bg-primary rounded-full"></span>
                        5. Data Protection & Security
                    </h2>
                    <p>
                        We implement appropriate technical and administrative security measures, including SSL (Secure Sockets Layer) encryption, to protect your personal details from unauthorized access, disclosure, or alteration. We do not sell, trade, or share your personal data with third-party advertising companies.
                    </p>
                </div>

                <!-- Cookies Policy -->
                <div class="space-y-3">
                    <h2 class="text-xl font-black text-gray-900 flex items-center gap-2.5">
                        <span class="w-1.5 h-6 bg-primary rounded-full"></span>
                        6. Cookies Policy
                    </h2>
                    <p>
                        Cookies are small files stored on your browser. You can configure your browser settings to reject cookies or warn you when cookies are being sent. Note that some portions of the website may not function optimally if cookies are disabled.
                    </p>
                </div>

                <!-- Your Rights -->
                <div class="space-y-3">
                    <h2 class="text-xl font-black text-gray-900 flex items-center gap-2.5">
                        <span class="w-1.5 h-6 bg-primary rounded-full"></span>
                        7. Your Rights
                    </h2>
                    <p>
                        You have the right to request access to the personal data we hold about you, request corrections to inaccurate details, or request deletion of your information from our inquiries records. Please reach out to us using the contact details below to make a request.
                    </p>
                </div>

                <!-- Contact Us -->
                <div class="p-6 bg-gray-50 rounded-2xl border border-gray-100 space-y-3 mt-6">
                    <h3 class="font-bold text-gray-900 text-base flex items-center gap-2 text-slate-900">
                        <i class="fas fa-envelope-open-text"></i>
                        Contact for Privacy Enquiries
                    </h3>
                    <p class="text-gray-500 text-xs">For any questions regarding this policy or data management requests, contact our admin team:</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs mt-2 text-gray-600 font-medium">
                        <div class="flex items-center gap-2">
                            <i class="fas fa-user text-slate-900 text-2xs"></i>
                            <span>Sandeep Rathod (Founder)</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="fas fa-envelope text-slate-900 text-2xs"></i>
                            <a href="mailto:leenaitsolutions@gmail.com" class="hover:text-slate-900 transition-colors">leenaitsolutions@gmail.com</a>
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="fas fa-phone text-slate-900 text-2xs"></i>
                            <a href="tel:+919096189183" class="hover:text-slate-900 transition-colors">+91 9096 189183</a>
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="fas fa-map-marker-alt text-slate-900 text-2xs"></i>
                            <span>Ambernath, Thane, Maharashtra - 421501</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

<?php include $path_prefix . 'includes/footer.php'; ?>
