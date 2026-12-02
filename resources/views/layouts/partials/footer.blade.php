{{-- Flagship 3-Tier Editorial & Clinical Governance Footer --}}
<footer class="relative bg-[#0B1320] text-slate-300 mt-20 overflow-hidden border-t border-[#1E2D45]">

    {{-- Top Multi-Tone Accent Hairline + Subtle Ambient Radial Glows --}}
    <div class="h-[3px] w-full bg-gradient-to-r from-[#182742] via-[#C85A32] to-[#F59E0B]"></div>
    <div class="pointer-events-none absolute -top-40 right-0 w-[520px] h-[520px] rounded-full bg-[#C85A32]/10 blur-[120px]"></div>
    <div class="pointer-events-none absolute bottom-0 -left-32 w-[460px] h-[460px] rounded-full bg-[#28406E]/20 blur-[120px]"></div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- =============================================================== --}}
        {{-- TIER 1: INTEGRATED SUNDAY BRIEFING & NEWSLETTER BAND            --}}
        {{-- =============================================================== --}}
        <div class="py-12 lg:py-14 border-b border-white/[0.08]">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
                <div class="lg:col-span-7 space-y-3">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#C85A32]/15 border border-[#C85A32]/35 text-[#FDBA8C] font-mono text-[11px] font-semibold tracking-wider uppercase">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#F59E0B]"></span>
                        <span>Weekly Clinical Briefing</span>
                    </div>
                    <h2 class="font-serif text-2xl sm:text-3xl lg:text-[2.1rem] font-semibold text-white tracking-tight leading-[1.15]">
                        Evidence-graded longevity science, delivered every Sunday.
                    </h2>
                    <p class="text-sm text-slate-400 leading-relaxed max-w-2xl">
                        Join clinicians, dietitians, and 40,000+ evidence-minded readers receiving our concise synthesis of new human RCTs, circadian protocols, and independent supplement COA lab audits.
                    </p>
                </div>

                <div class="lg:col-span-5">
                    <form action="{{ route('newsletter.subscribe') }}" method="POST" class="space-y-3">
                        @csrf
                        <label for="footerDigestEmail" class="sr-only">Email address for Sunday Clinical Briefing</label>
                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 sm:gap-0 sm:p-1.5 sm:rounded-full sm:bg-white/[0.06] sm:border sm:border-white/15 sm:focus-within:border-[#F59E0B] sm:focus-within:bg-white/[0.09] transition">
                            <input type="email"
                                   id="footerDigestEmail"
                                   name="email"
                                   required
                                   placeholder="Enter your email address..."
                                   class="flex-1 bg-white/[0.07] sm:bg-transparent border border-white/15 sm:border-0 rounded-full px-5 py-3 sm:py-2.5 text-sm text-white placeholder-slate-400 focus:outline-none focus:ring-0">
                            <button type="submit"
                                    class="px-6 py-3 sm:py-2.5 rounded-full bg-[#C85A32] hover:bg-[#D97706] text-white text-xs sm:text-sm font-bold tracking-tight transition cursor-pointer whitespace-nowrap shadow-sm">
                                Subscribe Free &rarr;
                            </button>
                        </div>
                        <div class="flex flex-wrap items-center gap-x-5 gap-y-1 text-[11px] text-slate-400 pl-2">
                            <span class="inline-flex items-center gap-1.5">
                                <span class="text-[#F59E0B]">&#10003;</span> PubMed PMID cited
                            </span>
                            <span class="inline-flex items-center gap-1.5">
                                <span class="text-[#F59E0B]">&#10003;</span> Zero spam
                            </span>
                            <span class="inline-flex items-center gap-1.5">
                                <span class="text-[#F59E0B]">&#10003;</span> 1-click unsubscribe
                            </span>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- =============================================================== --}}
        {{-- TIER 2: 12-COLUMN ARCHITECTURAL EDITORIAL DIRECTORY             --}}
        {{-- =============================================================== --}}
        <div class="py-14 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10 lg:gap-8 border-b border-white/[0.08]">

            {{-- Column 1: Brand Signature, Trust Credentials & NY Desk (4 cols) --}}
            <div class="lg:col-span-4 space-y-5 lg:pr-6">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-3 group">
                    <span class="w-9 h-9 rounded-xl bg-[#C85A32] group-hover:bg-[#D97706] transition-colors flex items-center justify-center text-white shadow-sm">
                        <svg class="w-4.5 h-4.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 21c-4.5-1.5-7.5-5.5-7.5-10.5C4.5 6 8.5 3 12 3c3.5 0 7.5 3 7.5 7.5 0 5-3 9-7.5 10.5z"/>
                            <path d="M8.5 12.5h2.2l1.3-3 1.6 5 1.2-2h2.2"/>
                        </svg>
                    </span>
                    <div>
                        <span class="font-serif text-xl font-semibold text-white tracking-tight leading-none block">
                            Vitalis <span class="italic font-normal text-[#FDBA8C]">Journal</span>
                        </span>
                        <span class="font-mono text-[10px] uppercase tracking-widest text-slate-400 block mt-1">
                            Clinical Longevity &amp; Commerce
                        </span>
                    </div>
                </a>

                <p class="text-[13.5px] text-slate-400 leading-relaxed">
                    Independent medical journalism translating human randomized trials into practical daily protocols and third-party lab-verified supplement benchmarks.
                </p>

                {{-- Verification Pills --}}
                <div class="flex flex-wrap gap-2">
                    <span class="px-2.5 py-1 rounded-lg bg-white/[0.05] border border-white/10 text-[11px] font-mono text-slate-300">
                        MD / RD / PhD Board
                    </span>
                    <span class="px-2.5 py-1 rounded-lg bg-white/[0.05] border border-white/10 text-[11px] font-mono text-slate-300">
                        ISO-17025 COA
                    </span>
                    <span class="px-2.5 py-1 rounded-lg bg-white/[0.05] border border-white/10 text-[11px] font-mono text-slate-300">
                        Strict Firewall
                    </span>
                </div>

                {{-- NY Editorial Address Card --}}
                <div class="p-4 rounded-2xl bg-white/[0.03] border border-white/[0.08] space-y-2 text-xs">
                    <div class="flex items-start gap-2.5">
                        <svg class="w-4 h-4 text-[#C85A32] shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/>
                            <circle cx="12" cy="10" r="3"/>
                        </svg>
                        <div>
                            <span class="font-semibold text-white block">New York Editorial Desk</span>
                            <span class="text-slate-400">750 Lexington Ave, Suite 900, New York, NY 10022</span>
                        </div>
                    </div>
                    <div class="flex items-center gap-2.5 pt-1 border-t border-white/[0.06]">
                        <svg class="w-4 h-4 text-[#F59E0B] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                            <rect width="20" height="16" x="2" y="4" rx="2"/>
                            <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>
                        </svg>
                        <a href="mailto:editorial@vitalisjournal.org" class="font-mono text-slate-200 hover:text-[#FDBA8C] transition-colors">
                            editorial@vitalisjournal.org
                        </a>
                    </div>
                </div>
            </div>

            {{-- Column 2: Interactive Biomarker Suite (3 cols) --}}
            <div class="lg:col-span-3">
                <h3 class="flex items-center gap-2 text-xs font-mono font-bold uppercase tracking-wider text-white mb-5">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#F59E0B]"></span>
                    <span>Interactive Suite</span>
                </h3>
                <ul class="space-y-3 text-[13.5px] text-slate-400">
                    <li>
                        <a href="{{ route('routine.index') }}" class="group inline-flex items-center gap-2 hover:text-white transition-colors">
                            <span class="group-hover:translate-x-0.5 transition-transform">Daily Routine &amp; Stack Builder</span>
                            <span class="px-1.5 py-0.5 rounded bg-[#F59E0B]/20 text-[#FCD34D] font-mono text-[9.5px] font-semibold">POPULAR</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('ingredients.index') }}" class="inline-block hover:text-white hover:translate-x-0.5 transition-all">
                            Ingredient Evidence Matrix
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('tools.show', 'protein-macro-calculator') }}" class="inline-block hover:text-white hover:translate-x-0.5 transition-all">
                            Longevity Protein &amp; TDEE
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('tools.show', 'sleep-cycle-planner') }}" class="inline-block hover:text-white hover:translate-x-0.5 transition-all">
                            Circadian Sleep &amp; Caffeine Planner
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('tools.show', 'hydration-electrolyte-calculator') }}" class="inline-block hover:text-white hover:translate-x-0.5 transition-all">
                            Sweat &amp; Electrolyte Calculator
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('tools.show', 'cardiometabolic-ratio-calculator') }}" class="inline-block hover:text-white hover:translate-x-0.5 transition-all">
                            Waist-to-Height &amp; BMI Analyzer
                        </a>
                    </li>
                </ul>
            </div>

            {{-- Column 3: Research Desks & Commerce (2 cols) --}}
            <div class="lg:col-span-2">
                <h3 class="flex items-center gap-2 text-xs font-mono font-bold uppercase tracking-wider text-white mb-5">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#C85A32]"></span>
                    <span>Research Desks</span>
                </h3>
                <ul class="space-y-3 text-[13.5px] text-slate-400">
                    <li><a href="{{ route('posts.index', ['type' => 'news']) }}" class="inline-block hover:text-white hover:translate-x-0.5 transition-all">Clinical Health News</a></li>
                    <li><a href="{{ route('posts.index', ['type' => 'review']) }}" class="inline-block hover:text-white hover:translate-x-0.5 transition-all">Lab Product Reviews</a></li>
                    <li><a href="{{ route('posts.index', ['type' => 'guide']) }}" class="inline-block hover:text-white hover:translate-x-0.5 transition-all">Longevity Protocols</a></li>
                    <li>
                        <a href="{{ route('deals.index') }}" class="group inline-flex items-center gap-2 hover:text-white transition-colors">
                            <span class="group-hover:translate-x-0.5 transition-transform">Verified Deals</span>
                            <span class="px-1.5 py-0.5 rounded bg-[#C85A32] text-white font-mono text-[9.5px] font-bold">COA</span>
                        </a>
                    </li>
                    <li><a href="{{ route('categories.show', 'longevity-aging') }}" class="inline-block hover:text-white hover:translate-x-0.5 transition-all">Longevity &amp; Aging</a></li>
                    <li><a href="{{ route('categories.show', 'sleep-science') }}" class="inline-block hover:text-white hover:translate-x-0.5 transition-all">Sleep Science</a></li>
                    <li><a href="{{ route('categories.show', 'metabolic-health') }}" class="inline-block hover:text-white hover:translate-x-0.5 transition-all">Metabolic Health</a></li>
                </ul>
            </div>

            {{-- Column 4: Medical Governance & Legal (3 cols) --}}
            <div class="lg:col-span-3">
                <h3 class="flex items-center gap-2 text-xs font-mono font-bold uppercase tracking-wider text-white mb-5">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#38BDF8]"></span>
                    <span>Governance &amp; Legal</span>
                </h3>
                <ul class="space-y-3 text-[13.5px] text-slate-400">
                    <li><a href="{{ route('pages.show', 'about-us') }}" class="inline-block hover:text-white hover:translate-x-0.5 transition-all">About Vitalis Journal</a></li>
                    <li><a href="{{ route('pages.show', 'medical-review-board') }}" class="inline-block hover:text-white hover:translate-x-0.5 transition-all">Medical Review Board &amp; Standards</a></li>
                    <li><a href="{{ route('pages.show', 'medical-disclaimer') }}" class="inline-block hover:text-white hover:translate-x-0.5 transition-all">Medical &amp; FDA Disclaimer</a></li>
                    <li><a href="{{ route('pages.show', 'affiliate-disclosure') }}" class="inline-block hover:text-white hover:translate-x-0.5 transition-all">FTC Affiliate Disclosure</a></li>
                    <li><a href="{{ route('pages.show', 'privacy-policy') }}" class="inline-block hover:text-white hover:translate-x-0.5 transition-all">Privacy Policy (GDPR / CCPA)</a></li>
                    <li><a href="{{ route('pages.show', 'terms-of-service') }}" class="inline-block hover:text-white hover:translate-x-0.5 transition-all">Terms of Service</a></li>
                    <li><a href="{{ route('pages.show', 'contact') }}" class="inline-block hover:text-white hover:translate-x-0.5 transition-all">Contact Editorial Desk</a></li>
                </ul>
            </div>
        </div>

        {{-- =============================================================== --}}
        {{-- TIER 3: CLEAN ARCHITECTURAL REGULATORY LEDGER & COPYRIGHT BAR   --}}
        {{-- =============================================================== --}}
        <div class="py-10 space-y-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 lg:gap-0 lg:divide-x lg:divide-white/[0.08] text-[11.5px] text-slate-400/90 leading-relaxed">
                <div class="lg:pr-8">
                    <strong class="text-slate-200 font-semibold uppercase tracking-wider font-mono text-[10.5px] block mb-1.5">
                        01 / Medical Disclaimer
                    </strong>
                    Content on Vitalis Journal is for informational and educational purposes only and is not intended as medical advice, diagnosis, or treatment. Always consult a qualified physician or healthcare provider before starting any new supplement, diet, or exercise regimen.
                </div>
                <div class="lg:px-8">
                    <strong class="text-slate-200 font-semibold uppercase tracking-wider font-mono text-[10.5px] block mb-1.5">
                        02 / FDA Dietary Supplement Notice
                    </strong>
                    *Statements regarding dietary supplements have not been evaluated by the Food and Drug Administration. Products featured on this site are not intended to diagnose, treat, cure, or prevent any disease.
                </div>
                <div class="lg:pl-8">
                    <strong class="text-slate-200 font-semibold uppercase tracking-wider font-mono text-[10.5px] block mb-1.5">
                        03 / FTC Commercial Transparency
                    </strong>
                    Vitalis Journal is reader-supported. When you purchase lab-verified products through partner links or promo codes on our platform, we may earn a referral commission at zero additional cost to you.
                </div>
            </div>

            <div class="pt-6 border-t border-white/[0.08] flex flex-col sm:flex-row sm:items-center justify-between gap-4 text-xs text-slate-500">
                <div class="flex flex-wrap items-center gap-3">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 font-mono text-[10.5px]">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                        <span>Clinical Databases Online</span>
                    </span>
                    <span>&copy; {{ date('Y') }} Vitalis Journal &bull; New York, NY, United States. All rights reserved.</span>
                </div>

                <div class="flex flex-wrap items-center gap-5 text-slate-400">
                    <a href="{{ route('pages.show', 'medical-review-board') }}" class="hover:text-white transition-colors">Review Board</a>
                    <a href="{{ route('pages.show', 'medical-disclaimer') }}" class="hover:text-white transition-colors">FDA Notice</a>
                    <a href="{{ route('pages.show', 'affiliate-disclosure') }}" class="hover:text-white transition-colors">FTC Disclosure</a>
                    <a href="{{ route('sitemap') }}" class="hover:text-white transition-colors font-mono text-[11px]">sitemap.xml</a>
                </div>
            </div>
        </div>
    </div>

    {{-- Subtle Editorial Wordmark Watermark Across Bottom Edge --}}
    <div aria-hidden="true" class="pointer-events-none select-none text-center overflow-hidden leading-none pb-2">
        <span class="font-serif font-semibold tracking-tight text-[13vw] text-white/[0.025] whitespace-nowrap block -mb-[3.2vw]">
            Vitalis Journal
        </span>
    </div>
</footer>
