@extends('layouts.admin')

@section('title', 'Ingredient Evidence Matrix')
@section('header_title', 'Clinical Ingredient Matrix')

@section('header_actions')
<div class="flex items-center gap-2.5">
    <a href="{{ route('ingredients.index') }}" target="_blank"
       class="inline-flex items-center text-xs sm:text-sm font-medium text-[#0E2A1F] bg-white border border-[#DFEAE2] px-3.5 py-2 rounded-full hover:bg-[#EEF4F0] transition">
        View Public Matrix
    </a>
    <a href="{{ route('admin.ingredients.create') }}"
       class="inline-flex items-center bg-[#0E2A1F] hover:bg-[#1B6B50] text-white text-xs sm:text-sm font-semibold px-4 py-2 rounded-full transition">
        + New Ingredient Monograph
    </a>
</div>
@endsection

@section('content')
<div class="space-y-6">
    <div class="bg-white p-5 rounded-2xl border border-[#DFEAE2]">
        <form method="GET" action="{{ route('admin.ingredients.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3.5 items-center">
            <div class="sm:col-span-7">
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Search compound name, scientific formula, or class..."
                       class="w-full px-4 py-2.5 bg-[#F7F9F7] border border-[#DFEAE2] rounded-xl text-sm text-[#0E2A1F]">
            </div>
            <div class="sm:col-span-3">
                <select name="grade" class="w-full px-3.5 py-2.5 bg-[#F7F9F7] border border-[#DFEAE2] rounded-xl text-sm text-[#0E2A1F]">
                    <option value="">All Evidence Grades</option>
                    <option value="A" {{ request('grade') === 'A' ? 'selected' : '' }}>Grade A (Strong RCTs)</option>
                    <option value="B" {{ request('grade') === 'B' ? 'selected' : '' }}>Grade B (Moderate)</option>
                    <option value="C" {{ request('grade') === 'C' ? 'selected' : '' }}>Grade C (Emerging)</option>
                </select>
            </div>
            <div class="sm:col-span-2 flex items-center gap-2">
                <button type="submit" class="w-full py-2.5 px-4 bg-[#0E2A1F] hover:bg-[#1B6B50] text-white rounded-xl text-sm font-semibold transition cursor-pointer">
                    Filter
                </button>
                @if(request('search') || request('grade'))
                    <a href="{{ route('admin.ingredients.index') }}" class="py-2.5 px-3 bg-[#EEF4F0] text-[#0E2A1F] rounded-xl text-xs font-medium">Reset</a>
                @endif
            </div>
        </form>
    </div>

    <div class="bg-white rounded-2xl border border-[#DFEAE2] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#EEF4F0] border-b border-[#DFEAE2] text-[#0E2A1F] text-xs font-mono uppercase">
                        <th class="py-3.5 px-6">Compound &amp; Scientific Name</th>
                        <th class="py-3.5 px-4">Category</th>
                        <th class="py-3.5 px-4">Evidence Grade</th>
                        <th class="py-3.5 px-4 text-center">Human Trials</th>
                        <th class="py-3.5 px-4">Clinical Dosage</th>
                        <th class="py-3.5 px-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#EEF4F0] text-sm">
                    @forelse($ingredients as $ingredient)
                        <tr class="hover:bg-[#F7F9F7] transition">
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('admin.ingredients.edit', $ingredient) }}" class="font-semibold text-[#0E2A1F] hover:text-[#1B6B50]">
                                        {{ $ingredient->name }}
                                    </a>
                                    @if($ingredient->is_featured)
                                        <span class="px-2 py-0.5 rounded text-[10px] font-mono font-semibold bg-[#EEF4F0] text-[#1B6B50]">Homepage</span>
                                    @endif
                                </div>
                                @if($ingredient->scientific_name)
                                    <p class="text-xs text-[#5C6F66] italic">{{ $ingredient->scientific_name }}</p>
                                @endif
                            </td>
                            <td class="py-4 px-4 text-xs font-medium text-[#5C6F66]">
                                {{ $ingredient->category }}
                            </td>
                            <td class="py-4 px-4">
                                <span class="px-2.5 py-1 rounded-full font-mono text-xs font-semibold {{ $ingredient->evidence_grade === 'A' ? 'bg-[#0E2A1F] text-white' : 'bg-[#EEF4F0] text-[#0E2A1F]' }}">
                                    Grade {{ $ingredient->evidence_grade }}
                                </span>
                            </td>
                            <td class="py-4 px-4 text-center font-mono text-xs font-semibold text-[#0E2A1F]">
                                {{ number_format($ingredient->human_studies_count) }}
                            </td>
                            <td class="py-4 px-4 font-mono text-xs text-[#2D3B36]">
                                {{ $ingredient->clinical_dosage }}
                            </td>
                            <td class="py-4 px-6 whitespace-nowrap text-right">
                                <div class="flex items-center justify-end gap-2 text-xs">
                                    <a href="{{ route('ingredients.show', $ingredient->slug) }}" target="_blank"
                                       class="px-2.5 py-1.5 rounded-lg bg-[#F7F9F7] hover:bg-[#EEF4F0] text-[#0E2A1F] font-medium">View</a>
                                    <a href="{{ route('admin.ingredients.edit', $ingredient) }}"
                                       class="px-2.5 py-1.5 rounded-lg bg-[#EEF4F0] hover:bg-[#DFEAE2] text-[#1B6B50] font-semibold">Edit</a>
                                    <form method="POST" action="{{ route('admin.ingredients.destroy', $ingredient) }}"
                                          onsubmit="return confirm('Delete this ingredient monograph permanently?');"
                                          class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-red-50 hover:bg-red-100 text-red-700 font-medium cursor-pointer">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-[#5C6F66] text-sm">No ingredient monographs found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($ingredients->hasPages())
            <div class="p-4 border-t border-[#EEF4F0] bg-[#F7F9F7]">
                {{ $ingredients->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
