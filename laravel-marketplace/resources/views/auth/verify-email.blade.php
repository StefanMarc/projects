@extends('layouts.app')

@section('title', 'Verify Email')

@section('content')
    <h1>Verify Your Email Address</h1>

    <p>
        Before proceeding, please check your email for a verification link.
        If you did not receive the email, click the button below to request another.
    </p>

    <form method="POST" action="{{ route('verification.send') }}">
        @csrf
        <button type="submit">Resend Verification Email</button>
    </form>
@endsection