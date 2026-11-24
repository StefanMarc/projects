@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <h1>Login</h1>

    <form action="{{ route('login.authenticate') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="email">Email</label>
            <input
            type="email" name="email" id="email" class="form-control" required
            value="{{ old('email') ?? '' }}"
            >
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" name="password" id="password" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">Login</button>
    </form>

    <a href="{{ route('password.request') }}">Forgot your password?</a>

    @if ($errors->any())
        <div class="error-messages">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
@endsection