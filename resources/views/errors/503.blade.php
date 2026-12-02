@extends('errors.layout')

@section('title', '503 - Scheduled Maintenance')
@section('code', '503')
@section('badge', 'Maintenance • System Upgrade')
@section('badge_style', 'bg-[#EEF4F0] text-[#1B6B50] border-[#DFEAE2]')
@section('headline', 'Scheduled System Maintenance')

@section('message')
Vitalis Journal is currently performing a brief clinical database update to ensure fast, reliable access to our research library and calculators. We will be back online shortly.
@endsection
