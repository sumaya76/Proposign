<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Organisation;
use Yajra\DataTables\Facades\DataTables;
use Intervention\Image\Facades\Image;
use App\Libraries\CommonFunction;

class OrganisationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:organisation-list|organisation-create|organisation-edit|organisation-delete', ['only' => ['index', 'getData']]);
        $this->middleware('permission:organisation-create', ['only' => ['create', 'addSection']]);
        $this->middleware('permission:organisation-edit', ['only' => ['edit', 'updateSection', 'updateData']]);
        $this->middleware('permission:organisation-delete', ['only' => ['delete', 'deleteSection']]);
    }
    public function index()
    {
        $organisations = Organisation::all();
        return view('admin.organisations.index', compact('organisations'));
    }

    public function getData(Request $request)
    {
        if (!$request->ajax()) {
            return 'Sorry! this is a request without proper way.';
        }

        try {
            $list = Organisation::all();

            return DataTables::of($list)
            
                ->addColumn('image', function ($list) {
                    return '<img src="'.asset($list->image).'" width="80">';
                })
                ->editColumn('status', function ($list) {
                    return CommonFunction::getStatus($list->status);
                })
                ->addColumn('action', function ($list) {
                    // return "";
                    if(auth()->user()->can('organisation-edit') || auth()->user()->can('organisation-delete')){
                        $ht = '<a href="javascript:;" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                        <i class="text-primary ti ti-dots-vertical"></i></a>
                        <ul class="dropdown-menu dropdown-menu-end m-0 p-0">
                            <li><a href="javascript:;" class="dropdown-item py-2 text-center">Options</a></li>
                            <div class="dropdown-divider m-0"></div>
                            <li>';
                        if(auth()->user()->can('organisation-edit')){
                        $ht .= '<button class="dropdown-item btn py-2 text-primary" onclick="editOrganisation(this)" data-id="'. $list->id.'"><i class="fas fa-pen pr-2"></i> Edit</button>';
                        }
                        if(auth()->user()->can('organisation-delete')){
                        $ht .= '<button class="dropdown-item btn py-2 text-danger" onclick="deleteOrganisation(this)" data-id="'.$list->id.'"><i class="fas fa-trash pr-2"></i> Delete</button>';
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
                ->rawColumns(['image','status', 'action'])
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
            return redirect()->back()->with('error', 'No permission to create Organisation.');
        }

        $this->validate($request, [
            'title' => 'nullable|max:500',
            'orga_image'    => 'required',
        ]);

        $organisation = new Organisation();

        $organisation->title = $request->title;
        $organisation->status = $request->status;

        if ($request->orga_image_baseImage != null) {
            $baseImage = $request->orga_image_baseImage;
            $base64_str = substr($baseImage, strpos($baseImage, ",") + 1);
            $image = base64_decode($base64_str);
            $image_name = "organisation-" . time() . ".png";
            $location = 'uploads/organisation/';
            if (!file_exists($location)) {
                mkdir($location);
            }
            Image::make($image)->save($location . $image_name);
            $organisation->image = $location . $image_name;
        }

        if($organisation->save()){
            return redirect()->back()->with('success', 'New blog category create successful.');
        }else{
            return redirect()->back()->with('error', 'Blog Category create failed.');
        }
    }

    public function getOrganisation(Request $request)
    {
        return Organisation::find($request->id);
    }

    public function updateOrganisation(Request $request)
    {
        if(Auth()->user()->role_id != 1){
            return redirect()->back()->with('error', 'No permission to update Organisation.');
        }

        $this->validate($request, [
            'title' => 'nullable|max:500',
        ]);

        $organisation = Organisation::find($request->id);
        $organisation->title = $request->title;
        $organisation->status = $request->status;

        if ($request->orga_edit_image_baseImage != null) {
            if($organisation->image != ""){
                @unlink($organisation->image);
            }
            $baseImage = $request->orga_edit_image_baseImage;
            $base64_str = substr($baseImage, strpos($baseImage, ",") + 1);
            $image = base64_decode($base64_str);
            $image_name = "organisation-" . time() . ".png";
            $location = 'uploads/organisation/';
            if (!file_exists($location)) {
                mkdir($location);
            }
            Image::make($image)->save($location . $image_name);
            $organisation->image = $location . $image_name;
        }

        if($organisation->save()){
            return redirect()->back()->with('success', 'Update Organisation successful.');
        }else{
            return redirect()->back()->with('error', 'Failed to update Organisation.');
        }
    }

    public function deleteOrganisation(Request $request)
    {
        $request->validate([
            'id' => 'required',
        ]);
        $organisation = Organisation::find($request->id);
        if($organisation->image != ""){
            @unlink($organisation->image);
        }
        if($organisation->delete()) {
            return response()->json(['success' => true, 'message' => 'Organisation deleted successfully.']);
        } else {
            return response()->json(['success' => false, 'message' => 'Failed to delete Organisation.'], 500);
        }

    }
}
