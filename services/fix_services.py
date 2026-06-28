import os
import re

template_file = "website-design.html"
services = [
    {"file": "web-application.html", "title": "Web Application Development", "icon": "fa-laptop-code", "desc": "Custom scalable web applications, business dashboards, ERPs, and secure portals built with modern technologies."},
    {"file": "api-integration.html", "title": "API Integration", "icon": "fa-plug", "desc": "Seamless third-party API integration, custom RESTful API development, and secure data synchronization services."},
    {"file": "mobile-app.html", "title": "Android / iOS App Development", "icon": "fa-mobile-alt", "desc": "Native and cross-platform mobile applications that provide intuitive user experiences and powerful features."},
    {"file": "embedded-systems.html", "title": "Embedded Systems", "icon": "fa-microchip", "desc": "Custom hardware programming, IoT solutions, and embedded systems development for specialized requirements."},
    {"file": "saas-services.html", "title": "SaaS Services", "icon": "fa-cloud", "desc": "Scalable Software-as-a-Service (SaaS) product development, architecture design, and multi-tenant solutions."},
    {"file": "project-consultation.html", "title": "Project Consultation", "icon": "fa-comments", "desc": "Expert IT consultation, technology stack selection, system architecture design, and digital transformation strategies."}
]

with open(template_file, "r") as f:
    template_content = f.read()

# Extract common parts from website-design.html
# Common head scripts (CSS, JS)
head_scripts = re.search(r'(<link rel="stylesheet".*?</script>)', template_content, re.DOTALL).group(1)

# Body start to end of nav
nav_section = re.search(r'(<body.*?</nav>)', template_content, re.DOTALL).group(1)
# Mobile menu and rest of header might be outside nav
mobile_menu = re.search(r'(<div id="mobile-menu".*?<!-- ===== HERO ===== -->)', template_content, re.DOTALL).group(1).replace('<!-- ===== HERO ===== -->', '')

# Contact section to end of body
footer_section = re.search(r'(<!-- ===== CONTACT CTA ===== -->.*</body>)', template_content, re.DOTALL).group(1)

for service in services:
    if not os.path.exists(service["file"]):
        continue
    
    with open(service["file"], "r") as f:
        file_content = f.read()
    
    # Extract just the meta/title/schema part from the original file (up to the stylesheets if present, or end of head)
    if '<link rel="stylesheet"' in file_content:
        head_meta = file_content.split('<link rel="stylesheet"')[0]
    else:
        head_meta = file_content.split('</head>')[0] if '</head>' in file_content else file_content
    
    head_meta = head_meta.strip()
    
    # Construct new file content
    hero_section = f"""
    <!-- ===== HERO ===== -->
    <header class="relative pt-32 pb-20 lg:pt-40 lg:pb-28 overflow-hidden bg-gradient-to-br from-indigo-900 via-purple-900 to-black">
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute top-0 left-1/4 w-96 h-96 bg-primary/20 rounded-full mix-blend-screen filter blur-[100px] opacity-70 animate-pulse-slow"></div>
            <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-purple-500/20 rounded-full mix-blend-screen filter blur-[100px] opacity-70 animate-pulse-slow animation-delay-2000"></div>
            <div class="absolute inset-0 bg-[url('../assets/img/grid-pattern.svg')] opacity-20"></div>
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-white/10 border border-white/20 backdrop-blur-md mb-8">
                <i class="fas {service['icon']} text-primary text-sm"></i>
                <span class="text-white text-sm font-semibold tracking-wide uppercase">Leena IT Solutions</span>
            </div>
            <h1 class="text-4xl md:text-5xl lg:text-6xl font-black text-white mb-6 leading-tight tracking-tight">
                {service['title']}
            </h1>
            <p class="text-lg md:text-xl text-gray-300 max-w-3xl mx-auto mb-10 leading-relaxed font-light">
                {service['desc']}
            </p>
        </div>
    </header>

    <!-- ===== MAIN CONTENT ===== -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto">
                <h2 class="text-3xl font-black text-gray-900 mb-6">Expert {service['title']} Solutions</h2>
                <p class="text-lg text-gray-600 mb-8">
                    We provide top-notch {service['title'].lower()} services tailored to your specific business requirements. Our team leverages the latest technologies to deliver scalable, secure, and high-performance solutions.
                </p>
                <a href="../contact.html" class="inline-flex items-center justify-center gap-2 bg-primary hover:bg-purple-700 text-white font-semibold px-8 py-4 rounded-full transition-all text-lg shadow-lg shadow-primary/30 hover:shadow-primary/50">
                    Discuss Your Project <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>
    """
    
    # The new complete HTML
    new_html = f"{head_meta}\n    {head_scripts}\n</head>\n{nav_section}\n{mobile_menu}\n{hero_section}\n{footer_section}\n</html>"
    
    with open(service["file"], "w") as f:
        f.write(new_html)

print("Done generating service pages.")
