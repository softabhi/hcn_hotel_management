@extends('errors.layout')

@section('code', '500')
@section('tone', 'rose')
@section('badge', 'BOOKINGHAI ENGINEERING TELEMETRY')
@section('code_label', 'UNEXPECTED SERVER INTERRUPTION')
@section('title', 'Our Concierge Engine Hit a Temporary Snag')
@section('message', 'Your reservation ledger and payment records remain completely safe, but our server encountered an unexpected issue completing this request. Please retry in a moment or reach our 24×7 Kolkata desk.')

@section('actions')
    <button type="button" onclick="window.location.reload()" class="bh-btn-gold">
        <span>Retry Request Now</span>
        <span aria-hidden="true">&#8635;</span>
    </button>
    <a href="{{ url('/') }}" class="bh-btn-glass">
        <span>Return Home</span>
    </a>
    <a href="{{ url('/contact') }}" class="bh-btn-glass">
        <span>24×7 Desk Support</span>
    </a>
@endsection