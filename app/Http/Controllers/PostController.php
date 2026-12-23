<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Support\Facades\Gate;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::with(['user', 'category'])
            ->where('status', 'published')
            ->latest('published_at')
            ->paginate(6);

        return view('home', compact('posts'));
    }

    public function show(Post $post)
    {
        Gate::authorize('view', $post);
        $post->load(['user', 'category', 'comments.user']);

        return view('posts.show', compact('post'));
    }
}
