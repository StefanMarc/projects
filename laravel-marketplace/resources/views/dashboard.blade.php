@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h1>Dashboard</h1>

    <p>Welcome to your dashboard!</p>

    <h2>Your Ads</h2>
    <li><a href="{{ route('ads.create') }}">Create new ad</a></li>
    <ul>
        @foreach ($ads as $ad)
            <li>{{ $ad->title }} - Requested price: {{ $ad->price }}</li>
        @endforeach
    </ul>

    <h2>Your Messages</h2>
    <ul>
        @foreach ($messages as $message)
            <li>{{ $message->content }}</li>
        @endforeach
    </ul>

    <h2>Your Bids</h2>
    <ul>
        @foreach ($bids as $bid)
            <li>{{ $bid->ad->title }} - ${{ number_format($bid->amount, 2) }}</li>
        @endforeach
    </ul>
@endsection