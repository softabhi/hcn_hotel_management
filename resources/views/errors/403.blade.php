@extends('errors.layout')

@section('code', '403')
@section('tone', 'rose')
@section('badge', 'BOOKINGHAI ACCESS GOVERNANCE')
@section('code_label', 'RESTRICTED CLEARANCE ZONE')
@section('title', 'Private Concierge or Staff Clearance Required')
@section('message', isset($exception) && $exception->getMessage() ? $exception->getMessage() : 'This workspace or folio belongs to an authorized staff role or another verified guest profile.')

@section('actions')
    <a href="{{ url('/') }}" class="bh-btn-gold">
        <span>Return to Public Collection</span>
        <span aria-hidden="true">&rarr;</span>
    </a>
    <a href="{{ url('/guest/login') }}" class="bh-btn-glass">
        <span>Switch Account</span>
    </a>
@endsection