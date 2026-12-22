{{-- Halewell Health Footer: newsletter card, directory and regulatory notices --}}
@php
    $healthTopics = $healthTopics ?? collect();
@endphp

<footer class="mt-24 bg-[#0A2F31] text-[#B9D3CF]">
    {{-- Newsletter card overlapping the footer edge --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="relative -translate-y-16 rounded-[2rem] overflow-hidden bg-gradient-to-br from-[#0F8B7D] via-[#0E7F73] to-[#0A6E63] text-white p-8 sm:p-12 shadow-botanical-lg">
            <div class="absolute inset-0 bg-hw-dots opacity-30 [mask-image:linear-gradient(90deg,transparent,black)]" aria-hidden="true"></div>
            <svg class="absolute -right-6 -bottom-10 w-72 h-72 text-white/10" viewBox="0 0 64 64" fill="currentColor" aria-hidden="true">
                <path d="M32 51C18.6 42.4 10.5 34.4 10.5 24.9C10.5 18.2 15.6 13 22 13C26.2 13 29.7 15.2 32 18.6C34.3 15.2 37.8 13 42 13C48.4 13 53.5 18.2 53.5 24.9C53.5 34.4 45.4 42.4 32 51Z"/>
            </svg>
            <div class="relative grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-7 space-y-3">
                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/15 text-[12px] font-semibold">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#BDEFE5]"></span> The Healthy Week &middot; free every Sunday
                    </span>
                    <h2 class="font-serif text-3xl sm:text-[2.4rem] font-semibold leading-[1.1] tracking-tight">
                        Small, science-backed habits for a healthier you.
                    </h2>
                    <p class="text-[15px] text-white/85 max-w-xl leading-relaxed">
                        Join 40,000+ readers who get one calm email a week: the newest research, explained simply, and one thing you can try this week.
                    </p>
                </div>
                <form action="{{ route('newsletter.subscribe') }}" method="POST" class="lg:col-span-5 space-y-3">
                    @csrf
                    <label for="footerDigestEmail" class="sr-only">Email address for The Healthy Week</label>
                    <div class="flex flex-col sm:flex-row gap-2 sm:p-1.5 sm:rounded-full sm:bg-white">
                        <input type="email" id="footerDigestEmail" name="email" required placeholder="Enter your email"
                               class="flex-1 rounded-full border-0 bg-white px-5 py-3.5 text-[15px] text-[#0C2B2E] placeholder-[#7C928F] focus:outline-none focus:ring-0">
                        <button type="submit" class="px-6 py-3.5 rounded-full bg-[#0C2B2E] hover:bg-[#123A3C] text-white text-sm font-bold transition cursor-pointer whitespace-nowrap">
                            Subscribe free
                        </button>
                    </div>
                    <p class="text-xs text-white/75 pl-2">No spam, ever. Unsubscribe with one click.</p>
                </form>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-4">
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-12 gap-10 pb-12 border-b border-white/10">
            <div class="col-span-2 md:col-span-4 lg:col-span-4 space-y-5">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5">
                    <x-brand-mark size="w-10 h-10" />
                    <span class="leading-none">
                        <span class="block text-2xl font-extrabold tracking-tight text-white">Halewell</span>
                        <span class="block text-[10px] font-bold uppercase tracking-[0.28em] text-[#7FE0CF] mt-0.5">Health</span>
                    </span>
                </a>
                <p class="text-sm leading-relaxed max-w-sm">
                    Trustworthy health information, reviewed by doctors and dietitians, and written so anyone can use it. We help you make calmer, better-informed decisions about your body.
                </p>
                <div class="flex flex-wrap gap-2 text-[12px] font-semibold">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white/5 border border-white/10">
                        <svg class="w-3.5 h-3.5 text-[#7FE0CF]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3 5 6v5c0 4.5 3 8.3 7 10 4-1.7 7-5.5 7-10V6l-7-3z"/><path d="m9 12 2 2 4-4"/></svg>
                        Medically reviewed
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white/5 border border-white/10">
                        <svg class="w-3.5 h-3.5 text-[#7FE0CF]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 3h6M10 3v6L4.5 18.5A1.7 1.7 0 0 0 6 21h12a1.7 1.7 0 0 0 1.5-2.5L14 9V3"/></svg>
                        Lab-tested picks
                    </span>
                </div>
                <p class="text-sm">
                    Questions or corrections?
                    <a href="mailto:editorial@halewell.net" class="font-semibold text-white hover:text-[#7FE0CF] transition-colors">editorial@halewell.net</a>
                </p>
            </div>

            <div class="lg:col-span-2">
                <h3 class="text-sm font-bold text-white mb-4">Health Topics</h3>
                <ul class="space-y-2.5 text-sm">
                    @foreach($healthTopics as $topic)
                        <li><a href="{{ route('categories.show', $topic->slug) }}" class="hover:text-white transition-colors">{{ $topic->name }}</a></li>
                    @endforeach
                </ul>
            </div>

            <div class="lg:col-span-2">
                <h3 class="text-sm font-bold text-white mb-4">Read &amp; Learn</h3>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="{{ route('posts.index', ['type' => 'news']) }}" class="hover:text-white transition-colors">Health News</a></li>
                    <li><a href="{{ route('posts.index', ['type' => 'guide']) }}" class="hover:text-white transition-colors">Wellness Guides</a></li>
                    <li><a href="{{ route('posts.index', ['type' => 'review']) }}" class="hover:text-white transition-colors">Product Reviews</a></li>
                    <li><a href="{{ route('ingredients.index') }}" class="hover:text-white transition-colors">Supplements A–Z</a></li>
                    <li><a href="{{ route('deals.index') }}" class="hover:text-white transition-colors">Tested Products</a></li>
                </ul>
            </div>

            <div class="lg:col-span-2">
                <h3 class="text-sm font-bold text-white mb-4">Free Health Tools</h3>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="{{ route('tools.show', 'protein-macro-calculator') }}" class="hover:text-white transition-colors">Protein &amp; Calorie Calculator</a></li>
                    <li><a href="{{ route('tools.show', 'sleep-cycle-planner') }}" class="hover:text-white transition-colors">Sleep Cycle Planner</a></li>
                    <li><a href="{{ route('tools.show', 'hydration-electrolyte-calculator') }}" class="hover:text-white transition-colors">Hydration Calculator</a></li>
                    <li><a href="{{ route('tools.show', 'cardiometabolic-ratio-calculator') }}" class="hover:text-white transition-colors">Heart Health Ratios</a></li>
                    <li><a href="{{ route('routine.index') }}" class="hover:text-white transition-colors">Daily Routine Builder</a></li>
                </ul>
            </div>

            <div class="lg:col-span-2">
                <h3 class="text-sm font-bold text-white mb-4">About Us</h3>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="{{ route('pages.show', 'about-us') }}" class="hover:text-white transition-colors">About Halewell</a></li>
                    <li><a href="{{ route('pages.show', 'medical-review-board') }}" class="hover:text-white transition-colors">Medical Review Board</a></li>
                    <li><a href="{{ route('pages.show', 'affiliate-disclosure') }}" class="hover:text-white transition-colors">Affiliate Disclosure</a></li>
                    <li><a href="{{ route('pages.show', 'privacy-policy') }}" class="hover:text-white transition-colors">Privacy Policy</a></li>
                    <li><a href="{{ route('pages.show', 'terms-of-service') }}" class="hover:text-white transition-colors">Terms of Service</a></li>
                    <li><a href="{{ route('pages.show', 'contact') }}" class="hover:text-white transition-colors">Contact Us</a></li>
                </ul>
            </div>
        </div>

        <div class="py-10 grid grid-cols-1 lg:grid-cols-3 gap-6 text-[12.5px] leading-relaxed text-[#8FB0AB]">
            <div>
                <strong class="block text-white font-semibold mb-1.5">Medical Disclaimer</strong>
                Content on Halewell Health is for informational and educational purposes only and is not intended as medical advice, diagnosis, or treatment. Always consult a qualified physician or healthcare provider before starting any new supplement, diet, or exercise regimen.
                <a href="{{ route('pages.show', 'medical-disclaimer') }}" class="text-[#7FE0CF] hover:text-white font-semibold">Read more</a>
            </div>
            <div>
                <strong class="block text-white font-semibold mb-1.5">FDA Dietary Supplement Notice</strong>
                *Statements regarding dietary supplements have not been evaluated by the Food and Drug Administration. Products featured on this site are not intended to diagnose, treat, cure, or prevent any disease.
            </div>
            <div>
                <strong class="block text-white font-semibold mb-1.5">How We Make Money</strong>
                Halewell Health is reader-supported. When you buy lab-verified products through partner links or promo codes on our site, we may earn a referral commission at no extra cost to you. It never affects our medical review.
            </div>
        </div>

        <div class="py-6 border-t border-white/10 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs text-[#8FB0AB]">
            <span>&copy; {{ date('Y') }} Halewell Health. All rights reserved.</span>
            <div class="flex flex-wrap items-center gap-5">
                <a href="{{ route('pages.show', 'medical-disclaimer') }}" class="hover:text-white transition-colors">Medical Disclaimer</a>
                <a href="{{ route('pages.show', 'affiliate-disclosure') }}" class="hover:text-white transition-colors">FTC Disclosure</a>
                <a href="{{ route('sitemap') }}" class="hover:text-white transition-colors">Sitemap</a>
            </div>
        </div>
    </div>
</footer>
