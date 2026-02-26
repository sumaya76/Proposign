<?php

namespace App\Http\Controllers\Frontend;

use App\Models\Blog;
use App\Models\Resource;
use Illuminate\Http\Request;
use App\Models\ResourceCategory;
use App\Http\Controllers\Controller;

class ResourceController extends Controller
{
    public function index(){
        $resourceCategories = ResourceCategory::where('status',1)->paginate(6);
        return view('frontend.resource.index',compact('resourceCategories'));
    }


    public function details($slug)
    {
        $resourceCategories = ResourceCategory::where('status',1)->latest()->take(3)->get();
        $resourceCategory = ResourceCategory::where('slug', $slug)->first();

        $resources = Resource::with('images')->where('category_id', $resourceCategory->id)->get();

        return view('frontend.resource.details', compact('resources', 'resourceCategories'));
    }

    // Fetch resource details via AJAX
    public function getResource($id)
    {
        $resource = Resource::with('images')->findOrFail($id);
        return response()->json($resource);
    }
}
