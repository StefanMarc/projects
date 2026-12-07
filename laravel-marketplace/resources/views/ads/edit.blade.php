@extends('layouts.app')

@section('title', 'Edit Ad')

@section('content')
    <h1>Edit Ad</h1>

    <form action="{{ route('ads.update', $ad->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="title">Title</label>
            <input type="text" name="title" id="title" class="form-control" value="{{ $ad->title }}" required>
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea name="description" id="description" class="form-control" required>{{ $ad->description }}</textarea>
        </div>

        <div class="form-group">
            <label for="price">Price</label>
            <input type="number" name="price" id="price" class="form-control" step="0.01" value="{{ $ad->price }}" required>
        </div>

        @foreach($categories as $category)
            <div class="form-group">
                <input type='radio' name="category_id" id="category" value="{{ $category->id }}" {{ $ad->category_id == $category->id ? 'checked' : '' }}>
                <label for="category-{{ $category->id }}">{{ $category->name }}</label> 
            </div>
        @endforeach

        <button type="submit" class="btn btn-primary">Update Ad</button>
    </form>
@endsection