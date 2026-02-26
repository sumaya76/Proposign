<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Plan;
use App\Models\PlanItem;
use App\Exports\UsersExport;
use App\Imports\UsersImport;
use App\Libraries\CommonFunction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Carbon;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Crypt;

use App\Mail\ClientVerifyMail;
use Illuminate\Support\Facades\Mail;

class PlanController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:plan-list|plan-create|plan-edit|plan-delete', ['only' => ['index', 'getClients']]);
        $this->middleware('permission:plan-create', ['only' => ['create']]);
        $this->middleware('permission:plan-edit', ['only' => ['getClient', 'updateClient']]);
        $this->middleware('permission:plan-delete', ['only' => ['deleteClient']]);
    }


    public function index()
    {
        return view('admin.plans.index');
    }

    public function getPlans(Request $request)
    {
        if (!$request->ajax()) {
            return 'Sorry! this is a request without proper way.';
        }

        try {
            $list = Plan::with('items')->orderBy('id', 'desc')->get();
            return DataTables::of($list)
                ->editColumn('title', function ($list) {
                    return $list->title;
                })
                ->editColumn('price', function ($list) {
                    return priceWithCurrency($list->price). ($list->validation == 1 ? ' (Monthly)' : ($list->validation == 2 ? ' (Yearly)' : ''));
                })
                ->editColumn('discount', function ($list) {
                    return $list->discount . '%';
                })
                ->editColumn('total', function ($list) {
                    $discountPrice = ($list->price / 100) * $list->discount;
                    return priceWithCurrency($list->price - $discountPrice). ($list->validation == 1 ? ' (Monthly)' : ($list->validation == 2 ? ' (Yearly)' : ''));
                })
                ->editColumn('status', function ($list) {
                    return CommonFunction::getStatus($list->status);
                })

                ->addColumn('action', function ($list) {
                    // return "";
                    return '<a href="javascript:;" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                    <i class="text-primary ti ti-dots-vertical"></i></a>
                    <ul class="dropdown-menu dropdown-menu-end m-0 p-0">
                        <span class="dropdown-item py-2 text-center">Details</span>
                        <div class="dropdown-divider m-0"></div>
                        <li><a onClick="editPlan(this)" data-id="'.$list->id.'" class="dropdown-item py-2 text-primary"><i class="fas fa-pen pr-2"></i> Update</a></li>
                        <li><a onClick="deletePlan(this)" data-id="'.$list->id.'" class="dropdown-item py-2 text-danger"><i class="fas fa-trash pr-2"></i> Delete</a></li>
                    </ul>
                    </div>';
                })
                ->addIndexColumn()
                ->rawColumns(['status', 'action'])
                ->make(true);
        } catch (\Exception $e) {
            return Redirect::back();
        }
    }

    public function create(Request $request)
    {
        $validate = [];
        $message = [];
        $validate['title'] = 'required';
        $message['title.required'] = 'Plan title is required';
        $validate['price'] = 'required|numeric';
        $message['price.required'] = 'Plan price is required';
        $message['price.numeric'] = 'Plan price must be a number';
        $validate['validation'] = 'required';
        $message['validation.required'] = 'Plan duration is required';
        $validate['max_client'] = 'required|numeric';
        $message['max_client.required'] = 'Plan client quantity is required';
        $message['max_client.numeric'] = 'Plan client quantity must be a number';
        $validate['max_proposal'] = 'required|numeric';
        $message['max_proposal.required'] = 'Plan proposal quantity is required';
        $message['max_proposal.numeric'] = 'Plan proposal quantity must be a number';
        $validate['max_template'] = 'required|numeric';
        $message['max_template.required'] = 'Plan template quantity is required';
        $message['max_template.numeric'] = 'Plan template quantity must be a number';
        if(isset($request->items)){
            $validate['items'] = 'required|array';
            foreach ($request->items as $k => $item) {
                $validate["items.$k"] = 'array';
                $message['items.required'] = 'Items is required';
                $validate["items.$k.title"] = 'required';
                $message["items.$k.title.required"] = 'Title field is required';
            }
        }

        $this->validate($request, $validate , $message);

        // return $request->all();
        $newPlan = new Plan();
        $newPlan->title = $request->title;
        $newPlan->price = $request->price;
        $newPlan->discount = $request->discount;
        $newPlan->validation = $request->validation;
        $newPlan->max_client = $request->max_client;
        $newPlan->max_proposal = $request->max_proposal;
        $newPlan->max_template = $request->max_template;
        $newPlan->description = $request->description;
        $newPlan->featured = $request->featured;
        $newPlan->status = $request->status;
        if($newPlan->save()){
            $planItemCount = is_array($request->items) ? count($request->items) : 0;
            $savePlanItem = 0;
            $failPlanItem = 0;
            if(isset($request->items)){
                foreach($request->items as $item){
                    $newPlanItem = new PlanItem();
                    $newPlanItem->plan_id = $newPlan->id;
                    $newPlanItem->title = $item['title'];
                    if($item['sub_title'] != null){
                        $newPlanItem->sub_title = $item['sub_title'];
                    }
                    $newPlanItem->status = $item['status'];
                    if($newPlanItem->save()){
                        $savePlanItem++;
                    }else{
                        $failPlanItem++;
                    }
                }
            }
            return redirect()->back()->with('success', 'Successfully save plan and plan items '.$planItemCount.' of '.$savePlanItem.' fail '.$failPlanItem);
        }else{
            return redirect()->back()->with('error', 'Plan save Failed');
        }

    }

    public function getPlan(Request $request)
    {
        return Plan::with('items')->find($request->id);
    }

    public function updatePlan(Request $request)
    {
        $validate = [];
        $message = [];
        $validate['id'] = 'required';
        $message['id.required'] = 'Please select a plan';
        $validate['title'] = 'required';
        $message['title.required'] = 'Plan title is required';
        $validate['price'] = 'required|numeric|min:0';
        $message['price.required'] = 'Plan price is required';
        $message['price.numeric'] = 'Plan price must be a number';
        $validate['validation'] = 'required';
        $message['validation.required'] = 'Plan duration is required';
        $validate['max_client'] = 'required|numeric';
        $message['max_client.required'] = 'Plan client quantity is required';
        $message['max_client.numeric'] = 'Plan client quantity must be a number';
        $validate['max_proposal'] = 'required|numeric';
        $message['max_proposal.required'] = 'Plan proposal quantity is required';
        $message['max_proposal.numeric'] = 'Plan proposal quantity must be a number';
        $validate['max_template'] = 'required|numeric';
        $message['max_template.required'] = 'Plan template quantity is required';
        $message['max_template.numeric'] = 'Plan template quantity must be a number';
        if(isset($request->items)){
            $validate['items'] = 'required|array';
            foreach ($request->items as $k => $item) {
                $validate["items.$k"] = 'array';
                $message['items.required'] = 'Items is required';
                $validate["items.$k.title"] = 'required';
                $message["items.$k.title.required"] = 'Title field is required';
            }
        }

        $this->validate($request, $validate , $message);

        // return $request->all();
        $oldPlan = Plan::with('items')->find($request->id);
        $oldPlan->title = $request->title;
        $oldPlan->price = $request->price;
        $oldPlan->discount = $request->discount;
        $oldPlan->validation = $request->validation;
        $oldPlan->max_client = $request->max_client;
        $oldPlan->max_proposal = $request->max_proposal;
        $oldPlan->max_template = $request->max_template;
        $oldPlan->description = $request->description;
        $oldPlan->featured = $request->featured;
        $oldPlan->status = $request->status;
        if($oldPlan->save()){
            $planItemCount = is_array($request->items) ? count($request->items) : 0;
            $savePlanItem = 0;
            $failPlanItem = 0;
            if(isset($request->items)){
                PlanItem::where('plan_id', $oldPlan->id)->delete();
                foreach($request->items as $item){
                    $newPlanItem = new PlanItem();
                    $newPlanItem->plan_id = $oldPlan->id;
                    $newPlanItem->title = $item['title'];
                    $newPlanItem->sub_title = $item['sub_title'] ?? null;
                    $newPlanItem->status = $item['status'];
                    if($newPlanItem->save()){
                        $savePlanItem++;
                    }else{
                        $failPlanItem++;
                    }
                }
            }
            return redirect()->back()->with('success', 'Successfully save plan and plan items '.$planItemCount.' of '.$savePlanItem.' fail '.$failPlanItem);
        }else{
            return redirect()->back()->with('error', 'Plan save Failed');
        }

    }

    public function deletePlan(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:plans',
        ]);

        try {
            $plan = Plan::find($request->id);
            PlanItem::where('plan_id', $plan->id)->delete();
            $plan->delete();
            return response()->json(['success' => true, 'message' => 'Plan and items deleted successfully.']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => false, 'message' => 'Failed to delete plan.'], 500);
        }

    }


}
