<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;
use App\Models\Post;


class CommentController extends Controller
{
    // public function create($id)
    // {

    //     $post = Post::find($id);
    //     return view('commentsfiles.create', compact('post'));
    // }
    public function store(Request $request, $id)
    {   
        
        $validateData = $request->validate([
            'commentator_name' => 'required',
            'comment' => 'required|min:8',
        ]);
        
        Comment::create([
            'post_id' => $id,
            'commentator_name' => $request->commentator_name,
            'comment' => $request->comment
        ]);
       
        return redirect()->route('posts.index');
    }
   
}
