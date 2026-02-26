<?php

namespace App\Http\Controllers\Frontend;

use App\Models\Work;
use App\Models\HomeWork;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class WorkController extends Controller
{
    public function index()
    {
        $works = Work::where('status',1)->get();
        return view('frontend.work.index_page',compact('works'));
    }
    public function details($slug)
    {
        $work = Work::where('slug', $slug)->first();
        return view('frontend.work.details',compact('work'));
    }
    public function homeDetails($slug)
    {
        $work = HomeWork::where('slug', $slug)->first();
        return view('frontend.work.home_details',compact('work'));
    }
}
