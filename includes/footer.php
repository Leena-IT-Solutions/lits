<?php
// Default path prefix if not defined
if (!isset($path_prefix)) $path_prefix = "";
?>
    <!-- ===== FOOTER ===== -->
    <footer class="bg-charcoal text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 pb-10">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-10 mb-12">

                <!-- Brand -->
                <div class="sm:col-span-2 lg:col-span-1">
                    <a href="/" class="flex items-center gap-3 mb-5">
                        <div class="bg-white rounded-xl p-1.5">
                            <picture>
                                <source srcset="<?php echo $path_prefix; ?>assets/images/lits_logo.webp" type="image/webp">
                                <img src="<?php echo $path_prefix; ?>lits_logo.png" alt="Leena IT Solutions" width="36" height="36" loading="lazy" class="h-9 w-auto">
                            </picture>
                        </div>
                        <div class="font-black text-base leading-tight">Leena IT Solutions</div>
                    </a>
                    <p class="text-gray-400 text-sm leading-relaxed mb-5">
                        Your trusted technology partner since 2007. Building digital excellence through innovative solutions that drive real business growth.
                    </p>
                    <div class="flex gap-4">
                        <a href="https://www.youtube.com/@LeenaITSolutions" target="_blank" rel="noopener" aria-label="YouTube"
                            class="footer-social text-slate-400 hover:text-red-500"><i
                                class="fab fa-youtube text-lg"></i></a>
                        <a href="https://www.facebook.com/leenaitsolutions.in/" target="_blank" rel="noopener" aria-label="Facebook"
                            class="footer-social text-slate-400 hover:text-blue-400"><i
                                class="fab fa-facebook-f text-lg"></i></a>
                        <a href="https://www.instagram.com/leenaitsolutions/" target="_blank" rel="noopener" aria-label="Instagram"
                            class="footer-social text-slate-400 hover:text-pink-400"><i
                                class="fab fa-instagram text-lg"></i></a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div>
                    <h4 class="footer-heading">Quick Links</h4>
                    <ul class="space-y-2.5">
                        <li><a href="/" class="footer-link"><i class="fas fa-chevron-right text-[10px] text-slate-400 mr-2"></i>Home</a></li>
                        <li><a href="<?php echo $path_prefix; ?>about" class="footer-link"><i class="fas fa-chevron-right text-[10px] text-slate-400 mr-2"></i>About Us</a></li>
                        <li><a href="<?php echo $path_prefix; ?>products" class="footer-link"><i class="fas fa-chevron-right text-[10px] text-slate-400 mr-2"></i>Products</a></li>
                        <li><a href="<?php echo $path_prefix; ?>contact" class="footer-link"><i class="fas fa-chevron-right text-[10px] text-slate-400 mr-2"></i>Contact</a></li>
                        <li><a href="<?php echo $path_prefix; ?>privacy" class="footer-link"><i class="fas fa-chevron-right text-[10px] text-slate-400 mr-2"></i>Privacy Policy</a></li>
                    </ul>
                </div>

                <!-- Services -->
                <div>
                    <h4 class="footer-heading">Our Services</h4>
                    <ul class="space-y-2.5">
                        <li><a href="<?php echo $path_prefix; ?>services/website-design" class="footer-link"><i class="fas fa-chevron-right text-[10px] text-slate-400 mr-2"></i>Website Design</a></li>
                        <li><a href="<?php echo $path_prefix; ?>services/web-application" class="footer-link"><i class="fas fa-chevron-right text-[10px] text-slate-400 mr-2"></i>Web Application</a></li>
                        <li><a href="<?php echo $path_prefix; ?>services/api-integration" class="footer-link"><i class="fas fa-chevron-right text-[10px] text-slate-400 mr-2"></i>API Integration</a></li>
                        <li><a href="<?php echo $path_prefix; ?>services/mobile-app" class="footer-link"><i class="fas fa-chevron-right text-[10px] text-slate-400 mr-2"></i>Android / iOS App</a></li>
                        <li><a href="<?php echo $path_prefix; ?>services/embedded-systems" class="footer-link"><i class="fas fa-chevron-right text-[10px] text-slate-400 mr-2"></i>Embedded Systems</a></li>
                        <li><a href="<?php echo $path_prefix; ?>services/saas-services" class="footer-link"><i class="fas fa-chevron-right text-[10px] text-slate-400 mr-2"></i>SaaS Services</a></li>
                        <li><a href="<?php echo $path_prefix; ?>services/project-consultation" class="footer-link"><i class="fas fa-chevron-right text-[10px] text-slate-400 mr-2"></i>Project Consultation</a></li>
                    </ul>
                </div>

                <!-- Cities We Serve -->
                <div>
                    <h4 class="footer-heading">Cities We Serve</h4>
                    <ul class="space-y-2.5">
                        <li><a href="<?php echo $path_prefix; ?>city/ambernath" class="footer-link"><i class="fas fa-map-marker-alt text-[10px] text-slate-400 mr-2"></i>Ambernath</a></li>
                        <li><a href="<?php echo $path_prefix; ?>city/badlapur" class="footer-link"><i class="fas fa-map-marker-alt text-[10px] text-slate-400 mr-2"></i>Badlapur</a></li>
                        <li><a href="<?php echo $path_prefix; ?>city/ulhasnagar" class="footer-link"><i class="fas fa-map-marker-alt text-[10px] text-slate-400 mr-2"></i>Ulhasnagar</a></li>
                        <li><a href="<?php echo $path_prefix; ?>city/kalyan" class="footer-link"><i class="fas fa-map-marker-alt text-[10px] text-slate-400 mr-2"></i>Kalyan</a></li>
                        <li><a href="<?php echo $path_prefix; ?>city/dombivali" class="footer-link"><i class="fas fa-map-marker-alt text-[10px] text-slate-400 mr-2"></i>Dombivali</a></li>
                        <li><a href="<?php echo $path_prefix; ?>city/thane" class="footer-link"><i class="fas fa-map-marker-alt text-[10px] text-slate-400 mr-2"></i>Thane</a></li>
                        <li><a href="<?php echo $path_prefix; ?>city/mumbai" class="footer-link"><i class="fas fa-map-marker-alt text-[10px] text-slate-400 mr-2"></i>Mumbai</a></li>
                        <li><a href="<?php echo $path_prefix; ?>city/navi-mumbai" class="footer-link"><i class="fas fa-map-marker-alt text-[10px] text-slate-400 mr-2"></i>Navi Mumbai</a></li>
                        <li><a href="<?php echo $path_prefix; ?>city/pune" class="footer-link"><i class="fas fa-map-marker-alt text-[10px] text-slate-400 mr-2"></i>Pune</a></li>
                    </ul>
                </div>

                <!-- Contact -->
                <div>
                    <h4 class="footer-heading">Contact Us</h4>
                    <ul class="space-y-4">
                        <li class="flex items-start gap-3">
                            <i class="fas fa-map-marker-alt text-slate-400 mt-0.5 text-sm flex-shrink-0"></i>
                            <span class="text-gray-400 text-sm leading-relaxed">Ambernath, Thane<br>Maharashtra, India</span>
                        </li>
                        <li class="flex items-center gap-3">
                            <i class="fas fa-phone-alt text-slate-400 text-sm flex-shrink-0"></i>
                            <a href="tel:+919096189183"
                                class="text-slate-400 hover:text-white transition-colors text-sm">+91 9096 189183</a>
                        </li>
                        <li class="flex items-start gap-3">
                            <i class="fas fa-envelope text-slate-400 text-sm mt-0.5 flex-shrink-0"></i>
                            <a href="mailto:leenaitsolutions@gmail.com"
                                class="text-slate-400 hover:text-white transition-colors text-sm break-all">leenaitsolutions@gmail.com</a>
                        </li>
                        <li class="flex items-center gap-3">
                            <i class="fas fa-map text-slate-400 text-sm flex-shrink-0"></i>
                            <a href="https://maps.app.goo.gl/xVcCtcweDjD4vSwQA" target="_blank"
                                class="text-slate-400 hover:text-white transition-colors text-sm">View on Google Maps</a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Divider -->
            <div class="border-t border-white/10 pt-6 flex flex-col sm:flex-row items-center justify-between gap-3">
                <p class="text-gray-500 text-sm">&copy; <?php echo date("Y"); ?> Leena IT Solutions (LITS). All rights reserved.</p>
                <p class="text-gray-500 text-sm">Crafted with <i class="fas fa-heart text-slate-400 mx-0.5"></i> in Ambernath, India</p>
            </div>
        </div>
    </footer>

    <!-- ===== WhatsApp Floating Button ===== -->
    <a href="https://wa.me/919096189183?text=Hello%2C%20I%20am%20interested%20in%20your%20IT%20services."
        target="_blank" rel="noopener" class="whatsapp-float" aria-label="Chat with us on WhatsApp">
        <i class="fab fa-whatsapp"></i>
        <span class="wa-tooltip">Chat on WhatsApp</span>
    </a>

    <script src="<?php echo $path_prefix; ?>assets/js/main.js?v=4"></script>
</body>

</html>
