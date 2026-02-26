<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\User;
use App\Models\Client;
use App\Models\Category;
use App\Models\CategoryProposal;
use App\Models\Blog;

class TemplateController extends Controller
{
    public function index(){
        if(auth()->check()){
            $clients = Client::where('user_id', Auth()->user()->id)->with('userInfo')->get();
        }else{
            $clients = null;
        }
        $categories = Category::where('user_id', null)->where('is_public', 1)->where('is_active', 1)->with('category_proposals')->get();
        $blogs = Blog::with('user')->where('status', 1)->paginate(4);
        return view('frontend.template.index', compact('categories','blogs', 'clients'));
    }
}
