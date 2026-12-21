@extends('layouts.app')

@section('title', 'Ad Details')

@section('content')
    <h1>Ad Details</h1>

    <div class="ad-details">
        <h2>{{ $ad->title }}</h2>
        <p>{{ $ad->description }}</p>
        <p>Price: ${{ number_format($ad->price, 2) }}</p>
        <p>Category: {{ $ad->category->name }}</p>
        <p>By <strong> {{ $ad->user->name }}</strong></p>
    </div>
    <div class="ad-bids">
        <h3>Bids</h3>
        @if($ad->bids->isEmpty())
            <p>No bids for this ad yet.</p>
        @else
            <ul>
                @foreach($bids as $bid)
                    <li>${{ number_format($bid->amount, 2) }} by {{ $bid->user->name }}</li>
                @endforeach
            </ul>
            <form action="{{ route('bids.store', $ad) }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="amount">Place a Bid</label>
                    <input type="number" name="amount" id="amount" class="form-control" step="0.01" required>
                </div>
                <button type="submit" class="btn btn-primary">Submit Bid</button>
            </form>
        @endif
    </div>

    <div class="ad-messages">
        @if($ad->messages->isEmpty())
            <p>No messages available</p>
        @elseif(auth()->user()->id == $ad->user_id)
            @foreach($messages as $message)
                <div class="message-info">
                    <p><strong>{{ $message->user->name }}</strong> wrote: </p>
                    <p>{{ $message->content }}</p>
                    <time datetime="{{ $message->created_at->toISOString() }}">
                        {{ $message->created_at->format('d-m-Y H:i')}}
                    </time>
                </div>
                <form>
                    <input type="text">
                    <button type="submit">React</button>
                </form>
            @endforeach
        @else
            <form class="message-form">
                <div class="form-group">
                    <label for="message">Place a message: </label>                    
                    <input type="text" name="message" id="message">
                </div>
            </form>
        @endif
    </div>
@endsection