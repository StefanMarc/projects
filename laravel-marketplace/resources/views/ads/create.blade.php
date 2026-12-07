@extends('layouts.app')

@section('title', 'Create Ad')

@section('content')
    <h1>Create Ad</h1>

    <form action="{{ route('ads.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="title">Title</label>
            <input type="text" name="title" id="title" class="form-control" required>
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea name="description" id="description" class="form-control" required></textarea>
        </div>

        <div class="form-group">
            <label for="price">Price</label>
            <input type="number" name="price" id="price" class="form-control" step="0.01" required>
        </div>

        @foreach($categories as $category)
            <div class="form-group">
                <input type='radio' name="category_id" id="category" value="{{ $category->id }}">
                <label for="category-{{ $category->id }}">{{ $category->name }}</label> 
            </div>
        @endforeach

        <button type="submit" class="btn btn-primary">Create Ad</button>
    </form>
@endsection