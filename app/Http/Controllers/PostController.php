<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->string('search')->trim()->toString();

        $posts = Post::with(['user', 'category'])
            ->withCount('likes')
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

        // no-store makes the back button fetch fresh like counts
        return response()
            ->view('home', compact('posts', 'categories', 'search'))
            ->header('Cache-Control', 'no-store');
    }

    public function show(Post $post)
    {
        Gate::authorize('view', $post);
        $post->load(['user', 'category', 'comments.user']);

        return view('posts.show', compact('post'));
    }

    public function mine(Request $request)
    {
        $posts = $request->user()->posts()->latest()->paginate(10);

        return view('posts.mine', compact('posts'));
    }

    public function create()
    {
        return view('posts.form', ['post' => new Post, 'categories' => Category::orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['slug'] = Str::slug($data['title']).'-'.Str::lower(Str::random(5));
        $data['published_at'] = $data['status'] === 'published' ? now() : null;

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('posts', 'public');
        }

        $post = $request->user()->posts()->create($data);

        return redirect()->route('posts.show', $post)->with('success', 'Post created.');
    }

    public function edit(Post $post)
    {
        Gate::authorize('update', $post);

        return view('posts.form', ['post' => $post, 'categories' => Category::orderBy('name')->get()]);
    }

    public function update(Request $request, Post $post)
    {
        Gate::authorize('update', $post);
        $data = $this->validated($request);
        $data['published_at'] = $data['status'] === 'published' ? ($post->published_at ?? now()) : null;
        $old = $post->image;
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('posts', 'public');
        }
        $post->update($data);

        if (isset($data['image']) && $old) {
            Storage::disk('public')->delete($old);
        }

        return redirect()->route('posts.show', $post)->with('success', 'Post updated.');
    }

    public function destroy(Post $post)
    {
        Gate::authorize('delete', $post);
        $post->delete();

        return redirect()->route('posts.mine')->with('success', 'Post deleted.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'category_id' => ['required', 'exists:categories,id'],
            'body' => ['required', 'string'],
            'status' => ['required', 'in:draft,published'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
        unset($data['image']); // the stored path is added after the upload

        return $data;
    }
}
