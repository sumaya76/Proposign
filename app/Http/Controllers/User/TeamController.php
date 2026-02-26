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
use App\Models\Team;

use App\Mail\ClientVerifyMail;
use App\Mail\ClientAddMail;
use Illuminate\Support\Facades\Mail;

class TeamController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:team-view|team-create|team-edit|team-delete', ['only' => ['index', 'getTeams']]);
        $this->middleware('permission:team-create', ['only' => ['create']]);
        $this->middleware('permission:team-edit', ['only' => ['getClient', 'updateClient']]);
        $this->middleware('permission:team-delete', ['only' => ['deleteClient']]);
    }


    public function index()
    {
        return view('users.team.index');
    }

    public function indexRequest()
    {
        return view('users.team.index');
    }

    public function getUsers(Request $request)
    {
        if (!$request->ajax()) {
            return 'Sorry! this is a request without proper way.';
        }

        try {
            $user = User::where('role_id', 2)->where('uid', $request->id)->orWhere('email', $request->id)->where('status', 1)->with('user_info')->first();
            if ($user) {
                return response()->json($user, 200);
            } else {
                return response()->json(['status' => 'error', 'message' => "User is not found"], 404);
            }
        } catch (\Exception $e) {
            return Redirect::back();
        }
    }

    public function getTeams(Request $request)
    {

        if (!$request->ajax()) {
            return 'Sorry! this is a request without proper way.';
        }

        try {
            $list = Team::where('user_id', Auth()->user()->id)->where('status', 0)->with('userInfo', 'teamUserInfo')->get();
            return DataTables::of($list)
                ->editColumn('name', function ($list) {
                    return optional($list->teamUserInfo)->full_name ?? '';
                })
                ->editColumn('email', function ($list) {
                    return $list->teamUserInfo->email;
                })
                ->editColumn('type', function ($list) {
                    return $list->type == 1 ? "Reviewer" : "Witness";
                })
                ->editColumn('team_user_status', function ($list) {
                    if ($list->team_user_status == 1) {
                        return '<button class="btn btn-sm btn-primary disabled">Send</button>';
                    } else if ($list->team_user_status == 2) {
                        return '<button class="btn btn-sm btn-secondary disabled">Received</button>';
                    } else if ($list->team_user_status == 3) {
                        return '<button class="btn btn-sm btn-success disabled">Approve</button>';
                    } else if ($list->team_user_status == 4) {
                        return '<button class="btn btn-sm btn-danger disabled">Decline</button>';
                    } else {
                        return '<button class="btn btn-sm btn-info disabled">Create</button>';
                    }
                })
                ->addColumn('action', function ($list) {
                    // return "";
                    if (auth()->user()->can('team-delete')) {
                        $ac = '<div class="dropdown">';
                        $ac .= '    <a href="javascript:;" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-toggle="dropdown"><i class="fa-solid fa-bars"></i></a>';
                        if (auth()->user()->can('team-delete')) {
                            $ac .= '    <ul class="dropdown-menu dropdown-menu-end m-0 p-0">';
                            $ac .= '        <span class="dropdown-item py-2 text-center">Details</span>';
                            $ac .= '        <div class="dropdown-divider m-0"></div>';
                            if (auth()->user()->can('team-edit')) {
                                $ac .= '        <li><button onClick="editTeam(this)" data-id="' . $list->id . '" class="dropdown-item py-2 text-primary"><i class="fas fa-pen pr-2"></i> Edit</button></li>';
                            }
                            // $ac .= '        <li><button onClick="reSendTeam(this)" data-id="'.$list->id.'" class="dropdown-item py-2 text-info"><i class="fa-solid fa-messages pr-2"></i> Re-Send Email</button></li>';
                            if (auth()->user()->can('team-delete')) {
                                $ac .= '        <li><button onClick="deleteTeam(this)" data-id="' . $list->id . '" class="dropdown-item py-2 text-danger"><i class="fas fa-trash pr-2"></i> Delete</button></li>';
                            }
                            $ac .= '    </ul>';
                        }
                        $ac .= '</div>';
                    } else {
                        $ac = '<i class="text-secondary fa-solid fa-lock"></i>';
                    }
                    return $ac;
                })
                ->addIndexColumn()
                ->rawColumns(['team_user_status', 'action'])
                ->make(true);
        } catch (\Exception $e) {
            return Redirect::back();
        }
    }

public function create(Request $request)
    {
    // Step 1: Validate Inputs
    $request->validate([
        'find_team' => 'required',
        'type'      => 'required',
    ]);

    // Step 2: Find User by UID or Email
    $user = User::where('uid', $request->find_team)
                ->orWhere('email', $request->find_team)
                ->first();

    // Step 3: If User Not Found
    if (!$user) {
        return back()->with('error', 'User does not exist.');
    }

    // Step 4: Prevent Duplicate Entry
    $alreadyExists = Team::where('type', $request->type)
        ->where('user_id', auth()->id())
        ->where('team_user_id', $user->id)
        ->exists();

    if ($alreadyExists) {
        return back()->with('error', 'This user is already added in this member type.');
    }

    // Step 5: Save Team Member
    Team::create([
        'type'         => $request->type,
        'user_id'       => auth()->id(),
        'team_user_id'  => $user->id,
        'status'        => 0,
    ]);

    return back()->with('success', 'Team member created successfully.');
}

    public function getTeam(Request $request)
    {
        return Team::with('userInfo', 'teamUserInfo')->find($request->id);
    }

    public function updateTeam(Request $request)
    {
        $request->validate([
            'find_team' => [
                'required',
                function ($attribute, $value, $fail) {
                    if (!\App\Models\User::where('uid', $value)->exists()) {
                        $fail('This user does not exist.');
                    }
                },
            ],
            'type' => 'required',
        ], [
            'find_team.required' => 'User uid is required',
            'type.required' => 'Member type is required',
        ]);

        try {
            $user = User::where('uid', $request->find_team)->first();

            $oldTeam = Team::find($request->id);
            $oldTeam->type = $request->type;
            $oldTeam->user_id = auth()->user()->id;
            $oldTeam->team_user_id = $user->id;
            $oldTeam->status = 0;
            if ($oldTeam->save()) {
                return redirect()->back()->with('success', 'Team member Update successfully.');
            } else {
                return redirect()->back()->with('error', 'Failed to Update team members.');
            }
        } catch (\Throwable $th) {
            //throw $th;
            return redirect()->back()->with('error', 'Failed to create team members. Something wrong !!');
        }
    }

    public function deleteTeam(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:teams,id',
        ]);
        try {
            $team = Team::find($request->id);
            $team->status = 1;
            if ($team->save()) {
                return response()->json(['success' => true, 'message' => 'Team member deleted successfully.']);
            }
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => false, 'message' => 'Failed to delete this member.'], 500);
        }
    }
}
