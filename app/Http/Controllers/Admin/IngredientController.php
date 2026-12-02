<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Deal;
use App\Models\Ingredient;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class IngredientController extends Controller
{
    public function index(Request $request): View
    {
        $query = Ingredient::withCount('deals');

        if ($request->filled('grade') && in_array($request->grade, ['A', 'B', 'C'], true)) {
            $query->where('evidence_grade', $request->grade);
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->search);
            $query->where(function ($q) use ($search): void {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('scientific_name', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            });
        }

        $ingredients = $query->orderBy('evidence_grade')
            ->orderByDesc('human_studies_count')
            ->paginate(15)
            ->withQueryString();

        return view('admin.ingredients.index', compact('ingredients'));
    }

    public function create(): View
    {
        $deals = Deal::orderBy('brand_name')->orderBy('title')->get();

        return view('admin.ingredients.create', compact('deals'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateIngredient($request);

        $baseSlug = Str::slug($validated['name']) ?: 'ingredient-'.time();
        $slug = $baseSlug;
        $counter = 1;
        while (Ingredient::where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        $validated['slug'] = $slug;
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['primary_benefits'] = $this->parseBenefits($request);

        $ingredient = Ingredient::create($validated);

        if ($request->filled('deals')) {
            $ingredient->deals()->sync($request->deals);
        }

        return redirect()->route('admin.ingredients.index')
            ->with('success', 'Clinical ingredient monograph has been created.');
    }

    public function edit(Ingredient $ingredient): View
    {
        $ingredient->load('deals');
        $deals = Deal::orderBy('brand_name')->orderBy('title')->get();

        return view('admin.ingredients.edit', compact('ingredient', 'deals'));
    }

    public function update(Request $request, Ingredient $ingredient): RedirectResponse
    {
        $validated = $this->validateIngredient($request);

        if ($ingredient->name !== $validated['name']) {
            $baseSlug = Str::slug($validated['name']) ?: 'ingredient-'.time();
            $slug = $baseSlug;
            $counter = 1;
            while (Ingredient::where('slug', $slug)->where('id', '!=', $ingredient->id)->exists()) {
                $slug = "{$baseSlug}-{$counter}";
                $counter++;
            }
            $validated['slug'] = $slug;
        }

        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['primary_benefits'] = $this->parseBenefits($request);

        $ingredient->update($validated);
        $ingredient->deals()->sync($request->input('deals', []));

        return redirect()->route('admin.ingredients.index')
            ->with('success', 'Clinical ingredient monograph has been updated.');
    }

    public function destroy(Ingredient $ingredient): RedirectResponse
    {
        $ingredient->deals()->detach();
        $ingredient->delete();

        return redirect()->route('admin.ingredients.index')
            ->with('success', 'Ingredient monograph has been deleted.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateIngredient(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:180',
            'scientific_name' => 'nullable|string|max:220',
            'category' => 'required|string|max:80',
            'evidence_grade' => 'required|in:A,B,C',
            'human_studies_count' => 'nullable|integer|min:0|max:50000',
            'clinical_dosage' => 'nullable|string|max:255',
            'optimal_timing' => 'nullable|string|max:255',
            'synergies' => 'nullable|string|max:255',
            'cautions_interactions' => 'nullable|string|max:2000',
            'summary' => 'required|string|max:1200',
            'mechanism_of_action' => 'nullable|string|max:4000',
            'is_featured' => 'nullable|boolean',
            'deals' => 'nullable|array',
            'deals.*' => 'exists:deals,id',
        ]);
    }

    /**
     * @return array<int, string>|null
     */
    private function parseBenefits(Request $request): ?array
    {
        $raw = $request->input('primary_benefits_text', $request->input('primary_benefits'));
        if (is_array($raw)) {
            $items = array_values(array_filter(array_map('trim', $raw)));

            return empty($items) ? null : $items;
        }
        if (is_string($raw) && trim($raw) !== '') {
            $lines = preg_split('/\r\n|\r|\n/', trim($raw)) ?: [];
            $items = array_values(array_filter(array_map(fn (string $l) => ltrim(trim($l), '-•* '), $lines)));

            return empty($items) ? null : $items;
        }

        return null;
    }
}
