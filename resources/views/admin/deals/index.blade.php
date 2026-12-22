@extends('layouts.admin')

@section('title', 'Lab-Verified Wellness Deals')
@section('header_title', 'Lab-Verified Wellness Deals')

@section('header_actions')
<div class="flex items-center gap-2.5">
    <a href="{{ route('deals.index') }}" target="_blank"
       class="inline-flex items-center text-xs sm:text-sm font-medium text-[#0C2B2E] bg-white border border-[#DCE8E6] px-3.5 py-2 rounded-full hover:bg-[#EDF7F4] transition">
        View Public Directory
    </a>
    <a href="{{ route('admin.deals.create') }}"
       class="inline-flex items-center bg-[#0C2B2E] hover:bg-[#0A6E63] text-white text-xs sm:text-sm font-semibold px-4 py-2 rounded-full transition">
        + New Verified Product
    </a>
</div>
@endsection

@section('content')
<div class="space-y-6">
    <div class="bg-white p-2 rounded-2xl border border-[#DCE8E6] flex flex-wrap gap-1.5">
        @php
            $tabs = [
                ['key' => null, 'label' => 'All Deals', 'count' => $counts['all'] ?? 0],
                ['key' => 'active', 'label' => 'Active', 'count' => $counts['active'] ?? 0],
                ['key' => 'inactive', 'label' => 'Hidden', 'count' => $counts['inactive'] ?? 0],
            ];
            $currentStatus = request('status');
        @endphp

        @foreach($tabs as $tab)
            @php $isActive = ($tab['key'] === null && !$currentStatus) || ($tab['key'] === $currentStatus); @endphp
            <a href="{{ route('admin.deals.index', array_merge(request()->except(['page']), ['status' => $tab['key']])) }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs sm:text-sm font-medium transition {{ $isActive ? 'bg-[#0C2B2E] text-white font-semibold' : 'text-[#5B7472] hover:text-[#0C2B2E] hover:bg-[#EDF7F4]' }}">
                <span>{{ $tab['label'] }}</span>
                <span class="px-2 py-0.5 rounded-full font-mono text-xs {{ $isActive ? 'bg-white/20 text-white' : 'bg-[#EDF7F4] text-[#0C2B2E]' }}">
                    {{ $tab['count'] }}
                </span>
            </a>
        @endforeach
    </div>

    <div class="bg-white p-5 rounded-2xl border border-[#DCE8E6]">
        <form method="GET" action="{{ route('admin.deals.index') }}" class="grid grid-cols-1 lg:grid-cols-12 gap-3.5 items-center">
            @if(request('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
            @endif
            <div class="lg:col-span-10">
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Search product title, brand, or partner URL..."
                       class="w-full px-4 py-2.5 bg-[#F6FAF9] border border-[#DCE8E6] rounded-xl text-sm text-[#0C2B2E]">
            </div>
            <div class="lg:col-span-2 flex items-center gap-2">
                <button type="submit" class="w-full py-2.5 px-4 bg-[#0C2B2E] hover:bg-[#0A6E63] text-white rounded-xl text-sm font-semibold transition cursor-pointer">
                    Search
                </button>
                @if(request('search'))
                    <a href="{{ route('admin.deals.index', ['status' => request('status')]) }}" class="py-2.5 px-3 bg-[#EDF7F4] text-[#0C2B2E] rounded-xl text-xs font-medium">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <div class="bg-white rounded-2xl border border-[#DCE8E6] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#EDF7F4] border-b border-[#DCE8E6] text-[#0C2B2E] text-xs font-mono uppercase">
                        <th class="py-3.5 px-6">Product &amp; Brand</th>
                        <th class="py-3.5 px-4">Lab Certification &amp; Purity</th>
                        <th class="py-3.5 px-4">Pricing &amp; Code</th>
                        <th class="py-3.5 px-4 text-center">Clicks</th>
                        <th class="py-3.5 px-4">Status</th>
                        <th class="py-3.5 px-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EDF7F4] text-sm">
                    @forelse($deals as $deal)
                        <tr class="hover:bg-[#F6FAF9] transition">
                            <td class="py-4 px-6 max-w-md">
                                <div class="flex items-center gap-3.5">
                                    <div class="w-12 h-12 rounded-xl bg-[#EDF7F4] border border-[#DCE8E6] overflow-hidden shrink-0 flex items-center justify-center">
                                        @if($deal->image_url)
                                            <img src="{{ $deal->image_url }}" alt="{{ $deal->title }}" class="w-full h-full object-cover">
                                        @else
                                            <span class="text-[10px] font-mono font-bold text-[#0C2B2E]">COA</span>
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <span class="text-xs font-semibold text-[#0A6E63] block">{{ $deal->brand_name ?? 'Verified Partner' }}</span>
                                        <a href="{{ route('admin.deals.edit', $deal) }}" class="font-semibold text-[#0C2B2E] hover:text-[#0A6E63] truncate block">
                                            {{ $deal->title }}
                                        </a>
                                        @if($deal->dosage_summary)
                                            <span class="text-[11px] font-mono text-[#5B7472] truncate block">{{ $deal->dosage_summary }}</span>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            <td class="py-4 px-4 whitespace-nowrap text-xs">
                                <span class="font-medium text-[#0C2B2E] block">{{ $deal->certification_badge ?? 'Third-Party Tested' }}</span>
                                @if($deal->purity_score)
                                    <span class="font-mono text-[#0A6E63] font-semibold">Purity {{ $deal->purity_score }}/10</span>
                                @endif
                            </td>

                            <td class="py-4 px-4 whitespace-nowrap font-mono text-xs">
                                <div class="flex items-center gap-1.5">
                                    <span class="px-2 py-0.5 rounded bg-[#0F8B7D] text-white font-semibold">{{ $deal->badge_text ?: 'Deal' }}</span>
                                    @if($deal->coupon_code)
                                        <span class="px-2 py-0.5 rounded border border-dashed border-[#5B7472] text-[#0C2B2E]">{{ $deal->coupon_code }}</span>
                                    @endif
                                </div>
                                @if($deal->price_per_serving)
                                    <span class="text-[#5B7472] block mt-1">{{ $deal->price_per_serving }}</span>
                                @endif
                            </td>

                            <td class="py-4 px-4 text-center font-mono text-xs font-semibold text-[#0F8B7D]">
                                {{ number_format($deal->clicks_count ?? 0) }}
                            </td>

                            <td class="py-4 px-4 whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-full text-xs font-medium {{ $deal->is_active ? 'bg-[#EDF7F4] text-[#0A6E63]' : 'bg-gray-100 text-gray-600' }}">
                                    {{ $deal->is_active ? 'Active' : 'Hidden' }}
                                </span>
                            </td>

                            <td class="py-4 px-6 whitespace-nowrap text-right">
                                <div class="flex items-center justify-end gap-2 text-xs">
                                    <a href="{{ route('admin.deals.edit', $deal) }}" class="px-2.5 py-1.5 rounded-lg bg-[#EDF7F4] hover:bg-[#DCE8E6] text-[#0A6E63] font-semibold transition">Edit</a>
                                    <form method="POST" action="{{ route('admin.deals.destroy', $deal) }}"
                                          onsubmit="return confirm('Remove this product offer?');"
                                          class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-red-50 hover:bg-red-100 text-red-700 font-medium transition cursor-pointer">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-[#5B7472] text-sm">No product offers created yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($deals->hasPages())
            <div class="p-4 border-t border-[#EDF7F4] bg-[#F6FAF9]">
                {{ $deals->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
