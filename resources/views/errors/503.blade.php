@extends('errors.layout')

@section('code', '503')
@section('tone', 'emerald')
@section('badge', 'SCHEDULED PLATFORM UPGRADE')
@section('code_label', 'MAINTENANCE WINDOW ACTIVE')
@section('title', 'Refining the BookingHai Experience')
@section('message', isset($exception) && $exception->getMessage() ? $exception->getMessage() : 'We are performing a brief scheduled upgrade on our reservation & GST ledger. All confirmed Kolkata stays and front-desk check-ins remain 100% operational.')

@section('actions')
    <button type="button" onclick="window.location.reload()" class="bh-btn-gold">
        <span>Check Live Status</span>
        <span aria-hidden="true">&#8635;</span>
    </button>
    <a href="tel:+919830040018" class="bh-btn-glass">
        <span>&#128222; Call 24×7 Desk</span>
    </a>
@endsection