<?php

namespace App\Http\Controllers\Frontend;

use App\Models\Blog;
use App\Models\Comment;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CommentController extends Controller
{
    public function store(Request $request, $blogId)
    {
        $blog = Blog::findOrFail($blogId); // Must return a blog

        $comment = new Comment();
        $comment->blog_id = $blog->id; // Now it will be present
        $comment->name = $request->name;
        $comment->email = $request->email;
        $comment->message = $request->message;
        $comment->weblink = $request->weblink;
        $comment->user_id = auth()->id();
        $comment->save();
        return redirect()->route('blog.details', $blog->slug)->with('success', 'Comment added successfully!');
    }

}
