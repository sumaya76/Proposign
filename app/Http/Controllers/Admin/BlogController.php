<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogCategory;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;
use Intervention\Image\Facades\Image;
use App\Libraries\CommonFunction;

use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:blog-list|blog-create|blog-edit|blog-delete', ['only' => ['index', 'getData']]);
        $this->middleware('permission:blog-create', ['only' => ['create', 'addSection']]);
        $this->middleware('permission:blog-edit', ['only' => ['edit', 'updateSection', 'updateData']]);
        $this->middleware('permission:blog-delete', ['only' => ['delete', 'deleteSection']]);
    }

    public function index()
    {
        $blogs = Blog::all();
        $blogCategories = BlogCategory::where('status', 1)->get();
        return view('admin.blogs.index', compact('blogs','blogCategories'));
    }

    public function getData(Request $request)
    {
        if (!$request->ajax()) {
            return 'Sorry! this is a request without proper way.';
        }

        try {
            $list = Blog::all();

            return DataTables::of($list)
            ->editColumn('short_description', function ($list) {
                return strlen(strip_tags($list->short_description)) > 50 
                    ? substr(strip_tags($list->short_description), 0, 50) . '...' 
                    : strip_tags($list->short_description);
            })
            ->editColumn('description', function ($list) {
                return strlen(strip_tags($list->description)) > 50 
                    ? substr(strip_tags($list->description), 0, 50) . '...' 
                    : strip_tags($list->description);
            })
                ->addColumn('image', function ($list) {
                    return '<img src="'.asset($list->image).'" width="80">';
                })
                ->editColumn('status', function ($list) {
                    return CommonFunction::getStatus($list->status);
                })
                ->editColumn('is_success', function ($list) {
                    $status = $list->is_success == 1 ? 'success' : 'danger';
                    $label = $list->is_success == 1 ? 'Success' : 'Failed';
                
                    return "<span class='badge rounded-pill px-3 py-1 bg-$status bg-glow'>$label</span>";
                })
                ->addColumn('action', function ($list) {
                    // return "";
                    if(auth()->user()->can('blog-edit') || auth()->user()->can('blog-delete')){
                        $ht = '<a href="javascript:;" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                        <i class="text-primary ti ti-dots-vertical"></i></a>
                        <ul class="dropdown-menu dropdown-menu-end m-0 p-0">
                            <li><a href="javascript:;" class="dropdown-item py-2 text-center">Options</a></li>
                            <div class="dropdown-divider m-0"></div>
                            <li>';
                        if(auth()->user()->can('blog-edit')){
                        $ht .= '<button class="dropdown-item btn py-2 text-primary" onclick="editBlog(this)" data-id="'. $list->id.'"><i class="fas fa-pen pr-2"></i> Edit</button>';
                        }
                        if(auth()->user()->can('blog-delete')){
                        $ht .= '<button class="dropdown-item btn py-2 text-danger" onclick="deleteBlog(this)" data-id="'.$list->id.'"><i class="fas fa-trash pr-2"></i> Delete</button>';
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
                ->rawColumns(['short_description','description','status', 'image', 'is_success', 'action'])
                ->make(true);
        } catch (\Exception $e) {
            // Session::flash('error', CommonFunction::showErrorPublic($e->getMessage()) . '[UC-1001]');
            return Redirect::back();
        }

    }

    public function create(Request $request)
    {
        // dd($request->all());

        // if(Auth()->user()->role_id != 1){
        //     return redirect()->back()->with('error', 'No permission to create category.');
        // }

        $this->validate($request, [
            'title' => 'required|max:500',
            'blog_image'    => 'required',
            'video_url'    => 'nullable',
        ]);

        $blog = new Blog();
        $blog->title = $request->title;
        $blog->slug = Str::slug($request->title, '-');
        $blog->short_description = $request->short_description;
        $blog->description = $request->description;
        $blog->media_name = $request->media_name;
        $blog->category_id = $request->category_id;
        $blog->video_url = $request->video_url;
        $blog->status = $request->status;
        $blog->is_success = $request->is_success;
        $blog->user_id = auth()->user()->id;
        
        // if ($request->hasFile('video_url')) {
        //     $video = $request->file('video_url');
        //     $video_name = 'blog-' . time() . '.' . $video->getClientOriginalExtension();
        //     $video_path = public_path('uploads/blog');
        //     $video->move($video_path, $video_name);
        //     $path = 'uploads/blog/'.$video_name;
        //     $blog->video_url = $path;
        // }

        if ($request->blog_image_baseImage != null) {
            $baseImage = $request->blog_image_baseImage;
            $base64_str = substr($baseImage, strpos($baseImage, ",") + 1);
            $image = base64_decode($base64_str);
            $image_name = "blog-" . time() . ".png";
            $location = 'uploads/blog/';
            if (!file_exists($location)) {
                mkdir($location);
            }
            Image::make($image)->save($location . $image_name);
            $blog->image = $location . $image_name;
        }

        if ($request->details_image_baseImage != null) {
            $baseImage = $request->details_image_baseImage;
            $base64_str = substr($baseImage, strpos($baseImage, ",") + 1);
            $image = base64_decode($base64_str);
            $image_name = "detailsblog-" . time() . ".png";
            $location = 'uploads/blog/';
            if (!file_exists($location)) {
                mkdir($location);
            }
            Image::make($image)->save($location . $image_name);
            $blog->details_image = $location . $image_name;
        }

        if($blog->save()){
            return redirect()->back()->with('success', 'New blog create successful.');
        }else{
            return redirect()->back()->with('error', ' blog create failed.');
        }
    }

    public function getBlog(Request $request)
    {
        $blogCategories = BlogCategory::where('status', 1)->get();
        $blog = Blog::find($request->id);
        return response()->json(['blog' => $blog, 'blogCategories' => $blogCategories]);
    }

    public function updateBlog(Request $request)
    {
        if(Auth()->user()->role_id != 1){
            return redirect()->back()->with('error', 'No permission to update blog.');
        }

        $this->validate($request, [
            'title' => 'required|max:500',
        ]);

        $blog = Blog::find($request->id);
        $blog->title = $request->title;
        $blog->slug = Str::slug($request->title, '-');
        $blog->short_description = $request->short_description;
        $blog->description = $request->description;
        $blog->media_name = $request->media_name;
        $blog->category_id = $request->category_id;
        $blog->video_url = $request->video_url;
        $blog->status = $request->status;
        $blog->is_success = $request->is_success;
        $blog->user_id = auth()->user()->id;

        // if ($request->hasFile('video_url')) {
        //     if (!empty($blog->video_url) && file_exists(public_path($blog->video_url))) {
        //         @unlink(public_path($blog->video_url));
        //     }
        //     $video = $request->file('video_url');
        //     $video_name = 'blog-' . time() . '.' . $video->getClientOriginalExtension();
        //     $video_path = public_path('uploads/blog');
        //     $video->move($video_path, $video_name);
        //     $path = 'uploads/blog/'.$video_name;
        //     $blog->video_url = $path;
        // }

        if ($request->blog_edit_image_baseImage != null) {
            if($blog->image != ""){
                @unlink($blog->image);
            }
            $baseImage = $request->blog_edit_image_baseImage;
            $base64_str = substr($baseImage, strpos($baseImage, ",") + 1);
            $image = base64_decode($base64_str);
            $image_name = "blog-" . time() . ".png";
            $location = 'uploads/blog/';
            if (!file_exists($location)) {
                mkdir($location);
            }
            Image::make($image)->save($location . $image_name);
            $blog->image = $location . $image_name;
        }

        if ($request->details_edit_image_baseImage != null) {
            if($blog->details_image != ""){
                @unlink($blog->details_image);
            }
            $baseImage = $request->details_edit_image_baseImage;
            $base64_str = substr($baseImage, strpos($baseImage, ",") + 1);
            $image = base64_decode($base64_str);
            $image_name = "detailsblog-" . time() . ".png";
            $location = 'uploads/blog/';
            if (!file_exists($location)) {
                mkdir($location);
            }
            Image::make($image)->save($location . $image_name);
            $blog->details_image = $location . $image_name;
        }

        if($blog->save()){
            return redirect()->back()->with('success', 'Update blog successful.');
        }else{
            return redirect()->back()->with('error', 'Failed to update blog.');
        }
    }

    public function deleteBlog(Request $request)
    {
        $request->validate([
            'id' => 'required',
        ]);
        $blog = Blog::find($request->id);
        if($blog->image != ""){
            @unlink($blog->image);
        }
        if($blog->delete()) {
            return response()->json(['success' => true, 'message' => 'Blog deleted successfully.']);
        } else {
            return response()->json(['success' => false, 'message' => 'Failed to delete blog.'], 500);
        }

    }

    public function getAllBlogCategories()
    {
        $blogCategories = BlogCategory::all(); // Fetch all blog categories
        return response()->json($blogCategories); // Return as JSON
    }
}
