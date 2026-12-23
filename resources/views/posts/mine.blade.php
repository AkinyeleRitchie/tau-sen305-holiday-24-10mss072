@extends('layouts.app')
@section('title', 'My posts')

@section('content')
    <h1>My posts</h1>
    <p><a href="{{ route('posts.create') }}">+ New post</a></p>
    @forelse ($posts as $post)
        <p><a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a> <small style="color:var(--stone)">({{ $post->status }})</small></p>
    @empty
        <p>You haven’t written anything yet.</p>
    @endforelse
    <p>
        @unless ($posts->onFirstPage()) <a href="{{ $posts->previousPageUrl() }}">← Newer</a> @endunless
        @if ($posts->hasMorePages()) <a href="{{ $posts->nextPageUrl() }}">Older →</a> @endif
    </p>
@endsection
