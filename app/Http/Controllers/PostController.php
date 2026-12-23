<?php

namespace App\Http\Controllers;

use App\Models\Post;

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
}
