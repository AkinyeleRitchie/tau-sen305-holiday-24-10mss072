<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class LikeController extends Controller
{
    public function toggle(Request $request, Post $post)
    {
        Gate::authorize('view', $post);
        $post->likes()->toggle($request->user()->id);

        if ($request->expectsJson()) {
            return response()->json([
                'liked' => $post->likes()->whereKey($request->user()->id)->exists(),
                'count' => $post->likes()->count(),
            ]);
        }

        return back();
    }
}
