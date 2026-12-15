@extends('layouts.app')

@section('title', 'Ads')

@section('content')

    <fieldset id="search-bar">
        <legend>Search ads for: </legend>
        <form action="{{ route('ads.index') }}" method="GET">
            <input name="search" id="search">

            <button type="submit" class="btn btn-primary">Search</button>
        </form>
    </fieldset>

    <fieldset id="category-filter">
        <legend>Filter ads by category: </legend>
        <form action="{{ route('ads.index') }}" method="GET">
            <select name="category_id" id="category_id">
                <option value="" @selected(!request()->filled('category_id'))>All categories</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="btn btn-primary">Apply filter</button>
        </form>
    </fieldset>

    <form action="{{ route('ads.index') }}" method="GET">
        <button type="submit" class="btn btn-primary">Remove filters</button>
    </form>

    <h1>Ads</h1>

    @if($ads->isEmpty())
        <p>No ads available.</p>
    @else
        <div class="ads-list">
            @foreach($ads as $ad)
                <a class="ad-link" href="{{ route('ads.show', $ad) }}">
                    <div class="ad-item">
                        <h2>{{ $ad->title }}</h2>
                        <p>{{ $ad->description }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    @endif

    {{ $ads->links() }}
@endsection