@extends('layouts.app')

@section('content')
    <h1>Latest posts</h1>

    @forelse ($posts as $post)
        <article style="border:2px solid var(--stone); border-radius:12px; padding:0 1.25rem; margin-bottom:1rem">
            <h2><a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a></h2>
            <small style="color:var(--stone)">{{ $post->category->name }} · {{ $post->user->name }} · {{ $post->published_at?->format('M j, Y') }}</small>
            <p>{{ Str::limit($post->body, 150) }}</p>
        </article>
    @empty
        <p>No posts yet.</p>
    @endforelse

    <p style="display:flex; justify-content:space-between">
        <span>@unless ($posts->onFirstPage()) <a href="{{ $posts->previousPageUrl() }}">← Newer</a> @endunless</span>
        <span>Page {{ $posts->currentPage() }} of {{ $posts->lastPage() }}</span>
        <span>@if ($posts->hasMorePages()) <a href="{{ $posts->nextPageUrl() }}">Older →</a> @endif</span>
    </p>
@endsection
