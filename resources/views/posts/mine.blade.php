@extends('layouts.app')
@section('title', 'My posts')

@section('content')
    <h1 class="mb-3">My posts</h1>
    <a class="btn btn-primary mb-3" href="{{ route('posts.create') }}">+ New post</a>
    <div class="list-group mb-3">
        @forelse ($posts as $post)
            <a class="list-group-item list-group-item-action d-flex justify-content-between gap-2" href="{{ route('posts.show', $post) }}">
                <span>{{ $post->title }}</span><span class="badge text-bg-secondary align-self-center">{{ $post->status }}</span>
            </a>
        @empty
            <p>You haven’t written anything yet.</p>
        @endforelse
    </div>
    @unless ($posts->onFirstPage()) <a class="btn btn-outline-light" href="{{ $posts->previousPageUrl() }}">← Newer</a> @endunless
    @if ($posts->hasMorePages()) <a class="btn btn-outline-light" href="{{ $posts->nextPageUrl() }}">Older →</a> @endif
@endsection
