@extends('layouts.app')

@section('title', 'Forgot Password')

@section('content')
    <h1>Forgot Password</h1>

    <form action="{{ route('password.email') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">Send Password Reset Link</button>
    </form>
@endsection