<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Client;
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
use Illuminate\Support\Str;
use App\Models\Plan;
use App\Models\PlanRequest;
use App\Models\Order;

use Srmklive\PayPal\Services\PayPal as PayPalClient;

use App\Mail\ClientVerifyMail;
use App\Mail\ClientAddMail;
use Illuminate\Support\Facades\Mail;

class BillingController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('users.billing.index');
    }

    public function getOrders(Request $request)
    {
        if (!$request->ajax()) {
            return 'Sorry! this is a request without proper way.';
        }

        try {
            $list = Order::where('user_id', Auth()->user()->id)->orderBy('id', 'desc')->get();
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
                        $ac .= '        <li><button onClick="rePayment(this)" data-id="'.$list->id.'" class="dropdown-item py-2 text-primary"><i class="fa-solid fa-file-invoice-dollar pr-2"></i> Re - payment</button></li>';
                    }
                    // }

                    // $ac .= '        <li><a onClick="reSendClient(this)" data-id="'.$list->userInfo->id.'" class="dropdown-item py-2 text-info"><i class="fa-solid fa-messages pr-2"></i> Re-Send Verification</a></li>';

                    // if(auth()->user()->can('client-delete')){
                    // $ac .= '        <li><a onClick="deleteClient(this)" data-id="'.$list->id.'" class="dropdown-item py-2 text-danger"><i class="fas fa-trash pr-2"></i> Delete</a></li>';
                    // }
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
}
