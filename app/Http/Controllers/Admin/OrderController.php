<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Order;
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

class OrderController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:order-list', ['only' => ['index', 'getOrders']]);
        // $this->middleware('permission:plan-create', ['only' => ['create']]);
        // $this->middleware('permission:plan-edit', ['only' => ['getClient', 'updateClient']]);
        // $this->middleware('permission:plan-delete', ['only' => ['deleteClient']]);
    }


    public function index()
    {
        return view('admin.orders.index');
    }

    public function getOrders(Request $request)
    {
        if (!$request->ajax()) {
            return 'Sorry! this is a request without proper way.';
        }

        try {
            $list = Order::orderBy('id', 'desc')->get();
            return DataTables::of($list)
                ->editColumn('date', function ($list) {
                    return $list->created_at;
                })
                ->editColumn('duration', function ($list) {
                    return $list->plan->validation == 1 ? "Monthly" : "Yearly";
                })
                ->editColumn('plan', function ($list) {
                    return $list->plan->title;
                })
                ->editColumn('price', function ($list) {
                    return priceWithCurrency($list->amount, getCurrencySymbolByCode($list->currency));
                })
                ->editColumn('status', function ($list) {
                    return CommonFunction::getOrderStatus($list->payment_status);
                })
                ->addColumn('action', function ($list) {
                    // return "";

                    $ac = '<div class="dropdown">';
                    $ac .= '    <a href="javascript:;" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-toggle="dropdown"><i class="text-primary ti ti-dots-vertical"></i></a>';
                    $ac .= '    <ul class="dropdown-menu dropdown-menu-end m-0 p-0">';
                    $ac .= '        <span class="dropdown-item py-2 text-center">Details</span>';
                    $ac .= '        <div class="dropdown-divider m-0"></div>';
                    if($list->payment_status != 1){
                        $ac .= '        <li><button onClick="activeWithoutPayment(this)" data-id="'.$list->id.'" class="dropdown-item py-2 text-primary"><i class="fa-solid fa-circle-check pr-2"></i>Activate without payment</button></li>';
                    }
                    $ac .= '    </ul>';
                    $ac .= '</div>';
                    return $ac;
                })
                ->addIndexColumn()
                ->rawColumns(['status', 'action'])
                ->make(true);
        } catch (\Exception $e) {
            return Redirect::back();
        }
    }

    public function activeOrders(Request $request)
    {
        if (!$request->ajax()) {
            return 'Sorry! this is a request without proper way.';
        }

        $oldOrder = Order::find($request['order_id']);
        $oldOrder->payment_status = 1;
        if($oldOrder->save()){
            assignPlan($oldOrder->user_id, $oldOrder->plan_id);
            return response()->json(['success' => true, 'message' => 'This order is activated.'], 200);
        }else{
            response()->json(['error' => false, 'message' => 'This order is not activated'], 500);
        }
    }
}
