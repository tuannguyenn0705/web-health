@extends('layouts.admin')

@section('title', 'Topic Categories')
@section('header_title', 'Clinical Topic Categories')

@section('header_actions')
<a href="{{ route('admin.categories.create') }}"
   class="inline-flex items-center bg-[#0E2A1F] hover:bg-[#1B6B50] text-white text-xs sm:text-sm font-semibold px-4 py-2 rounded-full transition">
    + New Category
</a>
@endsection

@section('content')
<div class="bg-white rounded-2xl border border-[#DFEAE2] overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-[#EEF4F0] border-b border-[#DFEAE2] text-[#0E2A1F] text-xs font-mono uppercase">
                    <th class="py-3.5 px-6">Category Name</th>
                    <th class="py-3.5 px-4">URL Slug</th>
                    <th class="py-3.5 px-4 text-center">Articles</th>
                    <th class="py-3.5 px-4">Order</th>
                    <th class="py-3.5 px-4">Status</th>
                    <th class="py-3.5 px-6 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-[#EEF4F0] text-sm">
                @forelse($categories as $category)
                    <tr class="hover:bg-[#F7F9F7] transition">
                        <td class="py-4 px-6 font-semibold text-[#0E2A1F]">
                            <div>{{ $category->name }}</div>
                            @if($category->description)
                                <p class="text-xs text-[#5C6F66] font-normal mt-0.5">{{ Str::limit($category->description, 65) }}</p>
                            @endif
                        </td>
                        <td class="py-4 px-4 font-mono text-[#5C6F66] text-xs">/categories/{{ $category->slug }}</td>
                        <td class="py-4 px-4 text-center font-mono text-xs">
                            <span class="px-2.5 py-1 rounded-full bg-[#EEF4F0] text-[#0E2A1F] font-semibold">{{ $category->posts_count ?? 0 }}</span>
                        </td>
                        <td class="py-4 px-4 font-mono text-xs text-[#5C6F66]">{{ $category->order ?? 0 }}</td>
                        <td class="py-4 px-4">
                            <span class="px-2.5 py-1 rounded-full text-xs font-medium {{ $category->is_active ? 'bg-[#EEF4F0] text-[#1B6B50]' : 'bg-gray-100 text-gray-600' }}">
                                {{ $category->is_active ? 'Active' : 'Hidden' }}
                            </span>
                        </td>
                        <td class="py-4 px-6 whitespace-nowrap text-right">
                            <div class="flex items-center justify-end gap-2 text-xs">
                                <a href="{{ route('categories.show', $category->slug) }}" target="_blank" class="px-2.5 py-1.5 rounded-lg bg-[#F7F9F7] hover:bg-[#EEF4F0] text-[#0E2A1F] font-medium">View</a>
                                <a href="{{ route('admin.categories.edit', $category) }}" class="px-2.5 py-1.5 rounded-lg bg-[#EEF4F0] hover:bg-[#DFEAE2] text-[#1B6B50] font-semibold">Edit</a>
                                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}"
                                      onsubmit="return confirm('Delete this topic category?');"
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
                        <td colspan="6" class="py-10 text-center text-[#5C6F66] text-sm">No categories found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
