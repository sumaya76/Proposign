<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DemoRequest;
use Yajra\DataTables\Facades\DataTables;

class DemoRequestController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:demo-request-list|demo-request-delete', ['only' => ['index', 'getData']]);
        $this->middleware('permission:demo-request-delete', ['only' => ['delete', 'deleteSection']]);
    }
    public function index()
    {
        $demoRequests = DemoRequest::all();
        return view('admin.demo_request.index', compact('demoRequests'));
    }

    public function getData(Request $request)
    {
        if (!$request->ajax()) {
            return 'Sorry! this is a request without proper way.';
        }

        try {
            $list = DemoRequest::all();

            return DataTables::of($list)
                ->addColumn('action', function ($list) {
                    // return "";
                    if(auth()->user()->can('demo-request-delete')){
                        $ht = '<a href="javascript:;" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                        <i class="text-primary ti ti-dots-vertical"></i></a>
                        <ul class="dropdown-menu dropdown-menu-end m-0 p-0">
                            <li><a href="javascript:;" class="dropdown-item py-2 text-center">Options</a></li>
                            <div class="dropdown-divider m-0"></div>
                            <li>';
                        if(auth()->user()->can('demo-request-delete')){
                        $ht .= '<button class="dropdown-item btn py-2 text-danger" onclick="deleteDemoRequest(this)" data-id="'.$list->id.'"><i class="fas fa-trash pr-2"></i> Delete</button>';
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
                ->rawColumns(['action'])
                ->make(true);
        } catch (\Exception $e) {
            // Session::flash('error', CommonFunction::showErrorPublic($e->getMessage()) . '[UC-1001]');
            return Redirect::back();
        }

    }

    public function deleteDemoRequest(Request $request)
    {
        $request->validate([
            'id' => 'required',
        ]);
        $demoRequest = DemoRequest::find($request->id);
        if($demoRequest->delete()) {
            return response()->json(['success' => true, 'message' => 'demo request deleted successfully.']);
        } else {
            return response()->json(['success' => false, 'message' => 'Failed to delete demo request.'], 500);
        }

    }
}
