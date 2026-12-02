<?php

namespace App\Http\Controllers;

use App\Models\Deal;
use App\Models\Ingredient;
use Illuminate\View\View;

class RoutineBuilderController extends Controller
{
    /**
     * Display the interactive Daily Wellness Routine & Supplement Stack Builder.
     */
    public function index(): View
    {
        $deals = Deal::active()
            ->orderByDesc('is_featured')
            ->orderBy('order')
            ->get()
            ->map(fn (Deal $deal): array => [
                'id' => $deal->id,
                'brand' => $deal->brand_name,
                'title' => $deal->title,
                'category' => $deal->product_category,
                'dosage' => $deal->dosage_summary,
                'price_per_serving' => $deal->price_per_serving,
                'certification' => $deal->certification_badge,
                'purity_score' => $deal->purity_score,
                'coupon_code' => $deal->coupon_code,
                'badge_text' => $deal->badge_text,
                'go_url' => route('deals.go', $deal),
            ])
            ->values();

        $ingredients = Ingredient::orderBy('evidence_grade')
            ->get(['name', 'slug', 'evidence_grade', 'clinical_dosage', 'optimal_timing'])
            ->keyBy('slug');

        return view('routine.index', compact('deals', 'ingredients'));
    }
}
