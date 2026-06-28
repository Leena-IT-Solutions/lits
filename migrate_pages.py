import os
import re
import json
import ast

# Define directory structures
ROOT_DIR = "/Users/sandeep/Projects/leenaitsolutions.in/website"
SERVICES_DIR = os.path.join(ROOT_DIR, "services")
CITY_DIR = os.path.join(ROOT_DIR, "city")

# Service detailed specifications
SERVICES_METADATA = {
    "web-application.html": {
        "title_suffix": "Web Application",
        "icon": "fa-laptop-code",
        "intro_title": "Custom Web Application Development",
        "intro_desc": "Secure, scalable, and high-performance custom web applications built to streamline your business operations, automate workflows, and drive business efficiency.",
        "features": [
            {"title": "Custom ERP & CRM", "icon": "fa-briefcase", "desc": "Tailored Enterprise Resource Planning and Customer Relationship Management systems built around your specific business flows."},
            {"title": "Business Dashboards", "icon": "fa-chart-pie", "desc": "Interactive, real-time data visualization dashboards offering key business metrics at a single glance."},
            {"title": "Secure Customer Portals", "icon": "fa-user-shield", "desc": "Safe, user-friendly customer and vendor portal systems for seamless transactions and communication."},
            {"title": "Scalable Backend", "icon": "fa-database", "desc": "Robust backend architectures built using high-performance technologies, capable of scaling to handle high traffic and loads."},
            {"title": "Cloud Integration", "icon": "fa-cloud-upload-alt", "desc": "Seamless hosting and deployment on modern cloud platforms (AWS, Azure, DigitalOcean) for 99.9% uptime."},
            {"title": "Access Control & Roles", "icon": "fa-users-cog", "desc": "Advanced role-based access control (RBAC) ensuring precise permissions for admin, staff, and customers."},
            {"title": "E-Commerce & Billing", "icon": "fa-file-invoice-dollar", "desc": "Automated invoicing, online billing, payment gateway integration, and transaction tracking."},
            {"title": "Responsive Layouts", "icon": "fa-laptop", "desc": "Web applications optimized to work flawlessly on smartphones, tablets, laptops, and desktops."},
            {"title": "API Integrations", "icon": "fa-link", "desc": "Out-of-the-box integrations with third-party payment gateways, SMS engines, WhatsApp API, and accounting tools."}
        ],
        "why_lits": [
            {"title": "Tailored Software Solutions", "desc": "We don't believe in one-size-fits-all. We build custom software designed specifically for your unique operations."},
            {"title": "Robust Architecture", "desc": "Our systems are engineered using stable and modern technology stacks to ensure zero downtime and maximum performance."},
            {"title": "Data Security First", "desc": "We implement enterprise-grade security protocols, encryption, and secure hosting settings to protect your business intelligence."},
            {"title": "Long-Term Support & Updates", "desc": "We provide regular security patches, bug fixes, feature upgrades, and constant support post-launch."}
        ],
        "tech_stack": ["PHP", "Node.js", "Python", "React", "Vue", "HTML5", "CSS3", "Tailwind CSS", "MySQL", "PostgreSQL", "MongoDB", "AWS", "DigitalOcean", "REST API", "Git"]
    },
    "api-integration.html": {
        "title_suffix": "API Integration",
        "icon": "fa-plug",
        "intro_title": "Seamless API Integration Services",
        "intro_desc": "Connect your website, software, or application with third-party platforms, payment gateways, logistics engines, and SMS/WhatsApp services smoothly.",
        "features": [
            {"title": "Payment Gateways", "icon": "fa-credit-card", "desc": "Integration of secure payment processors like Razorpay, Paytm, Cashfree, PayPal, and Stripe for automated payments."},
            {"title": "WhatsApp Business API", "icon": "fa-comments", "desc": "Automated messaging, WhatsApp chatbots, order notifications, and status alerts directly to customer phones."},
            {"title": "SMS & Email Engines", "icon": "fa-envelope-open-text", "desc": "Integration of reliable gateways (Twilio, Sendgrid, MSG91) for OTP verification and automated transactional alerts."},
            {"title": "Logistics & Shipping", "icon": "fa-shipping-fast", "desc": "Live shipping rates, automated shipping label generation, and real-time tracking via Delhivery, Shiprocket, or FedEx APIs."},
            {"title": "CRM & ERP Sync", "icon": "fa-sync", "desc": "Direct connection with top platforms like Salesforce, HubSpot, Zoho CRM, and Tally ERP for real-time synchronization."},
            {"title": "Google Maps Platform", "icon": "fa-map-marked-alt", "desc": "Map visualization, geocoding, store locators, distance calculations, and address autocomplete API integrations."},
            {"title": "Social Authentication", "icon": "fa-sign-in-alt", "desc": "Quick and secure registration using Google, Facebook, Apple, and LinkedIn OAuth API systems."},
            {"title": "Custom RESTful APIs", "icon": "fa-code", "desc": "Development of clean, secure, and fully-documented REST or GraphQL APIs for your internal systems or mobile apps."},
            {"title": "Security & Webhooks", "icon": "fa-key", "desc": "Secure tokens (JWT, OAuth2), API key management, and webhook setups to handle instant push notifications."}
        ],
        "why_lits": [
            {"title": "Flawless Synchronization", "desc": "Real-time data updates across platforms, eliminating manual double-entry and administrative errors."},
            {"title": "Enhanced Security Protocols", "desc": "We secure all data transfers using HTTPS encryption, OAuth protocols, and IP-whitelisting tools."},
            {"title": "Optimized API Calls", "desc": "We write efficient caching layers and database queries to minimize API cost and maximize connection speed."},
            {"title": "Thorough Testing & Logs", "desc": "Comprehensive monitoring, error logging, and retry mechanisms to handle third-party downtime gracefully."}
        ],
        "tech_stack": ["REST API", "SOAP API", "GraphQL", "Webhooks", "PHP", "Node.js", "JSON", "XML", "OAuth 2.0", "JWT", "Razorpay", "Twilio", "SendGrid", "Postman", "Git"]
    },
    "mobile-app.html": {
        "title_suffix": "Android / iOS App",
        "icon": "fa-mobile-alt",
        "intro_title": "Android & iOS Mobile App Development",
        "intro_desc": "Creative and native mobile app development services, building interactive Android and iOS applications designed to engage users and scale your business.",
        "features": [
            {"title": "Native iOS Apps", "icon": "fa-apple", "desc": "High-performance Swift and Objective-C applications built for iPhones and iPads, complying with Apple Guidelines."},
            {"title": "Native Android Apps", "icon": "fa-android", "desc": "Feature-rich Kotlin and Java mobile apps optimized to run smoothly on diverse Android smartphones and devices."},
            {"title": "Cross-Platform Flutter", "icon": "fa-mobile", "desc": "Modern Flutter and React Native apps that run flawlessly on both iOS and Android from a single shared codebase."},
            {"title": "Beautiful UI / UX", "icon": "fa-pencil-ruler", "desc": "Modern, intuitive, and highly-engaging mobile user interface designs crafted for seamless navigation."},
            {"title": "Offline Synchronization", "icon": "fa-wifi", "desc": "Local offline database support ensuring key app features continue to function without internet connection."},
            {"title": "Push Notifications", "icon": "fa-bell", "desc": "Keep users engaged with targeted, rich-media push notifications using Firebase Cloud Messaging (FCM)."},
            {"title": "App Store Publishing", "icon": "fa-upload", "desc": "Complete assistance in preparing, testing, and successfully submitting apps to the Play Store and App Store."},
            {"title": "Secure Authentication", "icon": "fa-shield-alt", "desc": "Secure login systems via OTP verification, Biometric unlock (FaceID/Fingerprint), and social integrations."},
            {"title": "In-App Purchases", "icon": "fa-shopping-bag", "desc": "Seamless integration of digital store purchases, subscriptions, and payment gateways for mobile monetization."}
        ],
        "why_lits": [
            {"title": "Platform Versatility", "desc": "Whether it's a dedicated native app or a cost-effective cross-platform solution, we guide you to the right platform choice."},
            {"title": "Modern Tech Frameworks", "desc": "We use cutting-edge technology such as Flutter, React Native, and Swift to create speedy, lightweight apps."},
            {"title": "Interactive User Interface", "desc": "We pay hyper-attention to user interactions, transitions, layouts, and responsiveness to delight your customers."},
            {"title": "End-to-End Delivery", "desc": "We cover everything from initial app wireframes to app store deployments, along with lifelong maintenance."}
        ],
        "tech_stack": ["Flutter", "React Native", "Dart", "JavaScript", "Kotlin", "Swift", "Android Studio", "Xcode", "Firebase", "Node.js", "REST API", "SQLite", "App Store", "Google Play"]
    },
    "embedded-systems.html": {
        "title_suffix": "Embedded Systems",
        "icon": "fa-microchip",
        "intro_title": "Professional Embedded Systems & IoT Solutions",
        "intro_desc": "Custom hardware programming, firmware development, smart IoT solutions, and industrial automation designed for specialized hardware requirements.",
        "features": [
            {"title": "Firmware Development", "icon": "fa-terminal", "desc": "Custom, optimized low-level firmware coded in C/C++ for various microcontrollers (AVR, PIC, STM32, ESP32)."},
            {"title": "IoT System Engineering", "icon": "fa-broadcast-tower", "desc": "Connected Internet-of-Things (IoT) ecosystems linking physical sensors to remote cloud dashboards."},
            {"title": "Industrial Automation", "icon": "fa-industry", "desc": "Custom control loops, sensor data logging, motor control systems, and automated machine monitoring."},
            {"title": "Wireless Interfaces", "icon": "fa-satellite-dish", "desc": "Integration of wireless protocols like Bluetooth Low Energy (BLE), Wi-Fi, LoRaWAN, Zigbee, and GSM modules."},
            {"title": "Sensor Integration", "icon": "fa-eye", "desc": "Precise interfacing with digital/analog sensors for temperature, humidity, pressure, GPS, RFID, and motion tracking."},
            {"title": "Custom PCB Design", "icon": "fa-microchip", "desc": "Designing optimized, reliable, and noise-immune printed circuit board layouts for production-ready hardware."},
            {"title": "Real-Time Operating Systems", "icon": "fa-clock", "desc": "Utilizing RTOS (FreeRTOS) for time-critical, multi-tasking industrial and commercial embedded products."},
            {"title": "Smart Energy Systems", "icon": "fa-battery-three-quarters", "desc": "Building low-power, battery-optimized embedded devices with sleep states for prolonged operation."},
            {"title": "Hardware Debugging", "icon": "fa-tools", "desc": "Thorough hardware-in-the-loop (HIL) testing, oscilloscope diagnostics, and signal-integrity analysis."}
        ],
        "why_lits": [
            {"title": "17+ Years of Core Expertise", "desc": "Our deep technical expertise in hardware, microcontrollers, and low-level firmware goes back to our inception in 2007."},
            {"title": "Industrial Grade Reliability", "desc": "We build robust embedded code designed to operate 24/7 without hangs or logic errors in tough industrial environments."},
            {"title": "Custom Hardware Design", "desc": "From breadboard prototyping to professional PCB design, we handle the complete electronics lifecycle."},
            {"title": "Smart IoT Cloud Sync", "desc": "We seamlessly bridge hardware and software by designing custom APIs to sync device data to secure web portals."}
        ],
        "tech_stack": ["Embedded C", "C++", "Assembly", "Arduino", "ESP32", "STM32", "Arduino IDE", "FreeRTOS", "PCB Design", "Eagle", "EasyEDA", "MQTT", "Bluetooth", "Wi-Fi", "LoRa", "Git"]
    },
    "saas-services.html": {
        "title_suffix": "SaaS Services",
        "icon": "fa-cloud",
        "intro_title": "Scalable SaaS Product Development",
        "intro_desc": "Design, build, and deploy multi-tenant Software-as-a-Service (SaaS) products with robust subscription models, secure user segregation, and high scalability.",
        "features": [
            {"title": "Multi-Tenant Architecture", "icon": "fa-building", "desc": "Secure database isolation or tenant-logical separation ensuring each customer's company data is fully secure."},
            {"title": "Subscription Engine", "icon": "fa-calendar-alt", "desc": "Automated recurring billing integration with Stripe Billing, Chargebee, or custom payment recurring logic."},
            {"title": "User Roles & Groups", "icon": "fa-users", "desc": "Dynamic team configurations, multi-user workspaces, invite flows, and granular organization permission systems."},
            {"title": "API-First Infrastructure", "icon": "fa-project-diagram", "desc": "Building a robust REST/GraphQL API foundation, allowing tenants to integrate with third-party software."},
            {"title": "Resource Metering", "icon": "fa-tachometer-alt", "desc": "Custom usage monitoring and metering systems for tiered billing based on server space, API hits, or users."},
            {"title": "Tenant Onboarding", "icon": "fa-rocket", "desc": "Fully automated self-serve sign-up, email verification, workspace creation, and feature walk-through modules."},
            {"title": "White Label Options", "icon": "fa-tags", "desc": "Custom domain mapping, brand logo customization, and theme custom color controls per customer."},
            {"title": "High-Availability Cloud", "icon": "fa-server", "desc": "Elastic hosting environments (AWS, GCP) that auto-scale horizontally to maintain speed as active users grow."},
            {"title": "Central Admin Dashboard", "icon": "fa-cogs", "desc": "Powerful master management panel to monitor system logs, billing analytics, tenant activities, and server health."}
        ],
        "why_lits": [
            {"title": "SaaS Architecture Experts", "desc": "We know the intricacies of multi-tenancy, data separation, routing, and scalable subscription strategies."},
            {"title": "Speed-to-Market Model", "desc": "We leverage reliable, modern starter frameworks to build and launch your SaaS MVP (Minimum Viable Product) quickly."},
            {"title": "Elastic Cloud Scalability", "desc": "We architect hosting blueprints that start low-cost and scale up dynamically as your paying customer count grows."},
            {"title": "Ironclad Security & Uptime", "desc": "Comprehensive security auditing, database backups, SSL encryption, and DDoS protection for tenant comfort."}
        ],
        "tech_stack": ["PHP", "Laravel", "React", "Vue.js", "MySQL", "AWS (EC2, RDS, S3)", "Redis", "Docker", "Tailwind CSS", "Stripe Billing", "Node.js", "Git", "Nginx"]
    },
    "project-consultation.html": {
        "title_suffix": "Project Consultation",
        "icon": "fa-comments",
        "intro_title": "Expert IT Project Consultation",
        "intro_desc": "Strategic technology advisory, database architecture review, technology stack selection, and digital transformation roadmaps designed for your company.",
        "features": [
            {"title": "Tech Stack Advisory", "icon": "fa-cogs", "desc": "Selecting the most cost-effective, scalable, and modern technologies suited for your unique software venture."},
            {"title": "System Architecture Design", "icon": "fa-network-wired", "desc": "Designing detailed UML diagrams, database schemas, and microservice/monolithic architectural blueprints."},
            {"title": "Legacy System Modernization", "icon": "fa-history", "desc": "Auditing and planning the migration of old, slow, insecure, and outdated platforms to modern tech frameworks."},
            {"title": "Security & Vulnerability Audit", "icon": "fa-shield-virus", "desc": "Reviewing server configurations, code logic, and database permissions to spot and mitigate security risks."},
            {"title": "Cloud Blueprinting", "icon": "fa-cloud", "desc": "Mapping cost-effective cloud hosting infrastructure (AWS, Azure, DigitalOcean) to prevent resource over-spending."},
            {"title": "Performance Benchmarking", "icon": "fa-tachometer-alt", "desc": "Finding database bottlenecks, slow queries, heavy image rendering issues, and optimizing load times."},
            {"title": "Development Workflow Audits", "icon": "fa-random", "desc": "Setting up professional Git pipelines, automated CI/CD builds, code styling guidelines, and dev workflows."},
            {"title": "Cost Estimation & Budgeting", "icon": "fa-file-invoice-dollar", "desc": "Detailed technical analysis of project scope, timelines, hardware needs, and development budget planning."},
            {"title": "Digital Transformation", "icon": "fa-lightbulb", "desc": "Strategic guidance for traditional brick-and-mortar companies to successfully automate core tasks via IT software."}
        ],
        "why_lits": [
            {"title": "17+ Years of Industry Wisdom", "desc": "Tap directly into our rich developer experience across 500+ built projects since 2007."},
            {"title": "Honest & Clear Direction", "desc": "We do not use confusing buzzwords. We give you direct, practical, and highly-executable tech advice."},
            {"title": "Unbiased Recommendations", "desc": "We have no exclusive platform ties — we suggest tech based entirely on what fits your budget and scaling needs."},
            {"title": "Actionable Blueprints", "desc": "You receive comprehensive system blueprints, flowcharts, database plans, and timeline schedules ready for development."}
        ],
        "tech_stack": ["Tech Consulting", "System Architecture", "UML", "Database Schema Design", "AWS Arch", "Performance Tuning", "Security Auditing", "Agile Methodology"]
    }
}

ALL_CITIES = [
    {"slug": "ambernath", "name": "Ambernath"},
    {"slug": "badlapur", "name": "Badlapur"},
    {"slug": "ulhasnagar", "name": "Ulhasnagar"},
    {"slug": "kalyan", "name": "Kalyan"},
    {"slug": "dombivali", "name": "Dombivali"},
    {"slug": "thane", "name": "Thane"},
    {"slug": "mumbai", "name": "Mumbai"},
    {"slug": "navi-mumbai", "name": "Navi Mumbai"},
    {"slug": "pune", "name": "Pune"}
]

def clean_html_to_php_links(text):
    """Replace all .html references in links to .php, except external domains."""
    # Pattern to match links pointing to local html files (e.g., about.html, services/website-design.html, city/kalyan.html)
    # We can perform a general regex substitution for strings ending in .html
    def repl(match):
        link = match.group(1)
        if link.startswith("http://") or link.startswith("https://") or link.startswith("mailto:") or link.startswith("tel:"):
            return match.group(0)
        
        # Replace .html with .php
        new_link = re.sub(r'\.html$', '.php', link)
        new_link = re.sub(r'\.html#', '.php#', new_link)
        return f'href="{new_link}"'

    return re.sub(r'href="([^"]+?\.html(?:#[^"]*)?)"', repl, text)

def extract_meta(file_path):
    """Extracts title, meta tags, and ld+json schemas from a file."""
    with open(file_path, "r", encoding="utf-8") as f:
        content = f.read()

    # Extract title
    title_match = re.search(r"<title>(.*?)</title>", content, re.DOTALL | re.IGNORECASE)
    title = title_match.group(1).strip() if title_match else ""

    # Extract description
    desc_match = re.search(r'<meta\s+name="description"\s+content="([^"]*?)"', content, re.DOTALL | re.IGNORECASE)
    if not desc_match:
        desc_match = re.search(r'<meta\s+content="([^"]*?)"\s+name="description"', content, re.DOTALL | re.IGNORECASE)
    desc = desc_match.group(1).strip() if desc_match else ""

    # Extract keywords
    keys_match = re.search(r'<meta\s+name="keywords"\s+content="([^"]*?)"', content, re.DOTALL | re.IGNORECASE)
    if not keys_match:
        keys_match = re.search(r'<meta\s+content="([^"]*?)"\s+name="keywords"', content, re.DOTALL | re.IGNORECASE)
    keywords = keys_match.group(1).strip() if keys_match else ""

    # Extract canonical
    canonical_match = re.search(r'<link\s+rel="canonical"\s+href="([^"]*?)"', content, re.DOTALL | re.IGNORECASE)
    canonical = canonical_match.group(1).strip() if canonical_match else ""
    canonical = re.sub(r'\.html$', '.php', canonical)

    # Extract JSON-LD script blocks
    schema_json = ""
    schema_matches = re.findall(r'<script\s+type="application/ld\+json"\s*>(.*?)</script>', content, re.DOTALL | re.IGNORECASE)
    if schema_matches:
        # Join multiple schemas if there are multiple script tags, clean up trailing/leading white space
        schema_json = "\n    ".join([s.strip() for s in schema_matches])

    return title, desc, keywords, canonical, schema_json, content

def migrate_root_pages():
    print("Migrating root pages...")
    root_pages = [
        {"file": "index.html", "name": "home"},
        {"file": "about.html", "name": "about"},
        {"file": "products.html", "name": "products"},
        {"file": "contact.html", "name": "contact"}
    ]

    for page in root_pages:
        html_path = os.path.join(ROOT_DIR, page["file"])
        php_path = os.path.join(ROOT_DIR, page["file"].replace(".html", ".php"))

        if not os.path.exists(html_path):
            print(f"Skipping {page['file']}, file not found.")
            continue

        title, desc, keywords, canonical, schema_json, raw_content = extract_meta(html_path)

        # Locate the body section from end of </nav> to start of footer or whatsapp float or bottom script
        # In our root files, navigation menu is closed by </nav>
        split_nav = raw_content.split("</nav>")
        if len(split_nav) < 2:
            print(f"Error: could not split by </nav> in {page['file']}")
            continue
        
        body_and_footer = "</nav>".join(split_nav[1:])

        # Split footer
        footer_marker = "<!-- ===== FOOTER ===== -->"
        if footer_marker not in body_and_footer:
            footer_marker = "<!-- FOOTER -->"
        if footer_marker not in body_and_footer:
            footer_marker = "<footer"
        
        split_footer = body_and_footer.split(footer_marker)
        body_content = split_footer[0]

        # Clean links inside the body content
        body_content = clean_html_to_php_links(body_content)

        # Remove leading/trailing newlines
        body_content = body_content.strip()

        # Build PHP content
        php_code = f"""<?php
$page_name = "{page['name']}";
$path_prefix = "";
$page_title = {repr(title)};
$page_desc = {repr(desc)};
$page_keywords = {repr(keywords)};
$canonical_url = {repr(canonical)};
$schema_json = <<<'EOD'
{schema_json}
EOD;

include $path_prefix . 'includes/header.php';
?>

{body_content}

<?php include $path_prefix . 'includes/footer.php'; ?>
"""
        with open(php_path, "w", encoding="utf-8") as f:
            f.write(php_code)

        print(f"Successfully converted root page: {page['file']} -> {page['file'].replace('.html', '.php')}")

def migrate_website_design_service():
    print("Migrating website-design service template...")
    html_path = os.path.join(SERVICES_DIR, "website-design.html")
    php_path = os.path.join(SERVICES_DIR, "website-design.php")

    if not os.path.exists(html_path):
        print("Error: website-design.html template not found.")
        return

    title, desc, keywords, canonical, schema_json, raw_content = extract_meta(html_path)

    # Locate body content between end of </nav> and footer
    split_nav = raw_content.split("</nav>")
    body_and_footer = "</nav>".join(split_nav[1:])

    footer_marker = "<!-- ===== FOOTER ===== -->"
    if footer_marker not in body_and_footer:
        footer_marker = "<footer"
    
    split_footer = body_and_footer.split(footer_marker)
    body_content = split_footer[0]

    body_content = clean_html_to_php_links(body_content)
    body_content = body_content.strip()

    php_code = f"""<?php
$page_name = "services";
$path_prefix = "../";
$page_title = {repr(title)};
$page_desc = {repr(desc)};
$page_keywords = {repr(keywords)};
$canonical_url = {repr(canonical)};
$schema_json = <<<'EOD'
{schema_json}
EOD;

include $path_prefix . 'includes/header.php';
?>

{body_content}

<?php include $path_prefix . 'includes/footer.php'; ?>
"""
    with open(php_path, "w", encoding="utf-8") as f:
        f.write(php_code)

    print("Successfully converted services template: website-design.html -> website-design.php")

def generate_other_services_body(meta, title, service_file):
    """Generates high-fidelity body copy for placeholder service pages based on the layout of website-design.html."""
    
    # Feature grid cards
    features_html = ""
    for feat in meta["features"]:
        features_html += f"""                <div class="feature-card">
                    <div class="feature-icon"><i class="fas {feat['icon']} text-xl text-primary"></i></div>
                    <h3 class="text-lg font-black text-gray-900 mb-2">{feat['title']}</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">{feat['desc']}</p>
                </div>\n"""

    # Why LITS
    why_lits_html = ""
    for item in meta["why_lits"]:
        why_lits_html += f"""                        <div class="process-step">
                            <div class="process-num"><i class="fas fa-check text-sm"></i></div>
                            <div>
                                <h4 class="font-black text-gray-900 mb-1">{item['title']}</h4>
                                <p class="text-gray-500 text-sm leading-relaxed">{item['desc']}</p>
                            </div>
                        </div>\n"""

    # Tech stack
    tech_tags_html = ""
    for tech in meta["tech_stack"]:
        tech_tags_html += f'                <span class="tech-tag">{tech}</span>\n'

    # Exclusions for Explore Other Services
    explore_links_html = ""
    other_services_list = [
        {"file": "website-design.php", "title": "Website Design", "icon": "fa-globe"},
        {"file": "web-application.php", "title": "Web Application", "icon": "fa-laptop-code"},
        {"file": "api-integration.php", "title": "API Integration", "icon": "fa-plug"},
        {"file": "mobile-app.php", "title": "Mobile App", "icon": "fa-mobile-alt"},
        {"file": "embedded-systems.php", "title": "Embedded Systems", "icon": "fa-microchip"},
        {"file": "saas-services.php", "title": "SaaS Services", "icon": "fa-cloud"},
        {"file": "project-consultation.php", "title": "Project Consultation", "icon": "fa-comments"}
    ]
    
    current_php_filename = service_file.replace(".html", ".php")
    count = 0
    for s in other_services_list:
        if s["file"] == current_php_filename:
            continue
        if count >= 6:
            break
        explore_links_html += f"""                <a href="{s['file']}" class="feature-card text-center group">
                    <div class="feature-icon mx-auto"><i class="fas {s['icon']} text-primary text-xl"></i></div>
                    <p class="text-sm font-black text-gray-900">{s['title']}</p>
                </a>\n"""
        count += 1

    body = f"""    <!-- ===== PAGE HERO ===== -->
    <section class="page-hero">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="breadcrumb-nav" aria-label="Breadcrumb">
                <a href="../index.php">Home</a>
                <i class="fas fa-chevron-right text-[8px]"></i>
                <a href="../index.php#services">Services</a>
                <i class="fas fa-chevron-right text-[8px]"></i>
                <span>{meta['title_suffix']}</span>
            </nav>
            <span class="text-primary text-sm font-bold tracking-widest uppercase">Our Services</span>
            <h1 class="text-4xl md:text-5xl font-black text-gray-900 mt-2 mb-4">
                {meta['intro_title']} in <span class="text-primary">Ambernath, Thane</span>
            </h1>
            <p class="text-gray-500 text-lg max-w-2xl mb-8">{meta['intro_desc']}</p>
            <div class="flex flex-wrap gap-4">
                <a href="../contact.php" class="inline-flex items-center gap-2 bg-primary text-white font-bold px-8 py-3.5 rounded-full hover:bg-primary-d transition-all shadow-lg shadow-purple-200 text-sm">
                    <i class="fas fa-rocket"></i> Get a Free Quote
                </a>
                <a href="tel:+919096189183" class="inline-flex items-center gap-2 border-2 border-gray-200 text-gray-700 font-semibold px-8 py-3.5 rounded-full hover:border-primary hover:text-primary transition-all text-sm">
                    <i class="fas fa-phone-alt"></i> +91 9096 189183
                </a>
            </div>
        </div>
    </section>

    <!-- ===== FEATURES ===== -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-14">
                <span class="text-primary text-sm font-bold tracking-widest uppercase">What We Offer</span>
                <h2 class="text-3xl md:text-4xl font-black text-gray-900 mt-2 mb-4">Complete <span class="text-primary">{meta['title_suffix']} Services</span></h2>
                <div class="divider-line mx-auto mt-4"></div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
{features_html}            </div>
        </div>
    </section>

    <!-- ===== WHY CHOOSE US ===== -->
    <section class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-14 items-center">
                <div>
                    <span class="text-primary text-sm font-bold tracking-widest uppercase">Why LITS</span>
                    <h2 class="text-3xl md:text-4xl font-black text-gray-900 mt-2 mb-6">Why Choose Us for <span class="text-primary">{meta['title_suffix']}?</span></h2>
                    <div class="space-y-5">
{why_lits_html}                    </div>
                </div>
                <div>
                    <span class="text-primary text-sm font-bold tracking-widest uppercase">Our Process</span>
                    <h2 class="text-3xl font-black text-gray-900 mt-2 mb-6">How We <span class="text-primary">Deliver Success</span></h2>
                    <div class="space-y-6">
                        <div class="process-step">
                            <div class="process-num text-sm">1</div>
                            <div>
                                <h4 class="font-black text-gray-900 mb-1">Discovery & Planning</h4>
                                <p class="text-gray-500 text-sm">We understand your business requirements, core user journeys, and target objectives before writing a line of code.</p>
                            </div>
                        </div>
                        <div class="process-step">
                            <div class="process-num text-sm">2</div>
                            <div>
                                <h4 class="font-black text-gray-900 mb-1">Architecture & Design</h4>
                                <p class="text-gray-500 text-sm">We sketch comprehensive data models, API endpoints, wireframes, and UI mockups for your approval.</p>
                            </div>
                        </div>
                        <div class="process-step">
                            <div class="process-num text-sm">3</div>
                            <div>
                                <h4 class="font-black text-gray-900 mb-1">Development & Testing</h4>
                                <p class="text-gray-500 text-sm">Our expert team programs your systems following modern coding conventions and performs rigorous multi-device testing.</p>
                            </div>
                        </div>
                        <div class="process-step">
                            <div class="process-num text-sm">4</div>
                            <div>
                                <h4 class="font-black text-gray-900 mb-1">Deployment & Handover</h4>
                                <p class="text-gray-500 text-sm">We deploy your new technology solution to robust secure cloud hosting and provide full operational walk-throughs.</p>
                            </div>
                        </div>
                        <div class="process-step">
                            <div class="process-num text-sm">5</div>
                            <div>
                                <h4 class="font-black text-gray-900 mb-1">Support & Growth</h4>
                                <p class="text-gray-500 text-sm">We remain by your side providing bug fixing, security upgrades, database optimizations, and strategic feature expansion.</p>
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
            <span class="text-primary text-sm font-bold tracking-widest uppercase">Technologies</span>
            <h2 class="text-2xl font-black text-gray-900 mt-2 mb-8">Tools & Technologies We Use</h2>
            <div class="flex flex-wrap justify-center gap-3">
{tech_tags_html}            </div>
        </div>
    </section>

    <!-- ===== CTA ===== -->
    <section class="py-16 bg-gray-50">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="cta-banner p-10 md:p-14 text-center relative z-10">
                <h2 class="text-3xl md:text-4xl font-black text-white mb-4">Ready to Automate & Grow?</h2>
                <p class="text-purple-100 text-lg mb-8">Get a secure, custom-engineered {meta['title_suffix'].lower()} solution designed for your business. Free consultant discussion, no obligation.</p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="../contact.php" class="inline-flex items-center gap-2 bg-white text-primary font-bold px-9 py-4 rounded-full hover:bg-purple-50 transition-all shadow-lg text-base">
                        <i class="fas fa-paper-plane"></i> Discuss Your Project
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
{explore_links_html}            </div>
        </div>
    </section>"""
    return body

def migrate_other_services():
    print("Migrating and fixing the other 6 service pages...")
    for filename, meta in SERVICES_METADATA.items():
        html_path = os.path.join(SERVICES_DIR, filename)
        php_path = os.path.join(SERVICES_DIR, filename.replace(".html", ".php"))

        if not os.path.exists(html_path):
            print(f"Skipping service {filename}, file not found.")
            continue

        title, desc, keywords, canonical, schema_json, _ = extract_meta(html_path)

        # Generate a premium high-fidelity body content matching website-design.html
        body_content = generate_other_services_body(meta, title, filename)
        body_content = clean_html_to_php_links(body_content)

        php_code = f"""<?php
$page_name = "services";
$path_prefix = "../";
$page_title = {repr(title)};
$page_desc = {repr(desc)};
$page_keywords = {repr(keywords)};
$canonical_url = {repr(canonical)};
$schema_json = <<<'EOD'
{schema_json}
EOD;

include $path_prefix . 'includes/header.php';
?>

{body_content}

<?php include $path_prefix . 'includes/footer.php'; ?>
"""
        with open(php_path, "w", encoding="utf-8") as f:
            f.write(php_code)

        print(f"Successfully created service page: {filename} -> {filename.replace('.html', '.php')}")

def migrate_ambernath_city():
    print("Migrating ambernath city template page...")
    html_path = os.path.join(CITY_DIR, "ambernath.html")
    php_path = os.path.join(CITY_DIR, "ambernath.php")

    if not os.path.exists(html_path):
        print("Error: ambernath.html template not found.")
        return

    title, desc, keywords, canonical, schema_json, raw_content = extract_meta(html_path)

    # Split body
    split_nav = raw_content.split("</nav>")
    body_and_footer = "</nav>".join(split_nav[1:])

    footer_marker = "<!-- FOOTER -->"
    if footer_marker not in body_and_footer:
        footer_marker = "<!-- ===== FOOTER ===== -->"
    if footer_marker not in body_and_footer:
        footer_marker = "<footer"
    
    split_footer = body_and_footer.split(footer_marker)
    body_content = split_footer[0]

    body_content = clean_html_to_php_links(body_content)
    body_content = body_content.strip()

    php_code = f"""<?php
$page_name = "";
$path_prefix = "../";
$page_title = {repr(title)};
$page_desc = {repr(desc)};
$page_keywords = {repr(keywords)};
$canonical_url = {repr(canonical)};
$schema_json = <<<'EOD'
{schema_json}
EOD;

include $path_prefix . 'includes/header.php';
?>

{body_content}

<?php include $path_prefix . 'includes/footer.php'; ?>
"""
    with open(php_path, "w", encoding="utf-8") as f:
        f.write(php_code)

    print("Successfully converted city template: ambernath.html -> ambernath.php")

def generate_city_faq_html(schema_json):
    """Attempts to extract city-specific FAQs from parsed schema JSON and format as Details/Summary."""
    try:
        # Try strict JSON loading first
        try:
            data = json.loads(schema_json)
        except Exception:
            # Fall back to ast.literal_eval for non-standard single-quoted JSON
            cleaned_schema = schema_json.strip()
            # Handle true/false/null to True/False/None for Python compatibility
            cleaned_schema = re.sub(r'\btrue\b', 'True', cleaned_schema)
            cleaned_schema = re.sub(r'\bfalse\b', 'False', cleaned_schema)
            cleaned_schema = re.sub(r'\bnull\b', 'None', cleaned_schema)
            data = ast.literal_eval(cleaned_schema)

        # The schema could be a list or single object
        faq_entity = []
        if isinstance(data, list):
            for item in data:
                if item.get("@type") == "FAQPage":
                    faq_entity = item.get("mainEntity", [])
                    break
        elif isinstance(data, dict):
            if data.get("@type") == "FAQPage":
                faq_entity = data.get("mainEntity", [])

        if faq_entity:
            faq_html = ""
            for qa in faq_entity:
                q_text = qa.get("name")
                ans = qa.get("acceptedAnswer", {})
                a_text = ans.get("text")
                if q_text and a_text:
                    faq_html += f"""                <details class="bg-white rounded-2xl border border-gray-100 p-6 group">
                    <summary class="font-black text-gray-900 cursor-pointer list-none flex items-center justify-between">{q_text}<i class="fas fa-chevron-down text-primary text-sm transition-transform group-open:rotate-180"></i></summary>
                    <p class="text-gray-600 text-sm leading-relaxed mt-4">{a_text}</p>
                </details>\n"""
            return faq_html
    except Exception as e:
        print(f"Error parsing local FAQs from JSON schema: {e}")
    return None

def migrate_other_cities():
    print("Migrating other city pages using ambernath.html as the layout framework...")
    for city in ALL_CITIES:
        if city["slug"] == "ambernath":
            continue

        html_filename = f"{city['slug']}.html"
        html_path = os.path.join(CITY_DIR, html_filename)
        php_path = os.path.join(CITY_DIR, html_filename.replace(".html", ".php"))

        if not os.path.exists(html_path):
            print(f"Skipping city {html_filename}, file not found.")
            continue

        title, desc, keywords, canonical, schema_json, _ = extract_meta(html_path)

        # Construct customized high-fidelity body based on Ambernath template
        # 1. Breadcrumb & Title: "IT Services in [City]"
        # 2. Local Description text: Replacing Ambernath specific areas with current city highlights
        # 3. Custom FAQs: Parsed from their own head schemas!
        
        # Areas Covered links: List other 8 cities
        areas_covered_html = ""
        for other in ALL_CITIES:
            if other["slug"] == city["slug"]:
                continue
            areas_covered_html += f'                <a href="{other["slug"]}.php" class="px-5 py-2.5 rounded-full border border-purple-200 text-primary font-semibold text-sm hover:bg-primary hover:text-white transition-all">{other["name"]}</a>\n'

        # Extract local FAQs
        local_faqs_html = generate_city_faq_html(schema_json)
        if not local_faqs_html:
            # Fallback faq replacement (though they all should parse cleanly)
            local_faqs_html = f"""                <details class="bg-white rounded-2xl border border-gray-100 p-6 group">
                    <summary class="font-black text-gray-900 cursor-pointer list-none flex items-center justify-between">Do you provide web design services in {city['name']}?<i class="fas fa-chevron-down text-primary text-sm transition-transform group-open:rotate-180"></i></summary>
                    <p class="text-gray-600 text-sm leading-relaxed mt-4">Yes — Leena IT Solutions serves {city['name']} businesses with professional web design, custom web applications, mobile apps, and custom API integration. We have helped local enterprises and shops across {city['name']} establish a powerful online presence.</p>
                </details>
                <details class="bg-white rounded-2xl border border-gray-100 p-6 group">
                    <summary class="font-black text-gray-900 cursor-pointer list-none flex items-center justify-between">How much does a website cost in {city['name']}?<i class="fas fa-chevron-down text-primary text-sm transition-transform group-open:rotate-180"></i></summary>
                    <p class="text-gray-600 text-sm leading-relaxed mt-4">A standard business website starts from ₹8,000–₹15,000. E-commerce portals and custom web applications are priced based on precise requirements. Contact our {city['name']} support team for a free detailed quote.</p>
                </details>
                <details class="bg-white rounded-2xl border border-gray-100 p-6 group">
                    <summary class="font-black text-gray-900 cursor-pointer list-none flex items-center justify-between">Which IT company is best in {city['name']}?<i class="fas fa-chevron-down text-primary text-sm transition-transform group-open:rotate-180"></i></summary>
                    <p class="text-gray-600 text-sm leading-relaxed mt-4">Leena IT Solutions is a premier technology company serving {city['name']} since 2007. With 17+ years of experience and 500+ successful digital projects, we offer highly secure, scalable, and responsive software solutions.</p>
                </details>"""

        # Custom local intro text
        local_intro_p1 = f"Based near {city['name']}, we proudly serve the entire {city['name']} commercial sector and industrial belts. We've helped retail outlets, manufacturers, hospitals, schools, and service firms in {city['name']} West, {city['name']} East, and MIDC hubs build a high-performance, responsive online brand presence."
        local_intro_p2 = f"With 17+ years of core tech experience and a portfolio of 500+ successful developments, Leena IT Solutions (LITS) is a trusted technology partner for {city['name']} businesses. Founded by Sandeep Rathod, we deal with you transparently, offering outstanding direct engineer access and WhatsApp project support."

        body_content = f"""    <!-- PAGE HERO -->
    <section class="page-hero pt-32 pb-14 text-center">
        <div class="max-w-4xl mx-auto px-4">
            <nav class="flex justify-center mb-4" aria-label="Breadcrumb">
                <ol class="flex items-center gap-2 text-sm text-gray-400">
                    <li><a href="../index.php" class="hover:text-primary transition-colors">Home</a></li>
                    <li><i class="fas fa-chevron-right text-[10px]"></i></li>
                    <li class="text-primary font-semibold">IT Services in {city['name']}</li>
                </ol>
            </nav>
            <h1 class="text-4xl sm:text-5xl font-black text-gray-900 mb-4">IT Services in <span class="text-primary">{city['name']}</span></h1>
            <p class="text-gray-500 text-lg max-w-2xl mx-auto">Leena IT Solutions — your trusted local technology partner since 2007. We build websites, apps, and robust digital platforms for businesses in {city['name']} and across Maharashtra.</p>
        </div>
    </section>

    <!-- WHY LITS IN {city['name'].upper()} -->
    <section class="py-16 bg-white">
        <div class="max-w-6xl mx-auto px-4 sm:px-8">
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div>
                    <span class="text-primary text-sm font-bold tracking-widest uppercase">Local Expertise</span>
                    <h2 class="text-3xl sm:text-4xl font-black text-gray-900 mt-2 mb-5">Serving {city['name']} Businesses Since 2007</h2>
                    <p class="text-gray-600 leading-relaxed mb-4">{local_intro_p1}</p>
                    <p class="text-gray-600 leading-relaxed mb-6">{local_intro_p2}</p>
                    <div class="flex flex-wrap gap-3">
                        <span class="bg-purple-50 text-primary text-sm font-semibold px-4 py-2 rounded-full border border-purple-100">17+ Years Local</span>
                        <span class="bg-purple-50 text-primary text-sm font-semibold px-4 py-2 rounded-full border border-purple-100">500+ Projects</span>
                        <span class="bg-purple-50 text-primary text-sm font-semibold px-4 py-2 rounded-full border border-purple-100">In-Person Meetings</span>
                        <span class="bg-purple-50 text-primary text-sm font-semibold px-4 py-2 rounded-full border border-purple-100">Full Support</span>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div class="feature-card p-6 rounded-2xl border border-gray-100"><div class="icon-box mb-4"><i class="fas fa-map-marker-alt text-xl text-primary"></i></div><h3 class="font-black text-gray-900 mb-1">Locally Based</h3><p class="text-gray-500 text-sm">We're fully operational in this region — not a remote, uncontactable agency.</p></div>
                    <div class="feature-card p-6 rounded-2xl border border-gray-100"><div class="icon-box mb-4"><i class="fas fa-handshake text-xl text-primary"></i></div><h3 class="font-black text-gray-900 mb-1">Direct Access</h3><p class="text-gray-500 text-sm">Talk directly to the chief developer. Clear communication, no middleman.</p></div>
                    <div class="feature-card p-6 rounded-2xl border border-gray-100"><div class="icon-box mb-4"><i class="fas fa-rupee-sign text-xl text-primary"></i></div><h3 class="font-black text-gray-900 mb-1">Local Pricing</h3><p class="text-gray-500 text-sm">Reasonable and competitive rates scaled for {city['name']} business budgets.</p></div>
                    <div class="feature-card p-6 rounded-2xl border border-gray-100"><div class="icon-box mb-4"><i class="fas fa-headset text-xl text-primary"></i></div><h3 class="font-black text-gray-900 mb-1">WhatsApp Support</h3><p class="text-gray-500 text-sm">Connect instantly on WhatsApp for support, status reports, and revisions.</p></div>
                </div>
            </div>
        </div>
    </section>

    <!-- SERVICES GRID -->
    <section class="py-16 bg-gray-50">
        <div class="max-w-6xl mx-auto px-4 sm:px-8">
            <div class="text-center mb-12">
                <span class="text-primary text-sm font-bold tracking-widest uppercase">What We Do</span>
                <h2 class="text-3xl sm:text-4xl font-black text-gray-900 mt-2 mb-3">Our Services in {city['name']}</h2>
                <p class="text-gray-500 max-w-xl mx-auto">Complete technology solutions for every business in {city['name']} — from eye-catching website design to cloud platforms.</p>
                <div class="divider-line mt-5 mx-auto"></div>
            </div>
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <a href="../services/website-design.php" class="feature-card p-7 rounded-2xl border border-gray-100 bg-white group no-underline block">
                    <div class="icon-box mb-5 group-hover:bg-primary transition-colors"><i class="fas fa-globe text-xl text-primary group-hover:text-white transition-colors"></i></div>
                    <h3 class="font-black text-gray-900 text-lg mb-2">Website Design</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Modern, responsive business websites that convert visitors into customers. Crafted precisely for your {city['name']} business.</p>
                    <span class="inline-flex items-center gap-1 text-primary text-xs font-bold mt-4">Learn More <i class="fas fa-arrow-right"></i></span>
                </a>
                <a href="../services/web-application.php" class="feature-card p-7 rounded-2xl border border-gray-100 bg-white group no-underline block">
                    <div class="icon-box mb-5 group-hover:bg-primary transition-colors"><i class="fas fa-laptop-code text-xl text-primary group-hover:text-white transition-colors"></i></div>
                    <h3 class="font-black text-gray-900 text-lg mb-2">Web Application</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Custom, secure web apps that automate and digitalize your workflows — billing, inventory, dashboards, CRM.</p>
                    <span class="inline-flex items-center gap-1 text-primary text-xs font-bold mt-4">Learn More <i class="fas fa-arrow-right"></i></span>
                </a>
                <a href="../services/mobile-app.php" class="feature-card p-7 rounded-2xl border border-gray-100 bg-white group no-underline block">
                    <div class="icon-box mb-5 group-hover:bg-primary transition-colors"><i class="fas fa-mobile-alt text-xl text-primary group-hover:text-white transition-colors"></i></div>
                    <h3 class="font-black text-gray-900 text-lg mb-2">Android / iOS App</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Native and cross-platform mobile apps for your business — listed successfully on Google Play and Apple App Store.</p>
                    <span class="inline-flex items-center gap-1 text-primary text-xs font-bold mt-4">Learn More <i class="fas fa-arrow-right"></i></span>
                </a>
                <a href="../services/api-integration.php" class="feature-card p-7 rounded-2xl border border-gray-100 bg-white group no-underline block">
                    <div class="icon-box mb-5 group-hover:bg-primary transition-colors"><i class="fas fa-plug text-xl text-primary group-hover:text-white transition-colors"></i></div>
                    <h3 class="font-black text-gray-900 text-lg mb-2">API Integration</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Connect secure payment gateways, WhatsApp Business APIs, shipping logistics modules, and SaaS tools seamlessly.</p>
                    <span class="inline-flex items-center gap-1 text-primary text-xs font-bold mt-4">Learn More <i class="fas fa-arrow-right"></i></span>
                </a>
                <a href="../services/embedded-systems.php" class="feature-card p-7 rounded-2xl border border-gray-100 bg-white group no-underline block">
                    <div class="icon-box mb-5 group-hover:bg-primary transition-colors"><i class="fas fa-microchip text-xl text-primary group-hover:text-white transition-colors"></i></div>
                    <h3 class="font-black text-gray-900 text-lg mb-2">Embedded Systems</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Custom hardware microcontroller programming, firmware development, and industrial IoT designs for factories.</p>
                    <span class="inline-flex items-center gap-1 text-primary text-xs font-bold mt-4">Learn More <i class="fas fa-arrow-right"></i></span>
                </a>
                <a href="../services/saas-services.php" class="feature-card p-7 rounded-2xl border border-gray-100 bg-white group no-underline block">
                    <div class="icon-box mb-5 group-hover:bg-primary transition-colors"><i class="fas fa-cloud text-xl text-primary group-hover:text-white transition-colors"></i></div>
                    <h3 class="font-black text-gray-900 text-lg mb-2">SaaS Services</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">Multi-tenant software platforms, subscription portals, recurring billing systems built to scale with ease.</p>
                    <span class="inline-flex items-center gap-1 text-primary text-xs font-bold mt-4">Learn More <i class="fas fa-arrow-right"></i></span>
                </a>
            </div>
        </div>
    </section>

    <!-- AREAS COVERED -->
    <section class="py-14 bg-white">
        <div class="max-w-5xl mx-auto px-4 sm:px-8 text-center">
            <span class="text-primary text-sm font-bold tracking-widest uppercase">Coverage</span>
            <h2 class="text-3xl font-black text-gray-900 mt-2 mb-3">We Also Serve Nearby Cities</h2>
            <p class="text-gray-500 mb-8 max-w-xl mx-auto">Providing expert web development and IT solutions across the entire Kalyan-Badlapur-Mumbai-Pune region.</p>
            <div class="flex flex-wrap justify-center gap-3">
{areas_covered_html}            </div>
        </div>
    </section>

    <!-- FAQ -->
    <section class="py-16 bg-gray-50">
        <div class="max-w-3xl mx-auto px-4 sm:px-8">
            <div class="text-center mb-10">
                <span class="text-primary text-sm font-bold tracking-widest uppercase">FAQ</span>
                <h2 class="text-3xl font-black text-gray-900 mt-2">Frequently Asked Questions</h2>
            </div>
            <div class="space-y-4">
{local_faqs_html}            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="cta-banner py-16 text-white text-center">
        <div class="max-w-3xl mx-auto px-4">
            <h2 class="text-3xl sm:text-4xl font-black mb-4">Ready to Grow Your {city['name']} Business Online?</h2>
            <p class="text-white/80 text-lg mb-8">Get a free, transparent technical discussion with our expert local team. No commitment, no complex tech jargon.</p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="../contact.php" class="inline-flex items-center gap-2 bg-white text-primary font-bold px-8 py-4 rounded-full hover:bg-purple-50 transition-all shadow-lg"><i class="fas fa-rocket"></i> Get Free Quote</a>
                <a href="tel:+919096189183" class="inline-flex items-center gap-2 border-2 border-white/50 text-white font-semibold px-8 py-4 rounded-full hover:bg-white/10 transition-all"><i class="fas fa-phone"></i> Call Now</a>
            </div>
        </div>
    </section>"""

        body_content = clean_html_to_php_links(body_content)

        php_code = f"""<?php
$page_name = "";
$path_prefix = "../";
$page_title = {repr(title)};
$page_desc = {repr(desc)};
$page_keywords = {repr(keywords)};
$canonical_url = {repr(canonical)};
$schema_json = <<<'EOD'
{schema_json}
EOD;

include $path_prefix . 'includes/header.php';
?>

{body_content}

<?php include $path_prefix . 'includes/footer.php'; ?>
"""
        with open(php_path, "w", encoding="utf-8") as f:
            f.write(php_code)

        print(f"Successfully created city page: {html_filename} -> {html_filename.replace('.html', '.php')}")

def write_htaccess():
    print("Writing .htaccess file for SEO clean URLs...")
    htaccess_content = """# Turn on RewriteEngine
RewriteEngine On

# Force HTTPS
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]

# Redirect direct requests for .html files to equivalent .php
RewriteCond %{THE_REQUEST} \s/+(.+)\.html[\s?] [NC]
RewriteRule ^ /%1.php [R=301,L]

# Redirect direct requests for .php to extensionless URLs
RewriteCond %{THE_REQUEST} \s/+(.+)\.php[\s?] [NC]
RewriteRule ^ /%1 [R=301,L]

# Internally route extensionless request to .php if it exists
RewriteCond %{REQUEST_FILENAME} !-d
RewriteCond %{REQUEST_FILENAME}.php -f
RewriteRule ^([^/]+)$ $1.php [L]

# Handle nested services and cities internally
RewriteCond %{REQUEST_FILENAME} !-d
RewriteCond %{DOCUMENT_ROOT}/website/$1.php -f
RewriteRule ^([^/]+)$ /website/$1.php [L]
"""
    htaccess_path = os.path.join(ROOT_DIR, ".htaccess")
    with open(htaccess_path, "w", encoding="utf-8") as f:
        f.write(htaccess_content)
    print("Successfully wrote .htaccess file.")

if __name__ == "__main__":
    print("Starting full PHP migration script...")
    migrate_root_pages()
    migrate_website_design_service()
    migrate_other_services()
    migrate_ambernath_city()
    migrate_other_cities()
    write_htaccess()
    print("Migration completed successfully!")
