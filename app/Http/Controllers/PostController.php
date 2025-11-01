<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Comment;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        $allPost = Post::all();
        return view('postsfiles.index', compact('allPost'));
    }

    public function create()
    {
        return view('postsfiles.create');
    }

    public function store(Request $request)
    {
        $validateData = $request->validate([
            'title' => 'required|max:255',
            'about' => 'required|min:8',
        ]);

        Post::create($validateData);
        return redirect()->route('posts.index');
    }

    public function show(Post $post)
    {
        $post->load('comments');
        return view('postsfiles.show', compact('post'));
    }

    public function edit(Post $post)
    {
        return view('postsfiles.edit', compact('post'));
    }

    public function update(Request $request, Post $post)
    {
        $validateData = $request->validate([
            'title' => 'required|max:255',
            'about' => 'required|min:8',
        ]);
        
        $post->update([
            'title' => $request->title,
            'about' => $request->about,
        ]);

        return redirect()->route('posts.index');
    }

    // public function destroy(Post $post)
    // {
        // dd($validateData);
        // $posts = Post::find($post);
    // }
}
