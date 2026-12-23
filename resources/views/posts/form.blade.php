@extends('layouts.app')
@section('title', $post->exists ? 'Edit post' : 'New post')

@section('content')
<form class="card" style="max-width:40rem" method="POST" action="{{ $post->exists ? route('posts.update', $post) : route('posts.store') }}">
    @csrf
    @if ($post->exists) @method('PUT') @endif
    <h1>{{ $post->exists ? 'Edit post' : 'New post' }}</h1>

    <label for="title">Title</label>
    <input id="title" name="title" value="{{ old('title', $post->title) }}">
    @error('title') <small class="error">{{ $message }}</small> @enderror

    <label for="category_id">Category</label>
    <select id="category_id" name="category_id" style="width:100%; padding:.6rem">
        @foreach ($categories as $category)
            <option value="{{ $category->id }}" @selected(old('category_id', $post->category_id) == $category->id)>{{ $category->name }}</option>
        @endforeach
    </select>
    @error('category_id') <small class="error">{{ $message }}</small> @enderror

    <label for="body">Body</label>
    <textarea id="body" name="body" rows="10" style="width:100%; padding:.6rem; font:inherit">{{ old('body', $post->body) }}</textarea>
    @error('body') <small class="error">{{ $message }}</small> @enderror

    <label for="status">Status</label>
    <select id="status" name="status" style="width:100%; padding:.6rem">
        @foreach (['draft', 'published'] as $status)
            <option value="{{ $status }}" @selected(old('status', $post->status) === $status)>{{ ucfirst($status) }}</option>
        @endforeach
    </select>
    @error('status') <small class="error">{{ $message }}</small> @enderror

    <button>Save post</button>
</form>
@endsection
