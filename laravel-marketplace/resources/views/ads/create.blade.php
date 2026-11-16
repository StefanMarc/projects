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

        <button type="submit" class="btn btn-primary">Create Ad</button>
    </form>
@endsection