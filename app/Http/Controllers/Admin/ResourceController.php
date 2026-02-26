<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Resource;
use App\Models\Image as ImageModel;
use App\Models\ResourceCategory;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;
use Intervention\Image\Facades\Image;
use App\Libraries\CommonFunction;

class ResourceController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:resource-list|resource-create|resource-edit|resource-delete', ['only' => ['index', 'getData']]);
        $this->middleware('permission:resource-create', ['only' => ['create', 'addSection']]);
        $this->middleware('permission:resource-edit', ['only' => ['edit', 'updateSection', 'updateData']]);
        $this->middleware('permission:resource-delete', ['only' => ['delete', 'deleteSection']]);
    }

    public function index()
    {
        $resources = Resource::all();
        $resourceCategories = ResourceCategory::where('status', 1)->get();
        return view('admin.resources.index', compact('resources','resourceCategories'));
    }

    public function getData(Request $request)
    {
        if (!$request->ajax()) {
            return 'Sorry! this is a request without proper way.';
        }

        try {
            $list = Resource::all();

            return DataTables::of($list)
            ->editColumn('description', function ($list) {
                return strlen(strip_tags($list->description)) > 50 
                    ? substr(strip_tags($list->description), 0, 50) . '...' 
                    : strip_tags($list->description);
            })
                ->addColumn('details_image', function ($list) {
                    return '<img src="'.asset($list->details_image).'" width="80">';
                })
                ->editColumn('status', function ($list) {
                    return CommonFunction::getStatus($list->status);
                })
                ->addColumn('action', function ($list) {
                    // return "";
                    if(auth()->user()->can('resource-edit') || auth()->user()->can('resource-delete')){
                        $ht = '<a href="javascript:;" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                        <i class="text-primary ti ti-dots-vertical"></i></a>
                        <ul class="dropdown-menu dropdown-menu-end m-0 p-0">
                            <li><a href="javascript:;" class="dropdown-item py-2 text-center">Options</a></li>
                            <div class="dropdown-divider m-0"></div>
                            <li>';
                        if(auth()->user()->can('resource-edit')){
                        $ht .= '<button class="dropdown-item btn py-2 text-primary" onclick="editResource(this)" data-id="'. $list->id.'"><i class="fas fa-pen pr-2"></i> Edit</button>';
                        }
                        if(auth()->user()->can('resource-delete')){
                        $ht .= '<button class="dropdown-item btn py-2 text-danger" onclick="deleteResource(this)" data-id="'.$list->id.'"><i class="fas fa-trash pr-2"></i> Delete</button>';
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
                ->rawColumns(['short_description','description','status', 'details_image', 'action'])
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
            'details_image'    => 'nullable',
            'video_url'    => 'nullable',
        ]);

        $resource = new Resource();
        $resource->title = $request->title;
        $resource->slug = Str::slug($request->title, '-');
        // $resource->short_description = $request->short_description;
        $resource->description = $request->description;
        $resource->category_id = $request->category_id;
        $resource->video_url = $request->video_url;
        $resource->status = $request->status;
        // $resource->user_id = auth()->user()->id;
        
        // if ($request->hasFile('video_url')) {
        //     $video = $request->file('video_url');
        //     $video_name = 'resource-' . time() . '.' . $video->getClientOriginalExtension();
        //     $video_path = public_path('uploads/resource');
        //     $video->move($video_path, $video_name);
        //     $path = 'uploads/resource/'.$video_name;
        //     $resource->video_url = $path;
        // }

        // if ($request->resource_image_baseImage != null) {
        //     $baseImage = $request->resource_image_baseImage;
        //     $base64_str = substr($baseImage, strpos($baseImage, ",") + 1);
        //     $image = base64_decode($base64_str);
        //     $image_name = "resource-" . time() . ".png";
        //     $location = 'uploads/resource/';
        //     if (!file_exists($location)) {
        //         mkdir($location);
        //     }
        //     Image::make($image)->save($location . $image_name);
        //     $resource->image = $location . $image_name;
        // }

        if ($request->details_image_baseImage != null) {
            $baseImage = $request->details_image_baseImage;
            $base64_str = substr($baseImage, strpos($baseImage, ",") + 1);
            $image = base64_decode($base64_str);
            $image_name = "detailsresource-" . time() . ".png";
            $location = 'uploads/resource/';
            if (!file_exists($location)) {
                mkdir($location);
            }
            Image::make($image)->save($location . $image_name);
            $resource->details_image = $location . $image_name;
        }

        $resource->save();

        if ($files = $request->file('documents')) {
            foreach ($files as $file) {
                addImage($resource, $file); // Now $resource->id is set
            }
        }
        if($resource){
            return redirect()->back()->with('success', 'New resource create successful.');
        }else{
            return redirect()->back()->with('error', ' resource create failed.');
        }
    }

    public function getResource(Request $request)
    {
        $resourceCategories = ResourceCategory::where('status', 1)->get();
        $resource = Resource::find($request->id);
        $resourceDocuments = ImageModel::where('imageable_id', $resource->id)->get();
        return response()->json(['resource' => $resource, 'resourceCategories' => $resourceCategories, 'resourceDocuments' => $resourceDocuments]);
    }

    public function updateResource(Request $request)
    {
        if(Auth()->user()->role_id != 1){
            return redirect()->back()->with('error', 'No permission to update resource.');
        }
        $this->validate($request, [
            'title' => 'required|max:500',
        ]);
        $resource = Resource::find($request->id);
        $resource->title = $request->title;
        $resource->slug = Str::slug($request->title, '-');
        $resource->description = $request->description;
        $resource->category_id = $request->category_id;
        $resource->video_url = $request->video_url;
        $resource->status = $request->status;
        // $resource->user_id = auth()->user()->id;
        // if ($request->hasFile('video_url')) {
        //     if (!empty($resource->video_url) && file_exists(public_path($resource->video_url))) {
        //         @unlink(public_path($resource->video_url));
        //     }
        //     $video = $request->file('video_url');
        //     $video_name = 'resource-' . time() . '.' . $video->getClientOriginalExtension();
        //     $video_path = public_path('uploads/resource');
        //     $video->move($video_path, $video_name);
        //     $path = 'uploads/resource/'.$video_name;
        //     $resource->video_url = $path;
        // }

        if ($request->details_edit_image_baseImage != null) {
            if($resource->image != ""){
                @unlink($work->resource);
            }
            $baseImage = $request->details_edit_image_baseImage;
            $base64_str = substr($baseImage, strpos($baseImage, ",") + 1);
            $image = base64_decode($base64_str);
            $image_name = "detailsresource-" . time() . ".png";
            $location = 'uploads/resource/';
            if (!file_exists($location)) {
                mkdir($location);
            }
            Image::make($image)->save($location . $image_name);
            $resource->details_image = $location . $image_name;
        }
        $resource->save();


        if ($request->has('existing_documents')) {
            $existingDocIds = $request->existing_documents;
    
            // Delete unselected images
            ImageModel::where('imageable_id', $resource->id)
                ->where('imageable_type', get_class($resource))
                ->whereNotIn('id', $existingDocIds)
                ->each(function ($image) {
                    if (file_exists(public_path('/uploads/document/' . $image->path))) {
                        @unlink(public_path('/uploads/document/' . $image->path)); // Delete file
                    }
                    $image->delete(); // Remove DB record
                });
        } else {
            ImageModel::where('imageable_id', $resource->id)
                ->where('imageable_type', get_class($resource))
                ->each(function ($image) {
                    if (file_exists(public_path('/uploads/document/' . $image->path))) {
                        @unlink(public_path('/uploads/document/' . $image->path)); // Delete file
                    }
                    $image->delete(); // Remove DB record
                });
        }
        if ($files = $request->file('documents')) {
            foreach ($files as $file) {
                addImage($resource, $file);
            }
        }
        if($resource){
            return redirect()->back()->with('success', 'Update resource successful.');
        }else{
            return redirect()->back()->with('error', 'Failed to update resource.');
        }
    }

    public function deleteResource(Request $request)
    {
        $request->validate([
            'id' => 'required',
        ]);
        $resource = Resource::find($request->id);
        if($resource->details_image != ""){
            @unlink($resource->details_image);
        }
        if($resource->delete()) {
            return response()->json(['success' => true, 'message' => 'Resource deleted successfully.']);
        } else {
            return response()->json(['success' => false, 'message' => 'Failed to delete Resource.'], 500);
        }

    }

    public function getAllResourceCategories()
    {
        $resourceCategories = ResourceCategory::all(); // Fetch all resource categories
        return response()->json($resourceCategories); // Return as JSON
    }
}
