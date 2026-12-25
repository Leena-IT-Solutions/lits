<?php
http_response_code(404);
$page_name = "";
$path_prefix = "/";
$page_title = '404 — Page Not Found | Leena IT Solutions';
$page_desc = 'The page you are looking for could not be found. Explore Leena IT Solutions services, products, or contact our team.';
$canonical_url = 'https://www.leenaitsolutions.in/';

include __DIR__ . '/includes/header.php';
?>
    <script>
        // Prevent indexing of 404 error pages
        (function() {
            var meta = document.querySelector('meta[name="robots"]');
            if (meta) meta.setAttribute('content', 'noindex, follow');
        })();
    </script>

    <!-- ===== 404 SECTION ===== -->
    <section class="min-h-[80vh] flex items-center justify-center bg-gray-50 pt-28 pb-20 px-4">
        <div class="max-w-2xl mx-auto text-center bg-white rounded-3xl p-10 sm:p-14 shadow-xl border border-gray-100">
            <div class="inline-flex items-center justify-center w-20 h-20 rounded-2xl bg-slate-100 text-slate-900 mb-6">
                <i class="fas fa-compass text-4xl"></i>
            </div>
            <p class="text-slate-900 text-xs font-bold tracking-widest uppercase mb-2">Error 404</p>
            <h1 class="text-4xl sm:text-5xl font-black text-gray-900 mb-4">Page Not <span class="text-primary">Found</span></h1>
            <p class="text-gray-500 text-base sm:text-lg leading-relaxed mb-8">
                Sorry, the page you are looking for may have been moved, renamed, or doesn't exist. Let's get you back on track.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="/" class="inline-flex items-center justify-center gap-2 bg-primary text-white font-bold px-8 py-3.5 rounded-full hover:bg-primary-d transition-all shadow-lg shadow-slate-900/10 text-sm">
                    <i class="fas fa-home"></i> Back to Home
                </a>
                <a href="/contact" class="inline-flex items-center justify-center gap-2 border-2 border-gray-200 text-gray-700 font-semibold px-8 py-3.5 rounded-full hover:border-slate-900 hover:text-slate-900 transition-all text-sm">
                    <i class="fas fa-paper-plane"></i> Contact Us
                </a>
            </div>
        </div>
    </section>

<?php include __DIR__ . '/includes/footer.php'; ?>
