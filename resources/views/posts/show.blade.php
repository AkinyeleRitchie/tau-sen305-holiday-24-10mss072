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
    @auth
        <form method="POST" action="{{ route('comments.store', $post) }}">
            @csrf
            <label for="body">Add a comment</label>
            <textarea id="body" name="body" rows="3" style="width:100%; padding:.6rem; font:inherit">{{ old('body') }}</textarea>
            @error('body') <small class="error">{{ $message }}</small> @enderror
            <button>Post comment</button>
        </form>
    @else
        <p><a href="{{ route('login') }}">Log in</a> to comment.</p>
    @endauth

    @forelse ($post->comments as $comment)
        <p style="border-left:4px solid var(--stone); padding-left:1rem">
            <strong>{{ $comment->user->name }}</strong>
                @if ($comment->user_id === $post->user_id)
                    <span style="background:var(--scarlet); color:var(--white); border-radius:999px; padding:.1rem .6rem; font-size:.75rem; font-weight:700; margin-left:.4rem">Publisher</span>
                    @endif
                    <br>{{ $comment->body }}
        </p>
        @can('delete', $comment)
            <form method="POST" action="{{ route('comments.destroy', $comment) }}" onsubmit="return confirm('Delete this comment?')">
                @csrf @method('DELETE')
                <button>Delete comment</button>
            </form>
        @endcan
    @empty
        <p>No comments yet.</p>
    @endforelse
@endsection
