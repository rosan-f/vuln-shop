<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Comment;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::with('user')->latest()->get();
        return view('posts.index', compact('posts'));
    }

    public function show($id)
    {
        $post = Post::with(['user', 'comments.user'])->findOrFail($id);
        return view('posts.show', compact('post'));
    }

    /**
     * Stored XSS - comment body is saved without any sanitization
     * and rendered with {!! !!} in the view.
     */
    public function comment(Request $request, $id)
    {
        $userId = session('user.id', 1);

        // No sanitization - stored XSS
        Comment::create([
            'post_id' => $id,
            'user_id' => $userId,
            'body' => $request->input('body'), // Raw input stored
        ]);

        return back()->with('success', 'Komentar berhasil ditambahkan!');
    }
}
