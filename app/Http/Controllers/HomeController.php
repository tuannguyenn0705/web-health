<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Deal;
use App\Models\Ingredient;
use App\Models\Post;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Render the Vitalis Journal homepage with Hero Slideshow, Clinical News Ticker, Promo Banners, and Interactive Modules.
     */
    public function index(): View
    {
        $featuredPosts = Post::published()
            ->featured()
            ->with(['category', 'author'])
            ->latest('published_at')
            ->take(5)
            ->get();

        if ($featuredPosts->count() < 5) {
            $excludeIds = $featuredPosts->pluck('id')->all();
            $fillerPosts = Post::published()
                ->whereNotIn('id', $excludeIds)
                ->with(['category', 'author'])
                ->latest('published_at')
                ->take(5 - $featuredPosts->count())
                ->get();
            $featuredPosts = $featuredPosts->concat($fillerPosts);
        }

        $breakingNews = Post::published()
            ->where('type', 'news')
            ->with(['category', 'author'])
            ->latest('published_at')
            ->take(7)
            ->get();

        $featuredDeals = Deal::active()
            ->orderByDesc('is_featured')
            ->orderBy('order')
            ->latest()
            ->take(11)
            ->get();

        $featuredIngredients = Ingredient::query()
            ->orderByDesc('is_featured')
            ->orderByDesc('human_studies_count')
            ->take(6)
            ->get();

        $latestPosts = Post::published()
            ->with(['category', 'author'])
            ->latest('published_at')
            ->take(9)
            ->get();

        $categories = Category::active()
            ->root()
            ->withCount(['posts' => function ($query): void {
                $query->published();
            }])
            ->orderBy('order')
            ->get();

        return view('home', compact(
            'featuredPosts',
            'breakingNews',
            'featuredDeals',
            'featuredIngredients',
            'latestPosts',
            'categories'
        ));
    }
}
