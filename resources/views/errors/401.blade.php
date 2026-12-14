@extends('errors.layout')

@section('code', '401')
@section('tone', 'azure')
@section('badge', 'BOOKINGHAI IDENTITY VERIFICATION')
@section('code_label', 'AUTHENTICATION REQUIRED')
@section('title', 'Please Sign In to Access Your Stays & GST Folios')
@section('message', 'Sign in with your verified BookingHai guest credentials or Google account to view live room holds, dining KOT tabs, and downloadable SAC 996311 tax invoices.')

@section('actions')
    <a href="{{ url('/guest/login') }}" class="bh-btn-gold">
        <span>Guest Sign In</span>
        <span aria-hidden="true">&rarr;</span>
    </a>
    <a href="{{ url('/login') }}" class="bh-btn-glass">
        <span>Staff Workspace Login</span>
    </a>
    <a href="{{ url('/') }}" class="bh-btn-glass">
        <span>Home</span>
    </a>
@endsection