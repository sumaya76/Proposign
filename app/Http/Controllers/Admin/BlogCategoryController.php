<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BlogCategory;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;
use Intervention\Image\Facades\Image;
use App\Libraries\CommonFunction;

class BlogCategoryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:blog-category-list|blog-category-create|blog-category-edit|blog-category-delete', ['only' => ['index', 'getData']]);
        $this->middleware('permission:blog-category-create', ['only' => ['create', 'addSection']]);
        $this->middleware('permission:blog-category-edit', ['only' => ['edit', 'updateSection', 'updateData']]);
        $this->middleware('permission:blog-category-delete', ['only' => ['delete', 'deleteSection']]);
    }
    public function index()
    {
        $blogCategories = BlogCategory::all();
        return view('admin.blog_categories.index', compact('blogCategories'));
    }

    public function getData(Request $request)
    {
        if (!$request->ajax()) {
            return 'Sorry! this is a request without proper way.';
        }

        try {
            $list = BlogCategory::all();

            return DataTables::of($list)
                // ->addColumn('image', function ($list) {
                //     return '<img src="'.asset($list->image).'" width="80">';
                // })
                ->editColumn('status', function ($list) {
                    return CommonFunction::getStatus($list->status);
                })
                ->addColumn('action', function ($list) {
                    // return "";
                    if(auth()->user()->can('blog-category-edit') || auth()->user()->can('blog-category-delete')){
                        $ht = '<a href="javascript:;" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                        <i class="text-primary ti ti-dots-vertical"></i></a>
                        <ul class="dropdown-menu dropdown-menu-end m-0 p-0">
                            <li><a href="javascript:;" class="dropdown-item py-2 text-center">Options</a></li>
                            <div class="dropdown-divider m-0"></div>
                            <li>';
                        if(auth()->user()->can('blog-category-edit')){
                        $ht .= '<button class="dropdown-item btn py-2 text-primary" onclick="editBlogCategory(this)" data-id="'. $list->id.'"><i class="fas fa-pen pr-2"></i> Edit</button>';
                        }
                        if(auth()->user()->can('blog-category-delete')){
                        $ht .= '<button class="dropdown-item btn py-2 text-danger" onclick="deleteBlogCategory(this)" data-id="'.$list->id.'"><i class="fas fa-trash pr-2"></i> Delete</button>';
                        }
                        $ht .= '</li>
                            </ul>
                            </div>';
                        return $ht;
                    }else{
                        return '<i class="fas fa-lock pr-2 text-warning"></i>';
                    }
                })
                ->addIndexColumn()
                ->rawColumns(['status', 'action'])
                ->make(true);
        } catch (\Exception $e) {
            // Session::flash('error', CommonFunction::showErrorPublic($e->getMessage()) . '[UC-1001]');
            return Redirect::back();
        }

    }

    public function create(Request $request)
    {
        // dd($request->all());

        if(Auth()->user()->role_id != 1){
            return redirect()->back()->with('error', 'No permission to create blog.');
        }

        $this->validate($request, [
            'name' => 'required|max:500',
            // 'blogcat_image'    => 'required',
        ]);

        $blogCategory = new BlogCategory();

        $blogCategory->name = $request->name;
        $blogCategory->slug = Str::slug($request->name, '-');
        $blogCategory->status = $request->status;

        // if ($request->blogcat_image_baseImage != null) {
        //     $baseImage = $request->blogcat_image_baseImage;
        //     $base64_str = substr($baseImage, strpos($baseImage, ",") + 1);
        //     $image = base64_decode($base64_str);
        //     $image_name = "blog_category-" . time() . ".png";
        //     $location = 'uploads/blog_category/';
        //     if (!file_exists($location)) {
        //         mkdir($location);
        //     }
        //     Image::make($image)->save($location . $image_name);
        //     $blogCategory->image = $location . $image_name;
        // }

        if($blogCategory->save()){
            return redirect()->back()->with('success', 'New blog category create successful.');
        }else{
            return redirect()->back()->with('error', 'Blog Category create failed.');
        }
    }

    public function getBlogCategory(Request $request)
    {
        return BlogCategory::find($request->id);
    }

    public function updateBlogCategory(Request $request)
    {
        if(Auth()->user()->role_id != 1){
            return redirect()->back()->with('error', 'No permission to update category.');
        }

        $this->validate($request, [
            'name' => 'required|max:500',
        ]);

        $blogCategory = BlogCategory::find($request->id);
        $blogCategory->name = $request->name;
        $blogCategory->slug = Str::slug($request->name, '-');
        $blogCategory->status = $request->status;
        // if($request->description != "" && $request->description != null){
        //     $blogCategory->description = $request->description;
        // }

        // if ($request->blogcat_edit_image_baseImage != null) {
        //     if($blogCategory->image != ""){
        //         @unlink($blogCategory->image);
        //     }
        //     $baseImage = $request->blogcat_edit_image_baseImage;
        //     $base64_str = substr($baseImage, strpos($baseImage, ",") + 1);
        //     $image = base64_decode($base64_str);
        //     $image_name = "blog_category-" . time() . ".png";
        //     $location = 'uploads/blog_category/';
        //     if (!file_exists($location)) {
        //         mkdir($location);
        //     }
        //     Image::make($image)->save($location . $image_name);
        //     $blogCategory->image = $location . $image_name;
        // }

        if($blogCategory->save()){
            return redirect()->back()->with('success', 'Update blog category successful.');
        }else{
            return redirect()->back()->with('error', 'Failed to update blog category.');
        }
    }

    public function deleteBlogCategory(Request $request)
    {
        $request->validate([
            'id' => 'required',
        ]);
        $blogCategory = BlogCategory::find($request->id);
        // if($blogCategory->image != ""){
        //     @unlink($blogCategory->image);
        // }
        if($blogCategory->delete()) {
            return response()->json(['success' => true, 'message' => 'Blog Category deleted successfully.']);
        } else {
            return response()->json(['success' => false, 'message' => 'Failed to delete blog category.'], 500);
        }

    }
}
