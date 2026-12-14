@extends('layouts.app')

@section('title', 'Ads')

@section('content')
    <fieldset id="category-filter">
        <legend>Filter ads by category:</legend>

        <form action="{{ route('ads.index') }}" method="GET">
            
            @foreach($categories as $category)
                <div class="form-group">
                    <input type="radio" name="category_id" id="category" value="{{ $category->id }}">
                    <label for="category-{{ $category->id }}">{{ $category->name }}</label>
                </div>
            @endforeach
            <button type="submit" class="btn btn-primary">Apply filter</button>
        </form>
    </fieldset>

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