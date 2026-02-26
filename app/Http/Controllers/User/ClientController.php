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
use Illuminate\Support\Facades\Auth;
use App\Mail\ClientVerifyMail;
use App\Mail\ClientAddMail;
use Illuminate\Support\Facades\Mail;

class ClientController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:client-list|client-create|client-edit|client-delete', ['only' => ['index', 'getClients']]);
        $this->middleware('permission:client-create', ['only' => ['create']]);
        $this->middleware('permission:client-edit', ['only' => ['getClient', 'updateClient']]);
        $this->middleware('permission:client-delete', ['only' => ['deleteClient']]);
    }


    public function index()
    {
        return view('users.client.index');
    }

    public function getClients(Request $request)
    {
        if (!$request->ajax()) {
            return 'Sorry! this is a request without proper way.';
        }

        try {
            $list = Client::where('user_id', Auth()->user()->id)->where('status', 0)->with('userInfo')->get();
            return DataTables::of($list)
                ->editColumn('status', function ($list) {
                    return CommonFunction::getStatus($list->userInfo->status);
                })
                ->editColumn('enlisted', function ($list) {
                    return CommonFunction::getEnlistment($list->userInfo->email_verified_at);
                })
                ->editColumn('name', function ($list) {
                    return $list->userInfo->first_name . " " . $list->userInfo->last_name;
                })
                ->editColumn('email', function ($list) {
                    return $list->userInfo->email;
                })
                ->editColumn('phone', function ($list) {
                    return $list->userInfo->mobile_number;
                })
                ->addColumn('action', function ($list) {
                    // return "";

                    $ac = '<div class="dropdown">';
                    $ac .= '    <a href="javascript:;" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-toggle="dropdown"><i class="text-primary ti ti-dots-vertical"></i></a>';
                    $ac .= '    <ul class="dropdown-menu dropdown-menu-end m-0 p-0">';
                    $ac .= '        <span class="dropdown-item py-2 text-center">Details</span>';
                    $ac .= '        <div class="dropdown-divider m-0"></div>';
                    if (auth()->user()->can('client-edit')) {
                        $ac .= '        <li><a onClick="editClient(this)" data-id="' . $list->userInfo->id . '" class="dropdown-item py-2 text-primary"><i class="fas fa-pen pr-2"></i> Update</a></li>';
                    }

                    $ac .= '        <li><a onClick="reSendClient(this)" data-id="' . $list->userInfo->id . '" class="dropdown-item py-2 text-info"><i class="fa-solid fa-messages pr-2"></i> Re-Send Verification</a></li>';

                    if (auth()->user()->can('client-delete')) {
                        $ac .= '        <li><a onClick="deleteClient(this)" data-id="' . $list->id . '" class="dropdown-item py-2 text-danger"><i class="fas fa-trash pr-2"></i> Delete</a></li>';
                    }
                    $ac .= '    </ul>';
                    $ac .= '</div>';
                    return $ac;
                })
                ->addIndexColumn()
                ->rawColumns(['status', 'enlisted', 'name', 'action'])
                ->make(true);
        } catch (\Exception $e) {
            return Redirect::back();
        }
    }

    public function reSendVerification(Request $request)
    {
        if (!$request->ajax()) {
            return 'Sorry! this is a request without proper way.';
        }

        try {
            $verify = $this->verifyClient($request->id)->getData();
            // return response()->json($data, 200, $headers);
            if ($verify->status == 'success') {
                return response()->json(['success' => true, 'message' => 'Verification email successfully send to client'], 200);
            } else {
                return  response()->json(['error' => true, 'message' => 'Verification email field send to client'], 500);
            }
        } catch (\Exception $e) {
            return  response()->json(['error' => true, 'message' => 'Verification email field send to client'], 500);
        }
    }

    public function getUsers(Request $request)
    {
        if (!$request->ajax()) {
            return 'Sorry! this is a request without proper way.';
        }

        try {
            $user = User::where('role_id', 2)->where('uid', $request->id)->orWhere('email', $request->id)->where('status', 1)->first();
            if ($user) {
                return response()->json($user, 200);
            } else {
                return response()->json(['status' => 'error', 'message' => "Client is not found"], 404);
            }
        } catch (\Exception $e) {
            return Redirect::back();
        }
    }
    public function create(Request $request)
{
    if (!checkClintLimit()) {
        $user = Auth::user();
        $userPlan = $user->user_plans->where('status', 1)->first();
        $plan_clients = Client::where('user_id', $user->id)
            ->whereBetween('created_at', [$userPlan->created_at, $userPlan->end_at])
            ->get();

        return redirect()->back()->with('plan_error', 'Your client limit has been reached. Please upgrade your plan from ' 
            . $userPlan->plan->title 
            . ' (Client limit - ' . $userPlan->plan->max_client . '). Active Clients (' 
            . $plan_clients->where('status', 0)->count() 
            . ') Delete Clients (' . $plan_clients->where('status', 1)->count() . ')');
    }

    // Normalize email
    $email = strtolower(trim($request->email));

    // Validation
    $request->validate([
        'first_name'    => 'required',
        'last_name'     => 'required',
        'email'         => 'required|email',
        'mobile_number' => 'required|numeric',
        'status'        => 'required|numeric|in:0,1',
    ]);

    $oldUser = User::where('email', $email)->first();

    $client_user = null;
    $verify_message = '';
    $plan_message = '';

    if ($oldUser) {
        // Check if this user is already linked as your client
        $existingClient = Client::where('user_id', Auth::id())
            ->where('client_id', $oldUser->id)
            ->first();

        if ($existingClient) {
            return redirect()->back()->with('error', 'This email is already added as your client.');
        }

        // Update existing user if find_client is provided
        if (!empty($request->find_client)) {
            $oldUser->first_name = $request->first_name;
            $oldUser->last_name = $request->last_name;
            $oldUser->email = $email;
            $oldUser->mobile_number = $request->mobile_number;
            $oldUser->save();

            $verify = $this->addedClient(Auth::id(), $oldUser->id)->getData();
            $verify_message = ($verify->status == 'success') ? " and notification email sent" : 
                              " and notification email not sent";

            $client_user = $oldUser;
        } else {
            return redirect()->back()->with('error', 'Please input this client UID to update existing user.');
        }
    } else {
        // Create new user
        $newUser = new User();
        $newUser->first_name = $request->first_name;
        $newUser->last_name = $request->last_name;
        $newUser->uid = Str::random(10);
        $newUser->email = $email;
        $newUser->mobile_number = $request->mobile_number;
        $newUser->role_id = 2;
        $newUser->password = Hash::make($request->first_name . '@' . $request->mobile_number);
        $newUser->status = $request->status;
        $newUser->save();

        // Assign role
        DB::table('model_has_roles')->where('model_id', $newUser->id)->delete();
        $newUser->assignRole($newUser->role_id);

        // Verify and assign plan
        $verify = $this->verifyClient($newUser->id)->getData();
        $verify_message = ($verify->status == 'success') ? " and verify email sent" : 
                          " and verify email not sent";

        if (assignPlan($newUser->id, getSetting('default_plan')->value)) {
            $plan_message = " Set a plan";
        }

        $client_user = $newUser;
    }

    // Link client
    if ($client_user) {
        $newClient = new Client();
        $newClient->user_id = Auth::id();
        $newClient->client_id = $client_user->id;

        if ($newClient->save()) {
            return redirect()->back()->with('success', 'Create client,' . $plan_message . $verify_message);
        } else {
            return redirect()->back()->with('error', 'Failed to save client.');
        }
    }

    return redirect()->back()->with('error', 'Failed to save client.');
}

    public function verifyClient($user_id)
    {
        $user = User::find($user_id);

        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            Carbon::now()->addMinutes(60),
            ['id' => $user->id, 'hash' => sha1($user->getEmailForVerification())]
        );

        $data = [
            "subject" => "Client account verification",
            "app_name" => getSetting('app-name'),
            "verify_url" => $verificationUrl,
            "client" => $user,
        ];

        try {
            Mail::to($user->email)->send(new ClientVerifyMail($data));
            return response()->json([
                'status' => 'success',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to send verify email. ' . $e->getMessage(),
            ]);
        }
    }

    public function addedClient($send_by, $user_id)
    {
        $send_user = User::find($send_by);
        $user = User::find($user_id);

        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            Carbon::now()->addMinutes(60),
            ['id' => $user->id, 'hash' => sha1($user->getEmailForVerification())]
        );

        $data = [
            "subject" => "Client account verification",
            "app_name" => getSetting('app-name'),
            "verify_url" => $verificationUrl,
            "send_user" => $send_user,
            "client" => $user,
        ];

        try {
            Mail::to($user->email)->send(new ClientAddMail($data));
            return response()->json([
                'status' => 'success',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to send verify email. ' . $e->getMessage(),
            ]);
        }
    }

    public function getClient(Request $request)
    {
        return User::find($request->id);
    }

    public function updateClient(Request $request)
    {
        $request->validate([
            'first_name'    => 'required',
            'last_name'     => 'required',
            'email'         => 'required',
            'mobile_number' => 'required|numeric|digits:11',
            'status'       =>  'required|numeric|in:0,1',
        ]);

        $user = User::find($request->id);

        $user->first_name = $request->first_name;
        $user->last_name = $request->last_name;
        $user->email = $request->email;
        $user->mobile_number = $request->mobile_number;
        $user->role_id = 3;
        if ($request->password) {
            $request->validate([
                'password' => 'nullable|min:8|confirmed',
            ]);
            $user->password = Hash::make($request->password);
        }
        $user->status = $request->status;

        if ($user->save()) {
            return redirect()->back()->with('success', 'Update client successful.');
        } else {
            return redirect()->back()->with('error', 'Failed to update client.');
        }
    }

    public function deleteClient(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:clients,id',
        ]);
        DB::beginTransaction();
        try {
            $client = Client::find($request->id);

            $client->status = 1;
            $client->save();

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Client deleted successfully.']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => false, 'message' => 'Failed to delete client.'], 500);
        }
    }
}
