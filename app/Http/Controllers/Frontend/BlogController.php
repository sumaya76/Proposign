<?php

namespace App\Http\Controllers\Frontend;

use App\Models\Blog;
use App\Models\Page;
use App\Models\BlogCategory;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class BlogController extends Controller
{
    public function index($slug = null)
    {
        $blog_categories = BlogCategory::where('status', 1)->get();

        if ($slug) {
            $detail = BlogCategory::where('slug', $slug)->first();
            if (!$detail) {
                abort(404);
            }
            $blogs = Blog::with('user')->where('category_id', $detail->id)->where('status', 1)->paginate(4);
        } else {
            $blogs = Blog::with('user')->where('status', 1)->paginate(4);
        }


        return view('frontend.blog.index', compact('blogs', 'blog_categories'));
    }


    public function details($slug){
        $blog = Blog::with(['comments.user','category'])->where('slug', $slug)->first();
        $successStoies = Blog::where(['status' => 1,'is_success'=>1])->take(3)->get();

        return view('frontend.blog.details',compact('blog','successStoies'));
    }

    public function search(Request $request) {
        // Handle search query
        $search = $request->input('search');
        if ($search) {
            $searchResults = Blog::where('status', 1)
                ->where(function ($query) use ($search) {
                    $query->where('title', 'LIKE', "%{$search}%");
                })
                ->get();
        } else {
            $searchResults = collect();
        }

        return view('frontend.blog.search',compact('searchResults'));
    }
}
