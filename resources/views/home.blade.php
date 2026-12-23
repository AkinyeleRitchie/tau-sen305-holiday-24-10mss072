@extends('layouts.app')

@section('content')
    <h1>Latest posts</h1>

    @auth
        <p><a href="{{ route('posts.create') }}">+ New post</a> · <a href="{{ route('posts.mine') }}">My posts</a></p>
    @endauth

    <form method="GET" action="{{ route('home') }}" style="display:flex; flex-wrap:wrap; gap:.5rem; margin-bottom:1.5rem">
        <input name="search" value="{{ $search }}" placeholder="Search posts..." aria-label="Search posts" style="flex:1; width:auto">
        <select name="category" aria-label="Category" style="padding:.6rem; border-radius:8px; font:inherit">
            <option value="">All categories</option>
            @foreach ($categories as $category)
                <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>{{ $category->name }}</option>
            @endforeach
        </select>
        <button>Search</button>
        <a href="{{ route('home') }}" style="align-self:center">Clear</a>
    </form>

    @forelse ($posts as $post)
        <article style="border:2px solid var(--stone); border-radius:12px; padding:0 1.25rem; margin-bottom:1rem">
            <h2><a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a></h2>
            <small style="color:var(--stone)">{{ $post->category->name }} · {{ $post->user->name }} · {{ $post->published_at?->format('M j, Y') }}</small>
            <p>{{ Str::limit($post->body, 150) }}</p>
        </article>
    @empty
        <p>No posts found.</p>
    @endforelse

    <p style="display:flex; justify-content:space-between">
        <span>@unless ($posts->onFirstPage()) <a href="{{ $posts->previousPageUrl() }}">← Newer</a> @endunless</span>
        <span>Page {{ $posts->currentPage() }} of {{ $posts->lastPage() }}</span>
        <span>@if ($posts->hasMorePages()) <a href="{{ $posts->nextPageUrl() }}">Older →</a> @endif</span>
    </p>
@endsection
