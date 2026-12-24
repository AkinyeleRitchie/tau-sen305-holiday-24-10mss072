<?php

namespace App\Http\Controllers;

use App\Http\Requests\CommentRequest;
use App\Models\Comment;
use App\Models\Post;
use Illuminate\Support\Facades\Gate;

class CommentController extends Controller
{
    public function store(CommentRequest $request, Post $post)
    {
        Gate::authorize('view', $post);
        $data = $request->validated();

        $request->user()->comments()->create($data + ['post_id' => $post->id]);

        return redirect()->route('posts.show', $post)->with('success', 'Comment added.');
    }

    public function destroy(Comment $comment)
    {
        Gate::authorize('delete', $comment);
        $comment->delete();

        return redirect()->route('posts.show', $comment->post)->with('success', 'Comment deleted.');
    }
}
