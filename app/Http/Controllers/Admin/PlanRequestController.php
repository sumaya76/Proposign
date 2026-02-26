<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PlanRequest;
use Yajra\DataTables\Facades\DataTables;

class PlanRequestController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:plan-request-list|plan-request-delete', ['only' => ['index', 'getData']]);
        $this->middleware('permission:plan-request-delete', ['only' => ['delete', 'deleteSection']]);
    }
    public function index()
    {
        $planRequests = PlanRequest::all();
        return view('admin.plan_requests.index', compact('planRequests'));
    }

    public function getData(Request $request)
    {
        if (!$request->ajax()) {
            return 'Sorry! this is a request without proper way.';
        }

        try {
            $list = PlanRequest::all();

            return DataTables::of($list)
                ->editColumn('message', function ($list) {
                    return strlen(strip_tags($list->message)) > 20 
                        ? substr(strip_tags($list->message), 0, 20) . '...' 
                        : strip_tags($list->message);
                })
                ->addColumn('action', function ($list) {
                    // return "";
                    if(auth()->user()->can('plan-request-delete')){
                        $ht = '<a href="javascript:;" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                        <i class="text-primary ti ti-dots-vertical"></i></a>
                        <ul class="dropdown-menu dropdown-menu-end m-0 p-0">
                            <li><a href="javascript:;" class="dropdown-item py-2 text-center">Options</a></li>
                            <div class="dropdown-divider m-0"></div>
                            <li>';
                        if(auth()->user()->can('plan-request-delete')){
                        $ht .= '<button class="dropdown-item btn py-2 text-danger" onclick="deletePlan(this)" data-id="'.$list->id.'"><i class="fas fa-trash pr-2"></i> Delete</button>';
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
                ->rawColumns(['message','action'])
                ->make(true);
        } catch (\Exception $e) {
            // Session::flash('error', CommonFunction::showErrorPublic($e->getMessage()) . '[UC-1001]');
            return Redirect::back();
        }

    }

    public function deletePlan(Request $request)
    {
        $request->validate([
            'id' => 'required',
        ]);
        $plan = PlanRequest::find($request->id);
        if($plan->delete()) {
            return response()->json(['success' => true, 'message' => 'Plan Request deleted successfully.']);
        } else {
            return response()->json(['success' => false, 'message' => 'Failed to delete Plan Request.'], 500);
        }

    }
}
