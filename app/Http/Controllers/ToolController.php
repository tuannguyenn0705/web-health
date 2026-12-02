<?php

namespace App\Http\Controllers;

use App\Models\Deal;
use App\Models\Post;
use Illuminate\View\View;

class ToolController extends Controller
{
    /**
     * Catalog of the 4 precision interactive health & biomarker calculators.
     *
     * @return array<string, array<string, mixed>>
     */
    public static function catalog(): array
    {
        return [
            'protein-macro-calculator' => [
                'slug' => 'protein-macro-calculator',
                'title' => 'Longevity TDEE, Macro & Optimal Protein Calculator',
                'short_title' => 'Protein & TDEE Calculator',
                'badge' => 'Mifflin-St Jeor + PROT-AGE Model',
                'summary' => 'Compute resting metabolic rate, daily energy expenditure, and leucine-threshold daily protein targets (1.6–2.2 g/kg) to preserve lean muscle and metabolic resilience.',
                'deal_categories' => ['longevity', 'metabolic-fitness'],
                'post_keywords' => ['Protein', 'Creatine', 'Zone-2'],
            ],
            'sleep-cycle-planner' => [
                'slug' => 'sleep-cycle-planner',
                'title' => 'Circadian Sleep Cycle & Caffeine Cutoff Planner',
                'short_title' => 'Sleep & Caffeine Planner',
                'badge' => '90-Min Ultradian & Adenosine Kinetics',
                'summary' => 'Calculate optimal 5-cycle and 6-cycle bedtimes from your wake-up anchor, alongside your last caffeine window, 3-hour pre-sleep meal cutoff, and morning sunlight cue.',
                'deal_categories' => ['sleep-recovery', 'wearables-labs'],
                'post_keywords' => ['Magnesium', 'Sleep', 'HRV'],
            ],
            'hydration-electrolyte-calculator' => [
                'slug' => 'hydration-electrolyte-calculator',
                'title' => 'Precision Hydration & Electrolyte Sweat Calculator',
                'short_title' => 'Hydration & Electrolytes',
                'badge' => 'Sweat Sodium & Osmolarity Estimator',
                'summary' => 'Estimate baseline daily fluid intake plus workout and heat replenishment targets for elemental sodium, potassium, and magnesium.',
                'deal_categories' => ['metabolic-fitness', 'sleep-recovery'],
                'post_keywords' => ['Zone-2', 'Magnesium', 'Hydration'],
            ],
            'cardiometabolic-ratio-calculator' => [
                'slug' => 'cardiometabolic-ratio-calculator',
                'title' => 'Cardiometabolic Waist-to-Height Ratio (WHtR) & BMI Analyzer',
                'short_title' => 'WHtR & BMI Analyzer',
                'badge' => 'Central Adiposity < 0.50 Benchmark',
                'summary' => 'Evaluate both BMI and Waist-to-Height Ratio (waist divided by height)—a superior clinical screening proxy for visceral fat and cardiometabolic health in muscular adults.',
                'deal_categories' => ['longevity', 'vitamins-minerals'],
                'post_keywords' => ['Zone-2', 'Omega-3', 'Vitamin D3'],
            ],
        ];
    }

    /**
     * Display the Interactive Health & Biomarker Calculators Hub.
     */
    public function index(): View
    {
        $tools = self::catalog();
        $featuredDeals = Deal::active()->orderByDesc('is_featured')->orderBy('order')->take(3)->get();

        return view('tools.index', compact('tools', 'featuredDeals'));
    }

    /**
     * Display an individual interactive health calculator with contextual articles and lab-verified products.
     */
    public function show(string $tool): View
    {
        $catalog = self::catalog();
        abort_unless(isset($catalog[$tool]), 404);

        $activeTool = $catalog[$tool];

        $recommendedDeals = Deal::active()
            ->whereIn('product_category', $activeTool['deal_categories'])
            ->orderByDesc('is_featured')
            ->orderBy('order')
            ->take(2)
            ->get();

        if ($recommendedDeals->count() < 2) {
            $recommendedDeals = Deal::active()->orderByDesc('is_featured')->orderBy('order')->take(2)->get();
        }

        $keywords = $activeTool['post_keywords'];
        $recommendedPosts = Post::published()
            ->where(function ($q) use ($keywords): void {
                foreach ($keywords as $kw) {
                    $q->orWhere('title', 'like', "%{$kw}%");
                }
            })
            ->with('category')
            ->latest('published_at')
            ->take(2)
            ->get();

        if ($recommendedPosts->count() < 2) {
            $recommendedPosts = Post::published()->with('category')->latest('published_at')->take(2)->get();
        }

        return view('tools.show', [
            'tool' => $activeTool,
            'allTools' => $catalog,
            'recommendedDeals' => $recommendedDeals,
            'recommendedPosts' => $recommendedPosts,
        ]);
    }
}
