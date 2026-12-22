@extends('layouts.admin')

@section('title', 'New Ingredient Monograph')
@section('header_title', 'Create Ingredient Monograph')

@section('header_actions')
<a href="{{ route('admin.ingredients.index') }}"
   class="inline-flex items-center text-xs sm:text-sm font-medium text-[#0C2B2E] bg-white border border-[#DCE8E6] px-4 py-2 rounded-full hover:bg-[#EDF7F4] transition">
    Back to Matrix
</a>
@endsection

@section('content')
<form action="{{ route('admin.ingredients.store') }}" method="POST" class="space-y-6">
    @csrf
    @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-2xl text-sm">
            {{ $errors->first() }}
        </div>
    @endif
    @include('admin.ingredients._form', ['ingredient' => null, 'deals' => $deals])
</form>
@endsection
