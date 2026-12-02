<?php

namespace App\Http\Controllers;

use App\Models\Deal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DealController extends Controller
{
    /**
     * Display lab-verified wellness products, third-party COA supplements, and partner offers.
     */
    public function index(Request $request): View
    {
        $query = Deal::active();

        if ($request->filled('filter')) {
            if ($request->filter === 'featured') {
                $query->where('is_featured', true);
            } elseif ($request->filter === 'coupon') {
                $query->whereNotNull('coupon_code')->where('coupon_code', '!=', '');
            }
        }

        if ($request->filled('category') && array_key_exists((string) $request->category, Deal::PRODUCT_CATEGORIES)) {
            $query->where('product_category', $request->category);
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->search);
            $query->where(function ($q) use ($search): void {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('brand_name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('dosage_summary', 'like', "%{$search}%")
                    ->orWhere('certification_badge', 'like', "%{$search}%")
                    ->orWhere('coupon_code', 'like', "%{$search}%");
            });
        }

        $deals = $query->orderBy('order')
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('deals.index', compact('deals'));
    }

    /**
     * Track outbound partner click and redirect to verified merchant offer.
     */
    public function go(Deal $deal): RedirectResponse
    {
        $deal->increment('clicks_count');

        return redirect()->away($deal->affiliate_url);
    }
}
