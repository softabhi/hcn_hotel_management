@extends('errors.layout')

@section('code', '419')
@section('tone', 'amber')
@section('badge', 'BOOKINGHAI SECURITY SHIELD')
@section('code_label', 'SESSION TOKEN EXPIRED')
@section('title', 'Your Security Session Timed Out for Protection')
@section('message', 'Because the page remained inactive for a while, we paused your form token to protect your guest account and SAC 996311 billing details. Refresh once to continue seamlessly.')

@section('actions')
    <button type="button" onclick="window.location.reload()" class="bh-btn-gold">
        <span>Refresh Secure Session</span>
        <span aria-hidden="true">&#8635;</span>
    </button>
    <a href="{{ url('/book') }}" class="bh-btn-glass">
        <span>Fresh Room Search</span>
    </a>
@endsection