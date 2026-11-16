@extends('layouts.app')

@section('title', 'Ads')

@section('content')
    <h1>Ads</h1>

    @if($ads->isEmpty())
        <p>No ads available.</p>
    @else
        <ul>
            @foreach($ads as $ad)
                <li>{{ $ad->title }} - {{ $ad->description }}</li>
            @endforeach
        </ul>
    @endif
@endsection