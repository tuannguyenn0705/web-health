<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Deal;
use App\Models\Ingredient;
use App\Models\Post;
use App\Models\Subscriber;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Render the Halewell Editorial & Commerce Console overview.
     */
    public function index(): View
    {
        $stats = [
            'total_posts' => Post::count(),
            'published_posts' => Post::where('status', 'published')->count(),
            'draft_posts' => Post::where('status', 'draft')->count(),
            'total_deals' => Deal::count(),
            'total_deal_clicks' => (int) Deal::sum('clicks_count'),
            'total_ingredients' => Ingredient::count(),
            'total_categories' => Category::count(),
            'total_subscribers' => Subscriber::count(),
        ];

        $recentPosts = Post::with(['category', 'author'])
            ->latest()
            ->take(5)
            ->get();

        $topDeals = Deal::orderByDesc('clicks_count')
            ->orderBy('order')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentPosts', 'topDeals'));
    }
}
