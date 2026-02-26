<?php

namespace App\Http\Controllers\Admin;

use App\Models\Work;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Libraries\CommonFunction;
use App\Http\Controllers\Controller;
use Intervention\Image\Facades\Image;
use Yajra\DataTables\Facades\DataTables;

class WorkController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:work-list|work-create|work-edit|work-delete', ['only' => ['index', 'getData']]);
        $this->middleware('permission:work-create', ['only' => ['create', 'addSection']]);
        $this->middleware('permission:work-edit', ['only' => ['edit', 'updateSection', 'updateData']]);
        $this->middleware('permission:work-delete', ['only' => ['delete', 'deleteSection']]);
    }

    public function index()
    {
        $works = Work::all();
        return view('admin.works.index', compact('works'));
    }

    public function getData(Request $request)
    {
        if (!$request->ajax()) {
            return 'Sorry! this is a request without proper way.';
        }

        try {
            $list = Work::all();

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
                ->addColumn('action', function ($list) {
                    // return "";
                    if(auth()->user()->can('work-edit') || auth()->user()->can('work-delete')){
                        $ht = '<a href="javascript:;" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                        <i class="text-primary ti ti-dots-vertical"></i></a>
                        <ul class="dropdown-menu dropdown-menu-end m-0 p-0">
                            <li><a href="javascript:;" class="dropdown-item py-2 text-center">Options</a></li>
                            <div class="dropdown-divider m-0"></div>
                            <li>';
                        if(auth()->user()->can('work-edit')){
                        $ht .= '<button class="dropdown-item btn py-2 text-primary" onclick="editWork(this)" data-id="'. $list->id.'"><i class="fas fa-pen pr-2"></i> Edit</button>';
                        }
                        if(auth()->user()->can('work-delete')){
                        $ht .= '<button class="dropdown-item btn py-2 text-danger" onclick="deleteWork(this)" data-id="'.$list->id.'"><i class="fas fa-trash pr-2"></i> Delete</button>';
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
                ->rawColumns(['short_description','description', 'image', 'status', 'action'])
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
            return redirect()->back()->with('error', 'No permission to create category.');
        }

        $this->validate($request, [
            'title' => 'required|max:500',
            'work_image'    => 'required',
            'work_video'    => 'nullable',
        ]);

        $work = new Work();
        $work->title = $request->title;
        $work->slug = Str::slug($request->title, '-');
        $work->short_description = $request->short_description;
        $work->description = $request->description;
        $work->work_video = $request->work_video;
        $work->status = $request->status;

        // if ($request->hasFile('work_video')) {
        //     $video = $request->file('work_video');
        //     $video_name = 'work-' . time() . '.' . $video->getClientOriginalExtension();
        //     $video_path = public_path('uploads/work');
        //     $video->move($video_path, $video_name);
        //     $path = 'uploads/work/'.$video_name;
        //     $work->work_video = $path;
        // }

        if ($request->work_image_baseImage != null) {
            $baseImage = $request->work_image_baseImage;
            $base64_str = substr($baseImage, strpos($baseImage, ",") + 1);
            $image = base64_decode($base64_str);
            $image_name = "work-" . time() . ".png";
            $location = 'uploads/work/';
            if (!file_exists($location)) {
                mkdir($location);
            }
            Image::make($image)->save($location . $image_name);
            $work->image = $location . $image_name;
        }

        if ($request->details_image_baseImage != null) {
            $baseImage = $request->details_image_baseImage;
            $base64_str = substr($baseImage, strpos($baseImage, ",") + 1);
            $image = base64_decode($base64_str);
            $image_name = "detailswork-" . time() . ".png";
            $location = 'uploads/work/';
            if (!file_exists($location)) {
                mkdir($location);
            }
            Image::make($image)->save($location . $image_name);
            $work->details_image = $location . $image_name;
        }

        if($work->save()){
            return redirect()->back()->with('success', 'New work create successful.');
        }else{
            return redirect()->back()->with('error', ' work create failed.');
        }
    }

    public function getWork(Request $request)
    {
        return Work::find($request->id);
    }

    public function updateWork(Request $request)
    {
        if(Auth()->user()->role_id != 1){
            return redirect()->back()->with('error', 'No permission to update work.');
        }

        $this->validate($request, [
            'title' => 'required|max:500',
        ]);

        $work = Work::find($request->id);
        $work->title = $request->title;
        $work->slug = Str::slug($request->title, '-');
        $work->short_description = $request->short_description;
        $work->description = $request->description;
        $work->work_video = $request->work_video;
        $work->status = $request->status;

        // if ($request->hasFile('work_video')) {

        //     if (!empty($work->work_video) && file_exists(public_path($work->work_video))) {
        //         @unlink(public_path($work->work_video));
        //     }
        //     $video = $request->file('work_video');
        //     $video_name = 'work-' . time() . '.' . $video->getClientOriginalExtension();
        //     $video_path = public_path('uploads/work');
        //     $video->move($video_path, $video_name);
        //     $path = 'uploads/work/'.$video_name;
        //     $work->work_video = $path;
        // }

        if ($request->work_edit_image_baseImage != null) {
            if($work->image != ""){
                @unlink($work->image);
            }
            $baseImage = $request->work_edit_image_baseImage;
            $base64_str = substr($baseImage, strpos($baseImage, ",") + 1);
            $image = base64_decode($base64_str);
            $image_name = "work-" . time() . ".png";
            $location = 'uploads/work/';
            if (!file_exists($location)) {
                mkdir($location);
            }
            Image::make($image)->save($location . $image_name);
            $work->image = $location . $image_name;
        }
        if ($request->details_edit_image_baseImage != null) {
            if($work->details_image != ""){
                @unlink($work->details_image);
            }
            $baseImage = $request->details_edit_image_baseImage;
            $base64_str = substr($baseImage, strpos($baseImage, ",") + 1);
            $image = base64_decode($base64_str);
            $image_name = "detailswork-" . time() . ".png";
            $location = 'uploads/work/';
            if (!file_exists($location)) {
                mkdir($location);
            }
            Image::make($image)->save($location . $image_name);
            $work->details_image = $location . $image_name;
        }

        if($work->save()){
            return redirect()->back()->with('success', 'Update work successful.');
        }else{
            return redirect()->back()->with('error', 'Failed to update work.');
        }
    }

    public function deleteWork(Request $request)
    {
        $request->validate([
            'id' => 'required',
        ]);
        $work = Work::find($request->id);
        // if(!empty($work->work_video) && file_exists(public_path($work->work_video))){
        //     @unlink(public_path($work->work_video));
        // }
        if($work->image != ""){
            @unlink($work->image);
        }
        if($work->delete()) {
            return response()->json(['success' => true, 'message' => 'Work deleted successfully.']);
        } else {
            return response()->json(['success' => false, 'message' => 'Failed to delete work.'], 500);
        }

    }
}
