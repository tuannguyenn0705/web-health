<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\View\View;

class IngredientController extends Controller
{
    /**
     * Display searchable & filterable Evidence-Graded Ingredient & Nutrient Matrix.
     */
    public function index(Request $request): View
    {
        $query = Ingredient::query()->withCount('deals');

        if ($request->filled('grade') && in_array($request->grade, ['A', 'B', 'C'], true)) {
            $query->where('evidence_grade', $request->grade);
        }

        if ($request->filled('category') && array_key_exists((string) $request->category, Ingredient::CATEGORIES)) {
            $query->where('category', $request->category);
        }

        if ($request->filled('goal')) {
            $goalKeywords = match ((string) $request->goal) {
                'sleep' => ['sleep', 'GABA', 'evening', 'alpha'],
                'longevity' => ['NAD', 'mitochondri', 'longevity', 'CoQ10', 'ATP'],
                'cognitive' => ['cognitive', 'memory', 'brain', 'alpha', 'focus'],
                'gut' => ['intestinal', 'gut', 'microbiome', 'barrier', 'probiotic'],
                'cardiometabolic' => ['triglyceride', 'vascular', 'muscle', 'bone', 'calcium'],
                default => [],
            };

            if (! empty($goalKeywords)) {
                $query->where(function ($q) use ($goalKeywords): void {
                    foreach ($goalKeywords as $kw) {
                        $q->orWhere('summary', 'like', "%{$kw}%")
                            ->orWhere('mechanism_of_action', 'like', "%{$kw}%")
                            ->orWhere('category', 'like', "%{$kw}%");
                    }
                });
            }
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->search);
            $query->where(function ($q) use ($search): void {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('scientific_name', 'like', "%{$search}%")
                    ->orWhere('summary', 'like', "%{$search}%")
                    ->orWhere('clinical_dosage', 'like', "%{$search}%")
                    ->orWhere('synergies', 'like', "%{$search}%");
            });
        }

        $ingredients = $query->orderBy('evidence_grade')
            ->orderByDesc('human_studies_count')
            ->paginate(12)
            ->withQueryString();

        $gradeCounts = [
            'all' => Ingredient::count(),
            'A' => Ingredient::where('evidence_grade', 'A')->count(),
            'B' => Ingredient::where('evidence_grade', 'B')->count(),
            'C' => Ingredient::where('evidence_grade', 'C')->count(),
        ];

        return view('ingredients.index', compact('ingredients', 'gradeCounts'));
    }

    /**
     * Display an individual clinical compound monograph with dosage, cautions, and vetted Deal products.
     */
    public function show(string $slug): View
    {
        $ingredient = Ingredient::where('slug', $slug)
            ->with(['deals' => function ($query): void {
                $query->active()->orderBy('order');
            }])
            ->firstOrFail();

        $relatedIngredients = Ingredient::where('id', '!=', $ingredient->id)
            ->orderByRaw('CASE WHEN category = ? THEN 0 ELSE 1 END', [$ingredient->category])
            ->orderBy('evidence_grade')
            ->take(3)
            ->get();

        $firstWord = explode(' ', $ingredient->name)[0];
        $relatedPosts = Post::published()
            ->where(function ($q) use ($ingredient, $firstWord): void {
                $q->where('title', 'like', "%{$ingredient->name}%")
                    ->orWhere('title', 'like', "%{$firstWord}%")
                    ->orWhere('content', 'like', "%{$firstWord}%");
            })
            ->with('category')
            ->latest('published_at')
            ->take(2)
            ->get();

        return view('ingredients.show', compact('ingredient', 'relatedIngredients', 'relatedPosts'));
    }
}
