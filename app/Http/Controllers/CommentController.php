<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Post;

class CommentController extends Controller
{
    public function store(Request $request, Post $post){
        $request->validate([
            'name' => 'nullable|string',
            'email' => 'nullable|email',
            'content' => 'required'
        ]);

        $post->comments()->create($request->only('name', 'email', 'content'));

        return back();
    }
}
