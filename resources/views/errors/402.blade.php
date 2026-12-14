@extends('errors.layout')

@section('code', '402')
@section('tone', 'amber')
@section('badge', 'BOOKINGHAI FOLIO SETTLEMENT')
@section('code_label', 'SETTLEMENT REQUIRED')
@section('title', 'Folio Deposit or Payment Confirmation Needed')
@section('message', 'This booking action requires an active deposit or folio settlement via UPI, RuPay, or card before confirmation can proceed.')

@section('actions')
    <a href="{{ url('/guest/portal') }}" class="bh-btn-gold">
        <span>Open My Stays &amp; Bills</span>
        <span aria-hidden="true">&rarr;</span>
    </a>
    <a href="{{ url('/contact') }}" class="bh-btn-glass">
        <span>Contact Billing Desk</span>
    </a>
@endsection