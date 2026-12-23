<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->string('search')->trim()->toString();

        $posts = Post::with(['user', 'category'])
            ->where('status', 'published')
            ->when($search !== '', fn ($query) => $query->where(fn ($q) => $q
                ->where('title', 'like', "%{$search}%")
                ->orWhere('body', 'like', "%{$search}%")))
            ->when($request->filled('category'), fn ($query) => $query->whereHas(
                'category', fn ($q) => $q->where('slug', $request->query('category'))))
            ->latest('published_at')
            ->paginate(6)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('home', compact('posts', 'categories', 'search'));
    }

    public function show(Post $post)
    {
        Gate::authorize('view', $post);
        $post->load(['user', 'category', 'comments.user']);

        return view('posts.show', compact('post'));
    }
}
