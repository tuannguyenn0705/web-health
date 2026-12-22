@extends('layouts.admin')

@section('title', 'Edit Ingredient Monograph')
@section('header_title', 'Edit Ingredient Monograph')

@section('header_actions')
<div class="flex items-center gap-2">
    <a href="{{ route('ingredients.show', $ingredient->slug) }}" target="_blank"
       class="inline-flex items-center text-xs sm:text-sm font-semibold text-[#0A6E63] bg-[#EDF7F4] border border-[#DCE8E6] px-3.5 py-2 rounded-full transition">
        View Live Monograph
    </a>
    <a href="{{ route('admin.ingredients.index') }}"
       class="inline-flex items-center text-xs sm:text-sm font-medium text-[#0C2B2E] bg-white border border-[#DCE8E6] px-4 py-2 rounded-full hover:bg-[#EDF7F4] transition">
        Back to Matrix
    </a>
</div>
@endsection

@section('content')
<form action="{{ route('admin.ingredients.update', $ingredient) }}" method="POST" class="space-y-6">
    @csrf
    @method('PUT')
    @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-2xl text-sm">
            {{ $errors->first() }}
        </div>
    @endif
    @include('admin.ingredients._form', ['ingredient' => $ingredient, 'deals' => $deals])
</form>
@endsection
