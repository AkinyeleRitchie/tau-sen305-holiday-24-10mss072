@extends('layouts.app')
@section('title', $post->title)

@section('content')
<div class="row justify-content-center"><div class="col-lg-9">
    <a href="{{ route('home') }}">← All posts</a>
    <h1 class="my-3">{{ $post->title }}</h1>
    <small class="text-stone">{{ $post->category->name }} · {{ $post->user->name }} · {{ $post->published_at?->format('M j, Y') }}</small>
    @if ($post->image)
        <img class="w-100 rounded-4 object-fit-cover mt-3" src="{{ $post->coverUrl() }}" alt="" style="max-height:360px">
    @endif
    <p class="mt-3" style="white-space:pre-line">{{ $post->body }}</p>

    @can('update', $post)
        <div class="d-flex gap-2">
            <a class="btn btn-outline-light" href="{{ route('posts.edit', $post) }}">Edit post</a>
            <form method="POST" action="{{ route('posts.destroy', $post) }}" onsubmit="return confirm('Delete this post?')">
                @csrf @method('DELETE')
                <button class="btn btn-primary">Delete post</button>
            </form>
        </div>
    @endcan

    <h2 class="h4 mt-4">Comments ({{ $post->comments->count() }})</h2>
    @auth
        <form class="mb-4" method="POST" action="{{ route('comments.store', $post) }}">
            @csrf
            <label class="form-label" for="body">Add a comment</label>
            <textarea class="form-control @error('body') is-invalid @enderror" id="body" name="body" rows="3">{{ old('body') }}</textarea>
            @error('body') <div class="invalid-feedback">{{ $message }}</div> @enderror
            <button class="btn btn-primary mt-2">Post comment</button>
        </form>
    @else
        <p><a href="{{ route('login') }}">Log in</a> to comment.</p>
    @endauth

    @forelse ($post->comments as $comment)
        <div class="card mb-2"><div class="card-body">
            <strong>{{ $comment->user->name }}</strong>
            @if ($comment->user_id === $post->user_id)
                <span class="badge rounded-pill badge-publisher ms-1">Publisher</span>
            @endif
            <p class="mb-1">{{ $comment->body }}</p>
            @can('delete', $comment)
                <form method="POST" action="{{ route('comments.destroy', $comment) }}" onsubmit="return confirm('Delete this comment?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-primary btn-sm">Delete comment</button>
                </form>
            @endcan
        </div></div>
    @empty
        <p>No comments yet.</p>
    @endforelse
</div></div>
@endsection
