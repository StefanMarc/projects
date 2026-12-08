@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h1>Dashboard</h1>

    <p>Welcome to your dashboard!</p>

    <h2>Your Ads</h2>
    <li><a href="{{ route('ads.create') }}">Create new ad</a></li>
    <ul>
        @foreach ($ads as $ad)
            <div class='ad'>
                <div class='ad-info'>
                    <li>{{ $ad->title }} - {{ $ad->price }}</li>
                    <p>{{ $ad->description }}</p>
                </div>
                <div class='ad-actions'>
                    <a href="{{ route('ads.edit', $ad->id) }}">Edit</a>
                    <form action="{{ route('ads.destroy', $ad->id) }}" method="POST" style="display:inline;"
                    onsubmit="return confirm('Are you sure? This action cannot be undone.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Delete</button>
                    </form>
                </div>
            </div>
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