@extends('layouts.app')

@section('title', 'Editorial & Commerce Console Sign In')

@section('content')
<div class="min-h-[75dvh] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full bg-white p-8 sm:p-10 rounded-3xl shadow-botanical border border-[#DFEAE2]">
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-[#0E2A1F] text-white mb-4">
                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                    <path d="m9 12 2 2 4-4"/>
                </svg>
            </div>
            <h1 class="font-serif text-2xl sm:text-3xl font-semibold text-[#0E2A1F] tracking-tight">
                Vitalis Editorial Console
            </h1>
            <p class="mt-1.5 text-xs text-[#5C6F66]">
                Authorized access for editors, medical reviewers, and commerce analysts
            </p>
        </div>

        <form class="space-y-5" action="{{ route('login') }}" method="POST">
            @csrf

            <input type="text" name="website_url_hp" style="display:none !important; position:absolute !important; left:-9999px !important;" tabindex="-1" autocomplete="off">

            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-xs">
                    {{ $errors->first() }}
                </div>
            @endif

            <div>
                <label for="email" class="block text-xs font-semibold text-[#0E2A1F] mb-1.5">Editorial Email</label>
                <input id="email" name="email" type="email" required autofocus value="{{ old('email') }}"
                       placeholder="editorial@vitalisjournal.org"
                       autocomplete="email"
                       class="block w-full px-4 py-2.5 bg-[#F7F9F7] border border-[#DFEAE2] rounded-xl text-sm text-[#0E2A1F] placeholder-[#5C6F66] focus:outline-none focus:border-[#1B6B50]">
            </div>

            <div>
                <label for="password" class="block text-xs font-semibold text-[#0E2A1F] mb-1.5">Password</label>
                <input id="password" name="password" type="password" required
                       placeholder="Enter your password"
                       autocomplete="current-password"
                       class="block w-full px-4 py-2.5 bg-[#F7F9F7] border border-[#DFEAE2] rounded-xl text-sm text-[#0E2A1F] placeholder-[#5C6F66] focus:outline-none focus:border-[#1B6B50]">
            </div>

            <div class="flex items-center justify-between pt-1">
                <label class="flex items-center gap-2 cursor-pointer select-none">
                    <input id="remember" name="remember" type="checkbox" class="h-4 w-4 text-[#0E2A1F] focus:ring-[#1B6B50] border-[#DFEAE2] rounded">
                    <span class="text-xs text-[#5C6F66] font-medium">Keep me signed in on this workstation</span>
                </label>
            </div>

            <button type="submit" class="w-full py-3 px-4 rounded-full text-sm font-semibold text-white bg-[#0E2A1F] hover:bg-[#1B6B50] transition cursor-pointer active:scale-[0.99]">
                Sign In to Console &rarr;
            </button>
        </form>
    </div>
</div>
@endsection
