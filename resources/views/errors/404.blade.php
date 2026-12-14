@extends('errors.layout')

@section('code', '404')
@section('tone', 'amber')
@section('badge', 'BOOKINGHAI WAYFINDING DESK')
@section('code_label', 'UNMAPPED SUITE OR URL')
@section('title', 'This Kolkata Address Could Not Be Found')
@section('message', 'The room link, journal story, or page you followed may have moved or been updated. Explore our live Mukundapur, Salt Lake Sector V, and Ballygunge inventory below.')

@section('actions')
    <a href="{{ url('/properties') }}" class="bh-btn-gold">
        <span>Browse Kolkata Properties</span>
        <span aria-hidden="true">&rarr;</span>
    </a>
    <a href="{{ url('/') }}" class="bh-btn-glass">
        <span>BookingHai Home</span>
    </a>
    <button type="button" onclick="if(window.history.length > 1){ window.history.back(); } else { window.location.href='/'; }" class="bh-btn-glass">
        <span>&larr; Previous Page</span>
    </button>
@endsection