<?php
// Default values if not defined in the page
if (!isset($page_title)) $page_title = "Leena IT Solutions | Web Design, App Development & Embedded Systems — Ambernath, Thane";
if (!isset($page_desc)) $page_desc = "Leena IT Solutions (LITS) — Trusted IT company since 2007. Expert in Website Design, Web Applications, API Integration, Android/iOS Apps, SaaS & Embedded Systems. Based in Ambernath, Thane, Maharashtra, India.";
if (!isset($page_keywords)) $page_keywords = "IT solutions Ambernath, web design Thane, web development Maharashtra, Android app development, iOS app development, API integration, embedded systems, SaaS services, project consultation, LITS, Leena IT Solutions, Sandeep Rathod";
if (!isset($canonical_url)) $canonical_url = "https://www.leenaitsolutions.in/";
if (!isset($og_title)) $og_title = $page_title;
if (!isset($og_desc)) $og_desc = $page_desc;
if (!isset($path_prefix)) $path_prefix = "";
if (!isset($page_name)) $page_name = "";

// Dynamic active state classes
$home_active = ($page_name == "home") ? "active" : "";
$services_active = ($page_name == "services") ? "active" : "";
$products_active = ($page_name == "products") ? "active" : "";
$about_active = ($page_name == "about") ? "active" : "";
$contact_active = ($page_name == "contact") ? "active" : "";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>

    <!-- ===== SEO Meta Tags ===== -->
    <meta name="description" content="<?php echo $page_desc; ?>">
    <meta name="keywords" content="<?php echo $page_keywords; ?>">
    <meta name="author" content="Leena IT Solutions">
    <meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
    <meta name="theme-color" content="#7C3AED">
    <meta name="geo.region" content="IN-MH">
    <meta name="geo.placename" content="Ambernath, Thane, Maharashtra">
    <link rel="canonical" href="<?php echo $canonical_url; ?>">

    <!-- ===== Favicon & Web App Manifest ===== -->
    <link rel="icon" type="image/png" sizes="32x32" href="<?php echo $path_prefix; ?>assets/images/favicon-32x32.png">
    <link rel="apple-touch-icon" sizes="180x180" href="<?php echo $path_prefix; ?>assets/images/apple-touch-icon.png">
    <link rel="manifest" href="<?php echo $path_prefix; ?>site.webmanifest">
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>

    <!-- ===== Open Graph / Social Sharing ===== -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo $canonical_url; ?>">
    <meta property="og:title" content="<?php echo htmlspecialchars($og_title, ENT_QUOTES, 'UTF-8'); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($og_desc, ENT_QUOTES, 'UTF-8'); ?>">
    <meta property="og:image" content="https://www.leenaitsolutions.in/assets/images/og-banner.png">
    <meta property="og:image:type" content="image/png">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="Leena IT Solutions — Web, Mobile Apps, SaaS & Embedded Systems">
    <meta property="og:site_name" content="Leena IT Solutions">
    <meta property="og:locale" content="en_IN">

    <!-- ===== Twitter Card ===== -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo htmlspecialchars($og_title, ENT_QUOTES, 'UTF-8'); ?>">
    <meta name="twitter:description" content="<?php echo htmlspecialchars($og_desc, ENT_QUOTES, 'UTF-8'); ?>">
    <meta name="twitter:image" content="https://www.leenaitsolutions.in/assets/images/og-banner.png">

    <?php if (isset($schema_json) && !empty($schema_json)): ?>
    <!-- ===== Schema.org Structured Data ===== -->
    <script type="application/ld+json">
    <?php echo $schema_json; ?>
    </script>
    <?php endif; ?>

    <link rel="stylesheet" href="<?php echo $path_prefix; ?>assets/css/tailwind.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="<?php echo $path_prefix; ?>assets/css/style.css">

    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-3QXGEMR5Z7"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag() { dataLayer.push(arguments); }
        gtag('js', new Date());
        gtag('config', 'G-3QXGEMR5Z7');
    </script>
</head>

<body class="bg-white text-gray-800 font-sans overflow-x-hidden">

    <!-- ===== NAVBAR ===== -->
    <nav id="navbar" class="fixed top-0 left-0 right-0 z-50 navbar-glass transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 md:h-18">

                <!-- LEFT: Logo + Name -->
                <a href="/" class="flex items-center gap-3">
                    <picture>
                        <source srcset="<?php echo $path_prefix; ?>assets/images/lits_logo.webp" type="image/webp">
                        <img src="<?php echo $path_prefix; ?>lits_logo.png" alt="Leena IT Solutions Logo" width="36" height="36" class="h-9 w-auto drop-shadow-lg">
                    </picture>
                    <div class="text-white font-black text-base tracking-tight leading-tight">
                        Leena IT Solutions
                    </div>
                </a>

                <!-- RIGHT: Nav links -->
                <div class="hidden md:flex items-center space-x-6 lg:space-x-7">
                    <a href="/"
                        class="nav-link text-white font-semibold text-sm tracking-wide uppercase hover:text-purple-200 transition-colors <?php echo $home_active; ?>">Home</a>

                    <!-- Services Dropdown -->
                    <div class="nav-dropdown">
                        <button class="nav-dropdown-btn nav-link text-white font-semibold text-sm tracking-wide uppercase hover:text-purple-200 transition-colors <?php echo $services_active; ?>">
                            Services <i class="fas fa-chevron-down text-[9px] ml-0.5"></i>
                        </button>
                        <div class="nav-dropdown-menu">
                            <a href="<?php echo $path_prefix; ?>services/website-design"><i class="fas fa-globe"></i>Website Design</a>
                            <a href="<?php echo $path_prefix; ?>services/web-application"><i class="fas fa-laptop-code"></i>Web Application</a>
                            <a href="<?php echo $path_prefix; ?>services/api-integration"><i class="fas fa-plug"></i>API Integration</a>
                            <div class="nav-dropdown-divider"></div>
                            <a href="<?php echo $path_prefix; ?>services/mobile-app"><i class="fas fa-mobile-alt"></i>Android / iOS App</a>
                            <a href="<?php echo $path_prefix; ?>services/embedded-systems"><i class="fas fa-microchip"></i>Embedded Systems</a>
                            <a href="<?php echo $path_prefix; ?>services/saas-services"><i class="fas fa-cloud"></i>SaaS Services</a>
                            <a href="<?php echo $path_prefix; ?>services/project-consultation"><i class="fas fa-comments"></i>Project Consultation</a>
                        </div>
                    </div>

                    <a href="<?php echo $path_prefix; ?>products"
                        class="nav-link text-white font-semibold text-sm tracking-wide uppercase hover:text-purple-200 transition-colors <?php echo $products_active; ?>">Products</a>
                    <a href="<?php echo $path_prefix; ?>about"
                        class="nav-link text-white font-semibold text-sm tracking-wide uppercase hover:text-purple-200 transition-colors <?php echo $about_active; ?>">About</a>
                    <a href="<?php echo $path_prefix; ?>contact"
                        class="nav-link text-white font-semibold text-sm tracking-wide uppercase hover:text-purple-200 transition-colors <?php echo $contact_active; ?>">Contact</a>

                    <a href="<?php echo $path_prefix; ?>contact"
                        class="inline-flex items-center gap-2 bg-white text-primary font-extrabold text-xs tracking-wider uppercase px-4 py-2.5 rounded-full shadow-md hover:bg-purple-50 hover:scale-105 transition-all">
                        <i class="fas fa-rocket text-[11px]"></i> Get a Quote
                    </a>
                </div>

                <!-- Mobile hamburger -->
                <button id="mobile-menu-btn"
                    class="md:hidden text-white p-2 rounded-lg hover:bg-white/10 transition-colors" aria-label="Menu">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden md:hidden mobile-menu-panel px-4 py-4 space-y-1">
            <a href="/"
                class="mobile-nav-item block text-white py-2.5 px-4 rounded-lg font-semibold hover:bg-white/10 transition-colors">Home</a>

            <!-- Mobile Services accordion -->
            <div>
                <button id="mobile-services-btn"
                    class="w-full flex items-center justify-between text-white py-2.5 px-4 rounded-lg font-semibold hover:bg-white/10 transition-colors">
                    <span>Services</span>
                    <i class="fas fa-chevron-down text-sm transition-transform" id="mobile-services-icon"></i>
                </button>
                <div id="mobile-services-menu" class="hidden mobile-submenu mt-1 space-y-0.5 pb-1">
                    <a href="<?php echo $path_prefix; ?>services/website-design" class="mobile-submenu-link"><i class="fas fa-globe text-purple-400 text-xs"></i>Website Design</a>
                    <a href="<?php echo $path_prefix; ?>services/web-application" class="mobile-submenu-link"><i class="fas fa-laptop-code text-purple-400 text-xs"></i>Web Application</a>
                    <a href="<?php echo $path_prefix; ?>services/api-integration" class="mobile-submenu-link"><i class="fas fa-plug text-purple-400 text-xs"></i>API Integration</a>
                    <a href="<?php echo $path_prefix; ?>services/mobile-app" class="mobile-submenu-link"><i class="fas fa-mobile-alt text-purple-400 text-xs"></i>Android / iOS App</a>
                    <a href="<?php echo $path_prefix; ?>services/embedded-systems" class="mobile-submenu-link"><i class="fas fa-microchip text-purple-400 text-xs"></i>Embedded Systems</a>
                    <a href="<?php echo $path_prefix; ?>services/saas-services" class="mobile-submenu-link"><i class="fas fa-cloud text-purple-400 text-xs"></i>SaaS Services</a>
                    <a href="<?php echo $path_prefix; ?>services/project-consultation" class="mobile-submenu-link"><i class="fas fa-comments text-purple-400 text-xs"></i>Project Consultation</a>
                </div>
            </div>

            <a href="<?php echo $path_prefix; ?>products"
                class="mobile-nav-item block text-white py-2.5 px-4 rounded-lg font-semibold hover:bg-white/10 transition-colors">Products</a>
            <a href="<?php echo $path_prefix; ?>about"
                class="mobile-nav-item block text-white py-2.5 px-4 rounded-lg font-semibold hover:bg-white/10 transition-colors">About</a>
            <a href="<?php echo $path_prefix; ?>contact"
                class="mobile-nav-item block text-white py-2.5 px-4 rounded-lg font-semibold hover:bg-white/10 transition-colors">Contact</a>
            <div class="pt-2 px-2">
                <a href="<?php echo $path_prefix; ?>contact"
                    class="mobile-nav-item flex items-center justify-center gap-2 w-full bg-white text-primary font-extrabold py-3 px-4 rounded-xl shadow-md text-sm">
                    <i class="fas fa-rocket"></i> Get a Free Quote
                </a>
            </div>
        </div>
    </nav>
