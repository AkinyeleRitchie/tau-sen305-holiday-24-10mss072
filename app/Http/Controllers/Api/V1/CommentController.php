<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\CommentResource;
use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CommentController extends Controller
{
    public function index(Post $post)
    {
        Gate::forUser(auth('api')->user())->authorize('view', $post);

        return CommentResource::collection($post->comments()->with('user')->oldest()->paginate(20));
    }

    public function store(Request $request, Post $post)
    {
        Gate::authorize('view', $post);
        $data = $request->validate(['body' => ['required', 'string', 'max:2000']]);

        $comment = $request->user()->comments()->create($data + ['post_id' => $post->id]);

        return (new CommentResource($comment->load('user')))->response()->setStatusCode(201);
    }

    public function update(Request $request, Comment $comment)
    {
        Gate::authorize('update', $comment);
        $comment->update($request->validate(['body' => ['required', 'string', 'max:2000']]));

        return new CommentResource($comment->load('user'));
    }

    public function destroy(Comment $comment)
    {
        Gate::authorize('delete', $comment);
        $comment->delete();

        return response()->json(['message' => 'Comment deleted.']);
    }
}
