<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\PostResource;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->string('search')->trim()->toString();
        $category = $request->string('category')->toString();

        $posts = Post::with(['user', 'category'])
            ->where('status', 'published')
            ->when($search !== '', fn ($query) => $query->where(fn ($q) => $q
                ->where('title', 'like', "%{$search}%")
                ->orWhere('body', 'like', "%{$search}%")))
            ->when($category !== '', fn ($query) => $query->whereHas(
                'category', fn ($q) => $q->where('slug', $category)))
            ->latest('published_at')
            ->paginate(10)
            ->withQueryString();

        return PostResource::collection($posts);
    }

    public function show(Post $post)
    {
        Gate::forUser(auth('api')->user())->authorize('view', $post);

        return new PostResource($post->load(['user', 'category']));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules('required'));
        $data['slug'] = Str::slug($data['title']).'-'.Str::lower(Str::random(5));
        $data['published_at'] = $data['status'] === 'published' ? now() : null;

        $post = $request->user()->posts()->create($data);

        return (new PostResource($post->load(['user', 'category'])))->response()->setStatusCode(201);
    }

    public function update(Request $request, Post $post)
    {
        Gate::authorize('update', $post);
        $data = $request->validate($this->rules('sometimes'));

        if (isset($data['status'])) {
            $data['published_at'] = $data['status'] === 'published' ? ($post->published_at ?? now()) : null;
        }
        $post->update($data);

        return new PostResource($post->load(['user', 'category']));
    }

    public function destroy(Post $post)
    {
        Gate::authorize('delete', $post);
        $post->delete();

        return response()->json(['message' => 'Post deleted.']);
    }

    private function rules(string $presence): array
    {
        return [
            'title' => [$presence, 'required', 'string', 'max:200'],
            'category_id' => [$presence, 'required', 'exists:categories,id'],
            'body' => [$presence, 'required', 'string'],
            'status' => [$presence, 'required', 'in:draft,published'],
        ];
    }
}
