@extends('layouts.admin')

@section('title', 'Edit Topic Category')
@section('header_title', 'Edit Topic Category')

@section('header_actions')
<a href="{{ route('admin.categories.index') }}"
   class="inline-flex items-center text-xs sm:text-sm font-medium text-[#0C2B2E] bg-white border border-[#DCE8E6] px-4 py-2 rounded-full hover:bg-[#EDF7F4] transition">
    Back to Categories
</a>
@endsection

@section('content')
<div class="max-w-2xl bg-white p-6 rounded-2xl border border-[#DCE8E6]">
    <form action="{{ route('admin.categories.update', $category) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')
        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 p-3 rounded-xl text-xs">{{ $errors->first() }}</div>
        @endif

        <div>
            <label for="name" class="block text-xs font-semibold text-[#0C2B2E] mb-1">Category Name <span class="text-red-500">*</span></label>
            <input type="text" name="name" id="name" required value="{{ old('name', $category->name) }}"
                   class="w-full px-3.5 py-2.5 bg-[#F6FAF9] border border-[#DCE8E6] rounded-xl text-sm text-[#0C2B2E]">
            <p class="text-xs text-[#5B7472] font-mono mt-1">/categories/{{ $category->slug }}</p>
        </div>

        <div>
            <label for="description" class="block text-xs font-semibold text-[#0C2B2E] mb-1">Editorial Scope Description</label>
            <textarea name="description" id="description" rows="3"
                      class="w-full px-3.5 py-2.5 bg-[#F6FAF9] border border-[#DCE8E6] rounded-xl text-sm text-[#0C2B2E]">{{ old('description', $category->description) }}</textarea>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label for="parent_id" class="block text-xs font-semibold text-[#0C2B2E] mb-1">Parent Category</label>
                <select name="parent_id" id="parent_id" class="w-full px-3 py-2.5 bg-[#F6FAF9] border border-[#DCE8E6] rounded-xl text-sm text-[#0C2B2E]">
                    <option value="">-- Root Category --</option>
                    @foreach($parentCategories as $parent)
                        <option value="{{ $parent->id }}" {{ old('parent_id', $category->parent_id) == $parent->id ? 'selected' : '' }}>{{ $parent->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="order" class="block text-xs font-semibold text-[#0C2B2E] mb-1">Sort Order</label>
                <input type="number" name="order" id="order" value="{{ old('order', $category->order ?? 0) }}" min="0"
                       class="w-full px-3.5 py-2.5 bg-[#F6FAF9] border border-[#DCE8E6] rounded-xl font-mono text-sm text-[#0C2B2E]">
            </div>
        </div>

        <label class="flex items-center gap-2 cursor-pointer pt-2 select-none">
            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $category->is_active) ? 'checked' : '' }}
                   class="h-4 w-4 text-[#0C2B2E] border-[#DCE8E6] rounded">
            <span class="text-xs sm:text-sm font-medium text-[#0C2B2E]">Active on public navigation</span>
        </label>

        <div class="pt-4 border-t border-[#EDF7F4] flex items-center gap-2">
            <button type="submit" class="py-2.5 px-5 bg-[#0C2B2E] hover:bg-[#0A6E63] text-white rounded-full text-xs sm:text-sm font-semibold transition cursor-pointer">
                Save Updates
            </button>
            <a href="{{ route('admin.categories.index') }}" class="py-2.5 px-5 bg-[#EDF7F4] hover:bg-[#DCE8E6] text-[#0C2B2E] rounded-full text-xs sm:text-sm font-medium transition">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection
