@extends('layouts.app')

@section('title', 'Ads')

@section('content')
    <h1>Ads</h1>

    @if($ads->isEmpty())
        <p>No ads available.</p>
    @else
        <div class="ads-list">
            @foreach($ads as $ad)
                <a href="{{ route('ads.show', $ad) }}">
                    <div class="ad-item">
                        <h2>{{ $ad->title }}</h2>
                        <p>{{ $ad->description }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    @endif
@endsection