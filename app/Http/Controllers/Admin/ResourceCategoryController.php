<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ResourceCategory;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;
use Intervention\Image\Facades\Image;
use App\Libraries\CommonFunction;

class ResourceCategoryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:resource-category-list|resource-category-create|resource-category-edit|resource-category-delete', ['only' => ['index', 'getData']]);
        $this->middleware('permission:resource-category-create', ['only' => ['create', 'addSection']]);
        $this->middleware('permission:resource-category-edit', ['only' => ['edit', 'updateSection', 'updateData']]);
        $this->middleware('permission:resource-category-delete', ['only' => ['delete', 'deleteSection']]);
    }
    public function index()
    {
        $resourceCategories = ResourceCategory::all();
        return view('admin.res_categories.index', compact('resourceCategories'));
    }

    public function getData(Request $request)
    {
        if (!$request->ajax()) {
            return 'Sorry! this is a request without proper way.';
        }

        try {
            $list = ResourceCategory::all();

            return DataTables::of($list)

                ->editColumn('short_description', function ($list) {
                    return strlen(strip_tags($list->short_description)) > 50 
                        ? substr(strip_tags($list->short_description), 0, 50) . '...' 
                        : strip_tags($list->short_description);
                })

                ->addColumn('image', function ($list) {
                    return '<img src="'.asset($list->image).'" width="80">';
                })
                ->editColumn('status', function ($list) {
                    return CommonFunction::getStatus($list->status);
                })
                ->addColumn('action', function ($list) {
                    // return "";
                    if(auth()->user()->can('resource-category-edit') || auth()->user()->can('resource-category-delete')){
                        $ht = '<a href="javascript:;" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                        <i class="text-primary ti ti-dots-vertical"></i></a>
                        <ul class="dropdown-menu dropdown-menu-end m-0 p-0">
                            <li><a href="javascript:;" class="dropdown-item py-2 text-center">Options</a></li>
                            <div class="dropdown-divider m-0"></div>
                            <li>';
                        if(auth()->user()->can('resource-category-edit')){
                        $ht .= '<button class="dropdown-item btn py-2 text-primary" onclick="editResourceCategory(this)" data-id="'. $list->id.'"><i class="fas fa-pen pr-2"></i> Edit</button>';
                        }
                        if(auth()->user()->can('resource-category-delete')){
                        $ht .= '<button class="dropdown-item btn py-2 text-danger" onclick="deleteResourceCategory(this)" data-id="'.$list->id.'"><i class="fas fa-trash pr-2"></i> Delete</button>';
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
                ->rawColumns(['short_description','status', 'image', 'action'])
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
        ]);

        $resourceCategory = new ResourceCategory();

        $resourceCategory->name = $request->name;
        $resourceCategory->slug = Str::slug($request->name, '-');
        $resourceCategory->short_description = $request->short_description;
        $resourceCategory->status = $request->status;

        if ($request->res_image_baseImage != null) {
            $baseImage = $request->res_image_baseImage;
            $base64_str = substr($baseImage, strpos($baseImage, ",") + 1);
            $image = base64_decode($base64_str);
            $image_name = "rescategory-" . time() . ".png";
            $location = 'uploads/res_category/';
            if (!file_exists($location)) {
                mkdir($location);
            }
            Image::make($image)->save($location . $image_name);
            $resourceCategory->image = $location . $image_name;
        }

        if($resourceCategory->save()){
            return redirect()->back()->with('success', 'New Resource category create successful.');
        }else{
            return redirect()->back()->with('error', 'Resource Category create failed.');
        }
    }

    public function getResourceCategory(Request $request)
    {
        return ResourceCategory::find($request->id);
    }

    public function updateResourceCategory(Request $request)
    {
        if(Auth()->user()->role_id != 1){
            return redirect()->back()->with('error', 'No permission to update category.');
        }

        $this->validate($request, [
            'name' => 'required|max:500',
        ]);

        $resourceCategory = ResourceCategory::find($request->id);
        $resourceCategory->name = $request->name;
        $resourceCategory->slug = Str::slug($request->name, '-');
        $resourceCategory->short_description = $request->short_description;
        $resourceCategory->status = $request->status;

        if ($request->res_edit_image_baseImage != null) {
            if($resourceCategory->image != ""){
                @unlink($resourceCategory->image);
            }
            $baseImage = $request->res_edit_image_baseImage;
            $base64_str = substr($baseImage, strpos($baseImage, ",") + 1);
            $image = base64_decode($base64_str);
            $image_name = "rescategory-" . time() . ".png";
            $location = 'uploads/res_category/';
            if (!file_exists($location)) {
                mkdir($location);
            }
            Image::make($image)->save($location . $image_name);
            $resourceCategory->image = $location . $image_name;
        }

        if($resourceCategory->save()){
            return redirect()->back()->with('success', 'Update resource category successful.');
        }else{
            return redirect()->back()->with('error', 'Failed to update resource category.');
        }
    }

    public function deleteResourceCategory(Request $request)
    {
        $request->validate([
            'id' => 'required',
        ]);
        $resourceCategory = ResourceCategory::find($request->id);
        if($resourceCategory->delete()) {
            return response()->json(['success' => true, 'message' => 'Resource Category deleted successfully.']);
        } else {
            return response()->json(['success' => false, 'message' => 'Failed to delete blog category.'], 500);
        }

    }
}
