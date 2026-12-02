@extends('layouts.admin')

@section('title', 'New Lab-Verified Product')
@section('header_title', 'Add Lab-Verified Wellness Product')

@section('header_actions')
<a href="{{ route('admin.deals.index') }}"
   class="inline-flex items-center text-xs sm:text-sm font-medium text-[#0E2A1F] bg-white border border-[#DFEAE2] px-4 py-2 rounded-full hover:bg-[#EEF4F0] transition">
    Back to Deals
</a>
@endsection

@section('content')
<form action="{{ route('admin.deals.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
    @csrf
    @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-2xl text-sm">
            {{ $errors->first() }}
        </div>
    @endif
    @include('admin.deals._form', ['deal' => null])
</form>
@endsection
