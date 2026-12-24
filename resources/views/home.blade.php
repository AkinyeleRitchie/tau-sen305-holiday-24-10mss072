@extends('layouts.app')

@section('content')
    <h1 class="mb-3">Latest posts</h1>

    @auth
        <div class="d-flex gap-2 mb-3">
            <a class="btn btn-primary" href="{{ route('posts.create') }}">+ New post</a>
            <a class="btn btn-outline-light" href="{{ route('posts.mine') }}">My posts</a>
        </div>
    @endauth

    <form class="row g-2 mb-4" method="GET" action="{{ route('home') }}">
        <div class="col-md"><input class="form-control" name="search" value="{{ $search }}" placeholder="Search posts..." aria-label="Search posts"></div>
        <div class="col-md-3">
            <select class="form-select" name="category" aria-label="Category">
                <option value="">All categories</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-auto"><button class="btn btn-primary">Search</button> <a class="btn btn-link" href="{{ route('home') }}">Clear</a></div>
    </form>

    <div class="row g-3">
        @forelse ($posts as $post)
            <div class="col-md-6">
                <article class="card h-100 overflow-hidden">
                    @if ($post->coverUrl())
                        <img class="card-img-top object-fit-cover" src="{{ $post->coverUrl() }}" alt="" height="180" loading="lazy">
                    @endif
                    <div class="card-body">
                        <h2 class="h4"><a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a></h2>
                        <small class="text-stone"><span class="badge rounded-pill text-bg-info">{{ $post->category->name }}</span> {{ $post->user->name }} · {{ $post->published_at?->format('M j, Y') }} · ♥ {{ $post->likes_count }} · {{ $post->comments_count }} {{ Str::plural('comment', $post->comments_count) }}</small>
                        <p class="mt-2 mb-0">{{ Str::limit($post->body, 150) }}</p>
                    </div>
                </article>
            </div>
        @empty
            <p>No posts found.</p>
        @endforelse
    </div>

    <div class="d-flex justify-content-between align-items-center mt-4">
        <span>@unless ($posts->onFirstPage()) <a class="btn btn-outline-light" href="{{ $posts->previousPageUrl() }}">← Newer</a> @endunless</span>
        <span>Page {{ $posts->currentPage() }} of {{ $posts->lastPage() }}</span>
        <span>@if ($posts->hasMorePages()) <a class="btn btn-outline-light" href="{{ $posts->nextPageUrl() }}">Older →</a> @endif</span>
    </div>
@endsection
