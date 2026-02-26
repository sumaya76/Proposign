<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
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

// Models
use App\Models\User;
use App\Models\RegistrationRequest;

use App\Mail\RegRequestMail;
use Illuminate\Support\Facades\Mail;

class RegistrationRequestController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:registration-request-view|registration-request-create|registration-request-edit|registration-request-delete', ['only' => ['index', 'getTeams']]);
        $this->middleware('permission:registration-request-create', ['only' => ['create']]);
        $this->middleware('permission:registration-request-edit', ['only' => ['getClient', 'updateClient']]);
        $this->middleware('permission:registration-request-delete', ['only' => ['deleteClient']]);
    }


    public function index()
    {
        return view('users.team.request.index');
    }

    public function getRequest(Request $request)
    {

        if (!$request->ajax()) {
            return 'Sorry! this is a request without proper way.';
        }

        try {
            $list = RegistrationRequest::where('user_id', Auth()->user()->id)->where('status', '!=', 3)->get();
            return DataTables::of($list)
                ->editColumn('date', function ($list) {
                    return $list->created_at;
                })
                ->editColumn('email', function ($list) {
                    return $list->email;
                })
                ->editColumn('status', function ($list) {
                    if ($list->status == 1) {
                        return '<button class="btn btn-sm btn-primary disabled">Received</button>';
                    } else if ($list->status == 2) {
                        return '<button class="btn btn-sm btn-success disabled">Registered</button>';
                    } else {
                        return '<button class="btn btn-sm btn-info disabled">Pending</button>';
                    }
                })
                ->addIndexColumn()
                ->rawColumns(['status'])
                ->make(true);
        } catch (\Exception $e) {
            return Redirect::back();
        }
    }

    public function create(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'email' => 'required|email|unique:users,email',
        ], [
            'email.required' => 'Email is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email is already registered.',
        ]);

        try {
            $oldRegRequest = RegistrationRequest::where('email', $request->email)->where('status', '!=', 3)->latest()->first();
            // dd($oldRegRequest);
            $oldRegRequest = RegistrationRequest::where('email', $request->email)
                ->where('status', '!=', 3)
                ->latest()
                ->first();

            if ($oldRegRequest) {

                // Check if the old request is older than 3 days
                if ($oldRegRequest->created_at->lt(Carbon::now()->subDays(3))) {

                    $oldRegRequest->update(['status' => 2]); // Mark as expired
                    return $this->sendRequestEmail($request);
                } else {

                    return redirect()->back()
                        ->with('error', 'Request already sent by another user. Please try again after some time.');
                }
            } else {

                return $this->sendRequestEmail($request);
            }
        } catch (\Throwable $th) {
            //throw $th;
            return redirect()->back()->with('error', 'Failed to create team members. Something wrong !!');
        }
    }

    protected function sendRequestEmail($request)
    {
        // dd($request->all());
        $registration = new RegistrationRequest();
        $registration->user_id = Auth()->user()->id;
        $registration->email = $request->email;
        $registration->phone = $request->phone ?? null;
        $registration->title = $request->title ?? null;
        $registration->message = $request->message ?? null;
        $registration->status = 0;

        // Optionally send an email
        // Mail::to('admin@example.com')->send(new RegistrationRequestNotification($registration));
        if ($registration->save()) {
            // try {
            $data = [
                "subject" => $registration->title ?? "User Registration Request in " . getSetting('app-name')->value,
                "message" => $registration->message ?? null,
                "app_name" => getSetting('app-name'),
                "user" => Auth()->user(),
                'email' => $request->email
            ];
            Mail::to($registration->email)->send(new RegRequestMail($data));
            return redirect()->back()->with('success', 'Registration request create and sent successfully.');
            // } catch (\Exception $e) {
            //     return redirect()->back()->with('error', 'Registration request create successfully, Failed to send email. ' . $e->getMessage());
            // }
        } else {
            return redirect()->back()->with('error', 'Unable to send registration request. Please try again later.');
        }
    }
}
