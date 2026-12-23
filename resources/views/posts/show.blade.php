@extends('layouts.app')
@section('title', $post->title)

@section('content')
    <a href="{{ route('home') }}">← All posts</a>
    <h1>{{ $post->title }}</h1>
    <small style="color:var(--stone)">{{ $post->category->name }} · {{ $post->user->name }} · {{ $post->published_at?->format('M j, Y') }}</small>
    <p style="white-space:pre-line">{{ $post->body }}</p>

    @can('update', $post)
        <p><a href="{{ route('posts.edit', $post) }}">Edit post</a></p>
        <form method="POST" action="{{ route('posts.destroy', $post) }}" onsubmit="return confirm('Delete this post?')">
            @csrf @method('DELETE')
            <button>Delete post</button>
        </form>
    @endcan

    <h2>Comments ({{ $post->comments->count() }})</h2>
    @forelse ($post->comments as $comment)
        <p style="border-left:4px solid var(--stone); padding-left:1rem">
            <strong>{{ $comment->user->name }}</strong><br>{{ $comment->body }}
        </p>
    @empty
        <p>No comments yet.</p>
    @endforelse
@endsection
