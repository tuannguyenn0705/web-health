<?php

namespace App\Http\Controllers;

use App\Models\Deal;
use App\Models\Ingredient;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PostController extends Controller
{
    /**
     * Display filterable list of medically reviewed health articles, product reviews, and protocols.
     */
    public function index(Request $request): View
    {
        $query = Post::published()->with(['category', 'author', 'tags']);

        if ($request->filled('type') && in_array($request->type, ['news', 'review', 'guide', 'tutorial'], true)) {
            $query->ofType((string) $request->type);
        }

        if ($request->filled('grade') && in_array($request->grade, ['A', 'B', 'C'], true)) {
            $query->where('evidence_grade', $request->grade);
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->search);
            $query->where(function ($q) use ($search): void {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('excerpt', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%")
                    ->orWhere('reviewer_name', 'like', "%{$search}%");
            });
        }

        $posts = $query->latest('published_at')->paginate(15)->withQueryString();

        return view('posts.index', compact('posts'));
    }

    /**
     * Display a medically reviewed clinical article with Key Takeaways and PubMed references.
     */
    public function show(string $slug): View
    {
        $post = Post::where('slug', $slug)
            ->published()
            ->with(['category', 'author', 'tags'])
            ->firstOrFail();

        $post->incrementViews();

        $relatedPosts = Post::published()
            ->where('category_id', $post->category_id)
            ->where('id', '!=', $post->id)
            ->with(['category', 'author'])
            ->latest('published_at')
            ->take(3)
            ->get();

        if ($relatedPosts->count() < 3) {
            $excludeIds = $relatedPosts->pluck('id')->push($post->id)->all();
            $morePosts = Post::published()
                ->whereNotIn('id', $excludeIds)
                ->with(['category', 'author'])
                ->latest('published_at')
                ->take(3 - $relatedPosts->count())
                ->get();
            $relatedPosts = $relatedPosts->concat($morePosts);
        }

        $promoBrand = data_get($post->promo_card, 'brand_name');
        $sidebarDealsQuery = Deal::active();

        if (! empty($promoBrand)) {
            $sidebarDealsQuery->orderByRaw('CASE WHEN brand_name = ? THEN 0 ELSE 1 END', [$promoBrand]);
        }

        $sidebarDeals = $sidebarDealsQuery
            ->orderByDesc('is_featured')
            ->orderBy('order')
            ->latest()
            ->take(3)
            ->get();

        $trendingPosts = Post::published()
            ->where('id', '!=', $post->id)
            ->with('category')
            ->orderByDesc('views_count')
            ->take(4)
            ->get();

        $relatedIngredients = Ingredient::query()
            ->orderByDesc('is_featured')
            ->take(3)
            ->get();

        return view('posts.show', compact(
            'post',
            'relatedPosts',
            'sidebarDeals',
            'trendingPosts',
            'relatedIngredients'
        ));
    }
}
