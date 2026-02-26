<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Client;
use App\Models\Proposal;
use App\Models\Category;
use App\Models\CategoryProposal;
use App\Models\ProposalSection;
use App\Models\SectionComment;
use App\Models\ProposalSignature;
use App\Models\ProposalTeam;
use App\Models\Team;
use App\Exports\UsersExport;
use App\Imports\UsersImport;
use App\Libraries\CommonFunction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Http;

use App\Http\Controllers\Common\CommonMailController;
use App\Enums\EmailType;

use App\Mail\ExampleMail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ProposalController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:proposal-list|proposal-create|proposal-edit|proposal-delete', ['only' => ['index', 'getData']]);
        $this->middleware('permission:proposal-show', ['only' => ['showProposal', 'loadData', 'getSection', 'getSignature']]);
        $this->middleware('permission:proposal-create', ['only' => ['create', 'addSection']]);
        $this->middleware('permission:proposal-edit', ['only' => ['edit', 'updateSection', 'updateData']]);
        $this->middleware('permission:proposal-delete', ['only' => ['delete', 'deleteSection']]);
    }

    public function index()
    {
        $clients = Client::where('user_id', Auth()->user()->id)->where('status', 0)->with('userInfo')->get();
        $getDataRoute = '';
        if (request()->routeIs('users.proposals.inbox')) {
            $getDataRoute = route('users.proposals.get', 'index');
        } else if (request()->routeIs('users.proposals.send')) {
            $getDataRoute = route('users.proposals.get', 'send');
        } else if (request()->routeIs('users.proposals.signed')) {
            $getDataRoute = route('users.proposals.get', 'signed');
        } else if (request()->routeIs('users.proposals.review')) {
            $getDataRoute = route('users.proposals.get', 'review');
        } else if (request()->routeIs('users.proposals.witness')) {
            $getDataRoute = route('users.proposals.get', 'witness');
        }
        return view('users.proposals.index', compact('clients', 'getDataRoute'));
    }
    // ---------------------------------------------------------------------------------------------------------------------    Data Get Start    -----!

    public function getData(Request $request)
    {
        if (!$request->ajax()) {
            return 'Sorry! this is a request without proper way.';
        }
        // return $request->type;
        try {
            switch ($request->type) {
                case 'index':
                    return $this->getIndexData($request);
                    break;
                case 'send':
                    return $this->getSendData($request);
                    break;
                case 'signed':
                    return $this->getSignedData($request);
                    break;
                case 'review':
                    return $this->getReviewData($request);
                    break;
                case 'witness':
                    return $this->getWitnessData($request);
                    break;
                default:
                    //code block
            }
        } catch (\Exception $e) {
            // Session::flash('error', CommonFunction::showErrorPublic($e->getMessage()) . '[UC-1001]');
            return Redirect::back();
        }
    }

    public function getIndexData(Request $request)
    {

        $list = Proposal::with('sections', 'adminSignature', 'clientSignature', 'client', 'creator')->where('client_id', Auth()->user()->id)->orderBy('id', 'desc')->where('status', '<', 3)->where('status', 1)->get();

        return DataTables::of($list)
            ->editColumn('status', function ($list) {
                return CommonFunction::getProposalStatus($list->status);
            })
            ->editColumn('client', function ($list) {
                if ($list->client) {
                    $firstName = $list->client->first_name ?? '';
                    $lastName = $list->client->last_name ?? '';
                    return trim($firstName . ' ' . $lastName);
                }
                return ''; // No client
            })
            ->addColumn('date', function ($list) {
                return $list->created_at ? $list->created_at->format('d M Y') : '';
            })

            ->addColumn('action', function ($list) {
                $btnHtml = '<div class="btn-group" role="group" aria-label="Basic example">';
                $btnHtml .= '   <a href="' . route('users.proposal.show', $list->slug) . '" class="btn btn-sm btn-primary text-light delete-record"><i class="fas fa-eye"></i></a>';
                if ($list->status == 0) {
                    $btnHtml .= '   <button onClick="deleteProposal(this)" data-id="' . $list->id . '" class="btn btn-sm btn-danger text-light"><i class="fas fa-trash"></i></button>';
                }
                $btnHtml .= '</div>';
                return $btnHtml;
            })
            ->addIndexColumn()
            ->rawColumns(['status', 'date', 'image', 'action'])
            ->make(true);
    }

    public function getSendData(Request $request)
    {
        if (!isset($request->status)) {
            $list = Proposal::with('sections', 'adminSignature', 'clientSignature', 'client', 'creator')->where('user_id', Auth()->user()->id)->where('status', '<', 2)->orderBy('id', 'desc')->get();
        } else {
            $list = Proposal::with('sections', 'adminSignature', 'clientSignature', 'client', 'creator')->where('user_id', Auth()->user()->id)->where('status', $request->status)->orderBy('id', 'desc')->get();
        }
        return DataTables::of($list)
            ->editColumn('status', function ($list) {
                return CommonFunction::getProposalStatus($list->status);
            })
            ->editColumn('client', function ($list) {
                if ($list->client) {
                    $firstName = $list->client->first_name ?? '';
                    $lastName = $list->client->last_name ?? '';
                    return trim($firstName . ' ' . $lastName);
                }
                return ''; // No client
            })
            ->addColumn('date', function ($list) {
                return $list->created_at ? $list->created_at->format('d M Y') : '';
            })

            ->addColumn('action', function ($list) {
                $btnHtml = '<div class="btn-group" role="group" aria-label="Basic example">';
                $btnHtml .= '   <a href="' . route('users.proposal.show', $list->slug) . '" class="btn btn-sm btn-primary text-light delete-record"><i class="fas fa-eye"></i></a>';
                if ($list->status == 0) {
                    $btnHtml .= '   <button onClick="deleteProposal(this)" data-id="' . $list->id . '" class="btn btn-sm btn-danger text-light"><i class="fas fa-trash"></i></button>';
                }
                $btnHtml .= '</div>';
                return $btnHtml;
            })
            ->addIndexColumn()
            ->rawColumns(['status', 'date', 'image', 'action'])
            ->make(true);
    }

    public function getSignedData(Request $request)
    {
        // dd(isset($request->status));
        if (!isset($request->status)) {
            $list = Proposal::with('sections', 'adminSignature', 'clientSignature', 'client', 'creator', 'signatures')
                ->whereHas('signatures', function ($q) {
                    $q->where('user_id', Auth()->user()->id);
                    $q->where('status', 1);
                })
                ->orderBy('id', 'desc')
                ->get();
        } else {
            $list = Proposal::with('sections', 'adminSignature', 'clientSignature', 'client', 'creator')->where('user_id', Auth()->user()->id)->where('status', $request->status)->orderBy('id', 'desc')->get();
        }
        return DataTables::of($list)
            ->editColumn('status', function ($list) {
                return CommonFunction::getProposalStatus($list->status);
            })
            ->editColumn('client', function ($list) {
                if ($list->client) {
                    $firstName = $list->client->first_name ?? '';
                    $lastName = $list->client->last_name ?? '';
                    return trim($firstName . ' ' . $lastName);
                }
                return ''; // No client
            })
            ->addColumn('date', function ($list) {
                return $list->created_at ? $list->created_at->format('d M Y') : '';
            })

            ->addColumn('action', function ($list) {
                $btnHtml = '<div class="btn-group" role="group" aria-label="Basic example">';
                $btnHtml .= '   <a href="' . route('users.proposal.show', $list->slug) . '" class="btn btn-sm btn-primary text-light delete-record"><i class="fas fa-eye"></i></a>';
                if ($list->status == 0) {
                    $btnHtml .= '   <button onClick="deleteProposal(this)" data-id="' . $list->id . '" class="btn btn-sm btn-danger text-light"><i class="fas fa-trash"></i></button>';
                }
                $btnHtml .= '</div>';
                return $btnHtml;
            })
            ->addIndexColumn()
            ->rawColumns(['status', 'date', 'image', 'action'])
            ->make(true);
    }

    public function getReviewData(Request $request)
    {
        $list = Proposal::with('sections', 'adminSignature', 'clientSignature', 'client', 'creator', 'reviewerTeam')->whereHas('reviewerTeam', function ($query) {
            $query->where('user_id', Auth()->user()->id);
        })->where('status', '<', 3)->orderBy('id', 'desc')->get();
        // dd($list);
        return DataTables::of($list)
            ->editColumn('status', function ($list) {
                return CommonFunction::getProposalStatus($list->status);
            })
            ->editColumn('client', function ($list) {
                if ($list->client) {
                    $firstName = $list->client->first_name ?? '';
                    $lastName = $list->client->last_name ?? '';
                    return trim($firstName . ' ' . $lastName);
                }
                return ''; // No client
            })
            ->addColumn('date', function ($list) {
                return $list->created_at ? $list->created_at->format('d M Y') : '';
            })

            ->addColumn('action', function ($list) {
                $btnHtml = '<div class="btn-group" role="group" aria-label="Basic example">';
                $btnHtml .= '   <a href="' . route('users.proposal.show', $list->slug) . '" class="btn btn-sm btn-primary text-light delete-record"><i class="fas fa-eye"></i></a>';
                if ($list->status == 0) {
                    $btnHtml .= '   <button onClick="deleteProposal(this)" data-id="' . $list->id . '" class="btn btn-sm btn-danger text-light"><i class="fas fa-trash"></i></button>';
                }
                $btnHtml .= '</div>';
                return $btnHtml;
            })
            ->addIndexColumn()
            ->rawColumns(['status', 'date', 'image', 'action'])
            ->make(true);
    }

    public function getWitnessData(Request $request)
    {
        $list = Proposal::with('sections', 'adminSignature', 'clientSignature', 'client', 'creator', 'witnessTeam')->whereHas('witnessTeam', function ($query) {
            $query->where('user_id', Auth()->user()->id);
        })->where('status', '<', 3)->orderBy('id', 'desc')->get();
        // dd($list);
        return DataTables::of($list)
            ->editColumn('status', function ($list) {
                return CommonFunction::getProposalStatus($list->status);
            })
            ->editColumn('client', function ($list) {
                if ($list->client) {
                    $firstName = $list->client->first_name ?? '';
                    $lastName = $list->client->last_name ?? '';
                    return trim($firstName . ' ' . $lastName);
                }
                return ''; // No client
            })
            ->addColumn('date', function ($list) {
                return $list->created_at ? $list->created_at->format('d M Y') : '';
            })

            ->addColumn('action', function ($list) {
                $btnHtml = '<div class="btn-group" role="group" aria-label="Basic example">';
                $btnHtml .= '   <a href="' . route('users.proposal.show', $list->slug) . '" class="btn btn-sm btn-primary text-light delete-record"><i class="fas fa-eye"></i></a>';
                if ($list->status == 0) {
                    $btnHtml .= '   <button onClick="deleteProposal(this)" data-id="' . $list->id . '" class="btn btn-sm btn-danger text-light"><i class="fas fa-trash"></i></button>';
                }
                $btnHtml .= '</div>';
                return $btnHtml;
            })
            ->addIndexColumn()
            ->rawColumns(['status', 'date', 'image', 'action'])
            ->make(true);
    }

    // ---------------------------------------------------------------------------------------------------------------------    Data Get End    -----!
    // =============|
    // ---------------------------------------------------------------------------------------------------------------------    Reviewer Start    -----!

    public function reviewerGetData(Request $request)
    {
        // dd($request->all());
        if (!$request->ajax()) {
            return 'Sorry! this is a request without proper way.';
        }
        return ProposalTeam::where('type', 1)->where('proposal_id', $request->pro_id)->where('status', 0)->with('userInfo')->get();
    }

    public function reviewerAddData(Request $request)
    {
        // Validate basic input
        // $validator = Validator::make($request->all(), [
        //     'proposal_id' => 'required|exists:proposals,id',
        //     'member' => 'required|exists:users,id',
        // ], [
        //     'proposal_id.required' => 'Please select a proposal',
        //     'proposal_id.exists' => 'The selected proposal does not exist',
        //     'member.required' => 'Please select a member',
        //     'member.exists' => 'The selected user does not exist',
        // ]);

        // if ($validator->fails()) {
        //     return response()->json([
        //         'success' => false,
        //         'errors' => $validator->errors()
        //     ], 422);
        // }

        // Verify user is active
        $user = User::where('id', $request->member)
            ->where('status', 1)
            ->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'This user is not active'
            ], 422);
        }

        // Check team membership
        $teamMember = Team::where('type', 1)
            ->where('user_id', auth()->id())
            ->where('team_user_id', $request->member)
            ->where('status', 0)
            ->first();

        if (!$teamMember) {
            return response()->json([
                'success' => false,
                'message' => 'This user is not in your team'
            ], 422);
        }

        // Validate team member status
        if (in_array($teamMember->team_user_status, [1, 2])) {
            return response()->json([
                'success' => false,
                'message' => 'This user has not approved your team request yet'
            ], 422);
        }

        if ($teamMember->team_user_status == 4) {
            return response()->json([
                'success' => false,
                'message' => 'This user has declined your team request'
            ], 422);
        }

        // Check for duplicate reviewer
        $existingReviewer = ProposalTeam::where('type', 1)
            ->where('proposal_id', $request->proposal_id)
            ->where('user_id', $request->member)
            ->where('status', 0)
            ->exists();

        if ($existingReviewer) {
            return response()->json([
                'success' => false,
                'message' => 'This member has already been added as a reviewer'
            ], 422);
        }

        // Create new proposal team member
        $proposalTeam = ProposalTeam::create([
            'type' => 1,
            'proposal_id' => $request->proposal_id,
            'user_id' => $request->member,
        ]);

        // Send notification email
        $commonMail = new CommonMailController();
        $sendEmail = $commonMail->commonEmailSend(EmailType::ADD_REVIEWER, $proposalTeam);
        $emailResponse = $sendEmail->getData();

        // Return response based on email status
        if ($emailResponse->status === 'success') {
            return response()->json([
                'success' => true,
                'message' => 'Reviewer added successfully. ' . $emailResponse->message,
            ], 201);
        }

        return response()->json([
            'success' => true,
            'message' => 'Reviewer added successfully, but email notification failed: ' . $emailResponse->message,
        ], 201);
    }

    public function reviewerDeleteData(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'team_id' => 'required',
        ], [
            "team_id.required" => "Please select a member",
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $deleteMember = ProposalTeam::find($request->team_id);

        if ($deleteMember) {
            $deleteMember->status = 1;
            if ($deleteMember->save()) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'Successfully delete member',
                ]);
            } else {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Member deleted failed'
                ]);
            }
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'This member is not found'
            ]);
        }
    }

    public function addSectionComment(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'section_id' => 'required',
            'comment' => 'required',
        ], [
            "section_id.required" => "Please select a section",
            "comment.required" => "Please enter some comments",
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $commonMail = new CommonMailController();

        $sectionComment = new SectionComment();
        $sectionComment->section_id = $request->section_id;
        $sectionComment->user_id = Auth()->user()->id;
        $sectionComment->comment = $request->comment;
        if ($sectionComment->save()) {
            $allComments = SectionComment::where('section_id', $request->section_id)->with('user')->get();

            $sendEmail = $commonMail->commonEmailSend(EmailType::REVIEW, $sectionComment);
            $responseData = $sendEmail->getData();
            if ($responseData->status == 'success') {
                return response()->json([
                    'status' => 'success',
                    'message' => 'Successfully add this comment, ' . $responseData->message,
                    'comments' => $allComments,
                ]);
            } else {
                return response()->json([
                    'status' => 'success',
                    'message' => 'Successfully add this comment, but email failed: ' . $responseData->message,
                    'comments' => $allComments,
                ]);
            }
        } else {
            $allComments = SectionComment::where('section_id', $request->section_id)->with('user')->get();
            return response()->json([
                'status' => 'error',
                'message' => 'Comment adding failed',
                'comments' => $allComments,
            ]);
        }
    }

    public function updateSectionComment(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'comment_id' => 'required',
            'status' => 'required',
        ], [
            "comment_id.required" => "Please select a comment",
            "status.required" => "Status is required",
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $commonMail = new CommonMailController();

        $commentUpdate = SectionComment::find($request->comment_id);
        $commentUpdate->status = $request->status;
        if ($commentUpdate->save()) {
            $allComments = SectionComment::where('section_id', $request->section_id)->with('user')->get();

            $sendEmail = $commonMail->commonEmailSend(EmailType::RESPONSE_REVIEW, $commentUpdate);
            $responseData = $sendEmail->getData();
            if ($responseData->status == 'success') {
                return response()->json([
                    'status' => 'success',
                    'message' => 'Successfully update this comment, ' . $responseData->message,
                    'comments' => $allComments,
                ]);
            } else {
                return response()->json([
                    'status' => 'success',
                    'message' => 'Successfully update this comment, but email failed: ' . $responseData->message,
                    'comments' => $allComments,
                ]);
            }
            // return response()->json([
            //     'status' => 'success',
            //     'message' => 'Successfully update this comment',
            //     'comments' => $allComments,
            // ]);
        } else {
            $allComments = SectionComment::where('section_id', $request->section_id)->with('user')->get();
            return response()->json([
                'status' => 'error',
                'message' => 'Comment update failed',
                'comments' => $allComments,
            ]);
        }
    }

    // ---------------------------------------------------------------------------------------------------------------------    Reviewer End    -----!
    // =============|
    // ---------------------------------------------------------------------------------------------------------------------    Witness Start    -----!

    public function witnessGetData(Request $request)
    {
        if (!$request->ajax()) {
            return 'Sorry! this is a request without proper way.';
        }
        return ProposalTeam::where('type', 2)->where('proposal_id', $request->pro_id)->where('status', 0)->with('userInfo')->get();
    }

    public function witnessAddData(Request $request)
    {
        // dd($request->all());
        $validator = Validator::make($request->all(), [
            'proposal_id' => 'required',
            'member' => [
                'required',
                function ($attribute, $value, $fail) {
                    if (!\App\Models\User::where('id', $value)->where('status', 1)->exists()) {
                        $fail('This user does not exist.');
                    } else {
                        if (!Team::where('type', 2)->where('user_id', Auth()->user()->id)->where('team_user_id', $value)->where('status', 0)->exists()) {
                            $fail('This user does not exist your team.');
                        } else {
                            $member = Team::where('type', 2)->where('user_id', Auth()->user()->id)->where('team_user_id', $value)->where('status', 0)->first();
                            if ($member->team_user_status == 1 || $member->team_user_status == 2) {
                                $fail('This user exist your team, But he has not approved your request.');
                            } else if ($member->team_user_status == 4) {
                                $fail('This user exist your team, But he declined your request.');
                            }
                        }
                    }
                },
            ],
        ], [
            "proposal_id.required" => "Please go to a proposal",
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $duplicate = ProposalTeam::where('type', 2)->where('proposal_id', $request->proposal_id)->where('user_id', $request->member)->where('status', 0)->first();
        $commonMail = new CommonMailController();

        if (!$duplicate) {
            $proposalTeam = new ProposalTeam();
            $proposalTeam->type = 2;
            $proposalTeam->proposal_id = $request->proposal_id;
            $proposalTeam->user_id = $request->member;
            if ($proposalTeam->save()) {
                ProposalSignature::create([
                    'proposal_id' => $proposalTeam->proposal_id,
                    'user_id' => $proposalTeam->user_id,
                    'type' => 2,
                ]);
                $sendEmail = $commonMail->commonEmailSend(EmailType::ADD_WITNESS, $proposalTeam->signature);
                $responseData = $sendEmail->getData();
                if ($responseData->status == 'success') {
                    return response()->json([
                        'status' => 'success',
                        'message' => 'Successfully added member: ' . $responseData->message,
                    ]);
                } else {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Member added, but email failed: ' . $responseData->message,
                    ]);
                }
            } else {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Member adding failed'
                ]);
            }
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'You already add this member'
            ]);
        }
    }

    public function witnessDeleteData(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'team_id' => 'required',
        ], [
            "team_id.required" => "Please select a member",
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $deleteMember = ProposalTeam::find($request->team_id);

        if ($deleteMember) {
            $deleteMember->status = 1;
            if ($deleteMember->save()) {
                ProposalSignature::where('proposal_id', $deleteMember->proposal_id)->where('user_id', $deleteMember->user_id)->where('type', 2)->delete();
                return response()->json([
                    'status' => 'success',
                    'message' => 'Successfully delete member',
                ]);
            } else {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Member deleted failed'
                ]);
            }
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'This member is not found'
            ]);
        }
    }

    // ---------------------------------------------------------------------------------------------------------------------    Witness End    -----!

    public function create(Request $request)
    {
        // dd($request->all());
        if (checkProposalLimit()) {
            $this->validate($request, [
                // 'client_id' => 'required',
                'title' => 'required|max:500',
            ], [
                // "client_id.required" => "The client field is required",
                "title.required" => "The title field is required",
            ]);

            if ($request->client_id == null) {
                $request->client_id = (int) getSetting('demo_client')->value;
            }

            $slagCheck = Proposal::where('slug', Str::slug($request->title, '-'))->first();
            $randomNum = rand(100000, 999999);

            $newProposal = new Proposal();

            $creator = Auth()->user();
            $newProposal->user_id = $creator->id;
            $newProposal->client_id = $request->client_id;
            $newProposal->title = $request->title;
            $newProposal->slug = $slagCheck ? Str::slug($request->title . ' ' . $randomNum, '-') : Str::slug($request->title, '-');

            if ($newProposal->save()) {
                $newProposal->signatures()->create([
                    'user_id' => $newProposal->user_id,
                    'type' => 1,
                ]);
                $newProposal->signatures()->create([
                    'user_id' => $newProposal->client_id,
                    'type' => 1,
                ]);
                if ($request->proposal_ai_check == 'ai-proposal-create') {
                    return redirect()->route('users.proposal.show', ['slug' => $newProposal->slug, 'check' => 'ai-proposal-page']);
                } elseif ($request->proposal_ai_check == 'ai-proposal-create-pdf') {
                    return redirect()->route('users.proposal.show', ['slug' => $newProposal->slug, 'check' => 'ai-proposal-page-pdf']);
                } else {
                    return redirect()->route('users.proposal.show', ['slug' => $newProposal->slug]);
                }
            } else {
                return redirect()->back()->with('error', 'Failed to save proposal.');
            }
        } else {
            $user = auth()->user();
            $userPlan = $user->user_plans->where('status', 1)->first();
            $plan_proposals  = Proposal::where('user_id', auth()->user()->id)->whereBetween('created_at', [$userPlan->created_at, $userPlan->end_at])->get();
            return redirect()->back()->with('plan_error', 'Your proposal limit has been reached, Please upgrade your plan from ' . $userPlan->plan->title . ' (Proposal limit - ' . $userPlan->plan->max_proposal . '). Active Proposals (' . $plan_proposals->where('status', '<', 3)->count() . ') Delete Proposals (' . $plan_proposals->where('status', 3)->count() . ')');
        }
    }

    public function changeClient(Request $request)
    {
        // dd($request->all());
        $this->validate($request, [
            'client_id' => 'required',
        ], [
            "client_id.required" => "The client field is required",
        ]);

        $oldProposal = Proposal::find($request->proposal_id);
        $oldClient = $oldProposal->client_id;
        $oldProposal->client_id = $request->client_id;
        if ($oldProposal->save()) {
            $oldProposal->signatures()->where('user_id', $oldClient)->update([
                'user_id' => $oldProposal->client_id,
                'type' => 1,
            ]);
            return redirect()->route('users.proposal.show', ['slug' => $oldProposal->slug]);
        } else {
            return redirect()->back()->with('error', 'Failed to save proposal.');
        }
    }

    public function showProposal(Request $request)
    {
        $proposal = Proposal::where('slug', $request->slug)->with('sections', 'adminSignature', 'clientSignature', 'client', 'creator', 'reviewerTeam', 'witnessTeam')->first();
        // dd($proposal);
        $control = $proposal->user_id == Auth()->user()->id ? true : false;
        // dd($control);
        $categories = Category::where('user_id', Auth()->user()->id)->where('is_active', 1)->get();
        $addedCategories = CategoryProposal::where('proposal_id', $proposal->id)->with('proposal', 'category')->get();
        $slugs = ["inbox", "send", "review", "witness"];
        if (in_array(basename(url()->previous()), $slugs)) {
            $request->session()->put('proposal_back_url', url()->previous());
        }
$teams = Team::where('user_id', Auth()->user()->id)->where('status', 0)->where('team_user_status', 3)->with('userInfo', 'teamUserInfo')->get();
        $locked = false;
        // $clientSignature = $proposal->signatures->where("user_id", "!=", Auth()->user()->id)->first();
        $signatureCheck = DB::table('proposal_signatures')->where('proposal_id', $proposal->id)->where('user_id', $proposal->client_id)->first();
        // dd($signatureCheck);
        if ($signatureCheck->status == 1) {
            $locked = true;
            $control = false;
        }
        // return compact('locked', 'proposal', 'control', 'categories', 'addedCategories', 'teams');
        return view('users.proposals.add', compact('locked', 'proposal', 'control', 'categories', 'addedCategories', 'teams'));
    }

    public function loadData(Request $request)
    {
        $proposal = Proposal::where('slug', $request->slug)->with('sections', 'adminSignature', 'clientSignature', 'signatures', 'client', 'creator', 'reviewerTeam', 'witnessTeam')->first();
        $proposal->is_reviewer = collect($proposal->reviewerTeam)->contains('user_id', auth()->user()->id);
        return $proposal;
    }

    public function getSection(Request $request)
    {
        $section = ProposalSection::where('id', $request->id)->with('proposal', 'sectionComments')->first();
        return $section;
    }

    public function addSection(Request $request)
    {
        if (Auth()->user()->role_id == 3) {
            return response()->json([
                'status' => 'error',
                'message' => 'No permission to create section.'
            ]);
        }

        $this->validate($request, [
            'title' => 'required|max:500',
            'description' => 'required',
            'status' => 'required',
        ]);

        $oldSection = ProposalSection::where('id', $request->section_id)->with('proposal')->first();
        $slagCheck = ProposalSection::where('slug', Str::slug($request->title, '-'))->first();
        $randomNum = rand(100000, 999999);

        $newSection = new ProposalSection();
        $newSection->proposal_id = $oldSection ? $oldSection->proposal_id : $request->proposal_id;
        $newSection->type = 1;
        $newSection->title = $request->title;
        $newSection->sub_title = $request->sub_title;
        $newSection->slug = $slagCheck ? Str::slug($request->title . ' ' . $randomNum, '-') : Str::slug($request->title, '-');
        $newSection->description = $request->description;
        $newSection->sort = $oldSection ? ($oldSection->sort + 1) : 1;
        $newSection->status = $request->status;
        // return $newSection;

        if ($newSection->save()) {
            return response()->json([
                'status' => 'success',
                'message' => 'New section add successfully',
                'data' => $newSection
            ]);
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'New section add failed'
            ]);
        }
    }

    public function updateSection(Request $request)
    {
        $this->validate($request, [
            'title' => 'required|max:500',
            'description' => 'required',
            'status' => 'required',
        ]);
        $slagCheck = ProposalSection::where('slug', Str::slug($request->title, '-'))->first();
        $randomNum = rand(100000, 999999);

        $updateSection =  ProposalSection::find($request->section_id);
        $updateSection->title = $request->title;
        $updateSection->sub_title = $request->sub_title;
        $updateSection->slug = $slagCheck ? Str::slug($request->title . ' ' . $randomNum, '-') : Str::slug($request->title, '-');
        $updateSection->description = $request->description;
        $updateSection->status = $request->status;

        if ($updateSection->save()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Section Update successfully',
                'data' => $updateSection
            ]);
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'Section Update failed'
            ]);
        }
    }

    public function updateData(Request $request)
    {
        // return $request->all();
        $proposal = Proposal::find($request->id);
        if ($request->title != null) {
            $proposal->title = $request->title;
        }
        if ($request->cover != null) {
            @unlink($proposal->cover);
            $baseImage      = $request->cover;
            $base64_str     = substr($baseImage, strpos($baseImage, ",") + 1);
            $image          = base64_decode($base64_str);
            $image_name     = "cover-" . time() . ".png";
            $location       = 'uploads/proposal/';
            if (!file_exists($location)) {
                mkdir('uploads/proposal/');
            }
            Image::make($image)->save($location . $image_name);
            $proposal->cover = $location . $image_name;
        }
        if ($request->logo != null) {
            @unlink($proposal->logo);
            $baseImage      = $request->logo;
            $base64_str     = substr($baseImage, strpos($baseImage, ",") + 1);
            $image          = base64_decode($base64_str);
            $image_name     = "logo-" . time() . ".png";
            $location       = 'uploads/proposal/';
            if (!file_exists($location)) {
                mkdir('uploads/proposal/');
            }
            Image::make($image)->save($location . $image_name);
            $proposal->logo = $location . $image_name;
        }
        if ($proposal->save()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Proposal updated successfully',
                'data' => $proposal
            ]);
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'Proposal updated failed'
            ]);
        }
    }

    public function deleteData(Request $request)
    {
        $proposal =  Proposal::where('id', $request->id)->with('sections', 'adminSignature', 'clientSignature')->first();
        if ($proposal) {
            if ($proposal->client_signature == null) {
                // return $proposal;
                $sec_total = 0;
                $sec_delete = 0;
                $sec_delete_failed = 0;
                foreach ($proposal->sections as $section) {
                    $sec_total++;
                    $section->status = 0;
                    if ($section->save()) {
                        $sec_delete++;
                    } else {
                        $sec_delete_failed++;
                    }
                }
                // @unlink($proposal->cover);
                // @unlink($proposal->logo);
                $proposal->status = 3;
                if ($proposal->save()) {
                    return response()->json([
                        'status' => 'success',
                        'message' => 'Delete proposal with sections (' . $sec_total . ' of ' . $sec_delete . ' failed ' . $sec_delete_failed . ') successfully',
                    ]);
                } else {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Delete proposal failed'
                    ]);
                }
            } else {
                return response()->json([
                    'status' => 'info',
                    'message' => 'This proposal is not deleted',
                ]);
            }
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'Proposal is not found',
            ]);
        }
    }

    public function getSignature(Request $request)
    {
        // return $request->all();
        $proposalSignature =  ProposalSignature::where('id', $request->signature_id)->where('type', $request->data_type)->first();

        if ($proposalSignature) {
            return response()->json($proposalSignature, 200);
        } else {
            return response()->json([
                'message' => 'Signature not found'
            ], 404);
        }
    }

    public function saveSignature(Request $request)
    {
        // return $request->all();
        $proposalSignature = ProposalSignature::find($request->signature_id);
        $commonMail = new CommonMailController();

        if ($proposalSignature) {
            if ($request->sig_type == 1) {
                $this->validate($request, [
                    'title' => 'required|max:500',
                ]);
                if ($request->title != null) {
                    $proposalSignature->title = $request->title;
                    $proposalSignature->status = 1;
                }
            } else if ($request->sig_type == 2) {
                $this->validate($request, [
                    'upload_image' => 'required',
                ]);
                @unlink($proposalSignature->image);
                if ($request->upload_image != null) {
                    $baseImage      = $request->upload_image;
                    $base64_str = substr($baseImage, strpos($baseImage, ",") + 1);
                    $image      = base64_decode($base64_str);
                    $image_name   = $request->proposal_id . "-" . time() . ".png";
                    $location   = 'uploads/signatures/';
                    if (!file_exists($location)) {
                        mkdir('uploads/signatures/');
                    }
                    // $resizedImage = Image::make($image)->resize(300, 300);
                    Image::make($image)->save($location . $image_name);
                    $proposalSignature->image = $location . $image_name;
                    $proposalSignature->status = 1;
                }
            } else if ($request->sig_type == 3) {
                $this->validate($request, [
                    'drow_image' => 'required',
                ]);
                @unlink($proposalSignature->image);
                if ($request->drow_image != null) {
                    $baseImage      = $request->drow_image;
                    $base64_str = substr($baseImage, strpos($baseImage, ",") + 1);
                    $image      = base64_decode($base64_str);
                    $image_name   = $request->proposal_id . "-" . time() . ".png";
                    $location   = 'uploads/signatures/';
                    if (!file_exists($location)) {
                        mkdir('uploads/signatures/');
                    }
                    // $resizedImage = Image::make($image)->resize(300, 300);
                    Image::make($image)->save($location . $image_name);
                    $proposalSignature->image = $location . $image_name;
                    $proposalSignature->status = 1;
                }
            } else {
                $proposalSignature->title = null;
                $proposalSignature->image = null;
                $proposalSignature->status = 0;
            }

            if ($proposalSignature->save()) {
                if ($proposalSignature->type == 2) {
                    $sendEmail = $commonMail->commonEmailSend(EmailType::WITNESS_SIGNATURE, $proposalSignature);
                } else {
                    $sendEmail = $commonMail->commonEmailSend(EmailType::CLIENT_SIGNATURE, $proposalSignature);
                    $proposal = Proposal::find($proposalSignature->proposal_id);
                    $proposal->status = 2;
                    $proposal->save();
                }
                $responseData = $sendEmail->getData();
                if ($responseData->status == 'success') {
                    return response()->json([
                        'status' => 'success',
                        'message' => 'Proposal signature updated successfully, ' . $responseData->message,
                        'data' => $proposalSignature,
                    ]);
                } else {
                    return response()->json([
                        'status' => 'success',
                        'message' => 'Proposal signature updated successfully, but email failed: ' . $responseData->message,
                        'data' => $proposalSignature,
                    ]);
                }
            } else {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Proposal signature updated failed'
                ]);
            }
        } else {
            $newSignature = new ProposalSignature();
            $newSignature->proposal_id = $request->proposal_id;
            $newSignature->type = $request->user_type;
            if ($request->sig_type == 1) {
                $this->validate($request, [
                    'title' => 'required|max:500',
                ]);
                if ($request->title != null) {
                    $newSignature->title = $request->title;
                }
            } else if ($request->sig_type == 2) {
                $this->validate($request, [
                    'upload_image' => 'required',
                ]);
                if ($request->upload_image != null) {
                    $baseImage      = $request->upload_image;
                    $base64_str = substr($baseImage, strpos($baseImage, ",") + 1);
                    $image      = base64_decode($base64_str);
                    $image_name   = $request->proposal_id . "-" . time() . ".png";
                    $location   = 'uploads/signatures/';
                    if (!file_exists($location)) {
                        mkdir('uploads/signatures/');
                    }
                    // $resizedImage = Image::make($image)->resize(300, 300);
                    Image::make($image)->save($location . $image_name);
                    $newSignature->image = $location . $image_name;
                }
            } else if ($request->sig_type == 3) {
                $this->validate($request, [
                    'drow_image' => 'required',
                ]);
                if ($request->drow_image != null) {
                    $baseImage      = $request->drow_image;
                    $base64_str = substr($baseImage, strpos($baseImage, ",") + 1);
                    $image      = base64_decode($base64_str);
                    $image_name   = $request->proposal_id . "-" . time() . ".png";
                    $location   = 'uploads/signatures/';
                    if (!file_exists($location)) {
                        mkdir('uploads/signatures/');
                    }
                    // $resizedImage = Image::make($image)->resize(300, 300);
                    Image::make($image)->save($location . $image_name);
                    $newSignature->image = $location . $image_name;
                }
            }

            if ($newSignature->save()) {
                if ($newSignature->type == 2) {
                    $proposal = Proposal::find($newSignature->proposal_id);
                    $proposal->status = 2;
                    $proposal->save();
                    $sendEmail = $commonMail->commonEmailSend(EmailType::WITNESS_SIGNATURE, $newSignature);
                } else {
                    $sendEmail = $commonMail->commonEmailSend(EmailType::CLIENT_SIGNATURE, $newSignature);
                }
                $responseData = $sendEmail->getData();
                if ($responseData->status == 'success') {
                    return response()->json([
                        'status' => 'success',
                        'message' => 'Proposal signature add successfully, ' . $responseData->message,
                        'data' => $newSignature,
                    ]);
                } else {
                    return response()->json([
                        'status' => 'success',
                        'message' => 'Proposal signature add successfully, but email failed: ' . $responseData->message,
                        'data' => $newSignature,
                    ]);
                }
            } else {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Proposal signature add failed'
                ]);
            }
        }
    }


    // 1. UPDATED PROPOSAL CONTROLLER (integrate with existing verification)
    public function sendProposal(Request $request)
    {
        $proposal = Proposal::with('client')->find($request->id);

        // Validate proposal
        if (!$proposal) {
            return response()->json([
                'status' => 'error',
                'message' => 'Proposal not found.'
            ], 404);
        }

        // Validate client
        if (!$proposal->client) {
            return response()->json([
                'status' => 'error',
                'message' => 'Client not found for this proposal. Please assign a client before sending.'
            ], 422);
        }

        $proposal->status = 1;

        if ($proposal->save()) {
            $isClientVerified = !is_null(optional($proposal->client)->email_verified_at);

            // Generate and store token for the client
            $accessToken = $this->generateAndStoreClientToken($proposal->client);

            $data = [
                "subject" => $proposal->title,
                "app_name" => getSetting('app-name'),
                "proposal" => $proposal,
                "client" => $proposal->client,
                "is_verified" => $isClientVerified,
            ];

            // Add token to existing route
            $data['proposal_url'] = route('proposal.access', [
                'slug' => $proposal->slug,
                'token' => $accessToken
            ]);

            $message = 'Proposal email sent successfully to verified client.';

            // Use your existing ExampleMail class
            Mail::to(optional($proposal->client)->email)->send(new ExampleMail($data));

            return response()->json([
                'status' => 'success',
                'message' => $message,
                'client_verified' => $isClientVerified
            ]);
        }
    }

    /**
     * Generate and store token for client
     */
    private function generateAndStoreClientToken($client)
    {
        $token = Str::random(200);

        // Update client table with new token
        User::where('id', $client->id)->update([
            'access_token' => hash('sha256', $token),
            'token_expires_at' => now()->addDays(30)
        ]);

        return $token; // Return original token for URL
    }

    public function settingsProposal(Request $request)
    {
        $proposal = Proposal::where('id', $request->id)->with('client')->first();

        // Check if the proposal exists
        if (!$proposal) {
            return response()->json([
                'status' => 'error',
                'message' => 'Proposal not found.',
            ]);
        }

        // Check if client email exists
        if (!$proposal->client || !$proposal->client->email) {
            return response()->json([
                'status' => 'error',
                'message' => 'Client email not found.',
            ]);
        }

        $data = [
            "subject" => $proposal->title,
            "app_name" => getSetting('app-name'),
            "proposal" => $proposal,
        ];


        try {
            Mail::to($proposal->client->email)->send(new ExampleMail($data));
            return response()->json([
                'status' => 'success',
                'message' => 'Proposal email sending successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to send proposal email. ' . $e->getMessage(),
            ]);
        }
    }

    public function saveTempProposal(Request $request)
    {
        $this->validate($request, [
            'category_id' => 'required',
        ]);

        $duplicateProposal = $this->duplicateProposal($request);
        $decoded = $duplicateProposal->getData(true);

        // return $duplicateProposal;

        if ($decoded['status'] == "success") {
            $template = new CategoryProposal();
            $template->category_id = $request->category_id;
            $template->proposal_id = $decoded['data']['id'];
            if ($template->save()) {
                return redirect()->back()->with('success', $decoded['message'] . ", You are inside the current proposal.");
            } else {
                return redirect()->back()->with('error', $decoded['message'] . ", But it is not added to any category.");
            }
        } else {
            return redirect()->back()->with('error', $decoded['message']);
        }
    }

    public function duplicateProposal(Request $request)
    {

        $duplicateProposal = Proposal::where('id', $request->proposal_id)->with('sections')->first();

        $slagCheck = Proposal::where('slug', Str::slug($duplicateProposal->title, '-'))->first();
        $randomNum = rand(100000, 999999);

        $newProposal = new Proposal();

        $creator = Auth()->user();
        $newProposal->user_id = $creator->id;
        $newProposal->client_id = (int) getSetting('demo_client')->value;
        $newProposal->title = $duplicateProposal->title;
        $newProposal->slug = $slagCheck ? Str::slug($duplicateProposal->title . ' ' . $randomNum, '-') : Str::slug($duplicateProposal->title, '-');
        $newProposal->status = 4;
        if ($duplicateProposal->cover != null) {
            $new_name_cover = "cover-" . time() . ".png";
            $new_location_cover = 'uploads/proposal/';
            copy($duplicateProposal->cover, $new_location_cover . $new_name_cover);
            $newProposal->cover = $new_location_cover . $new_name_cover;
        }
        if ($duplicateProposal->logo != null) {
            $new_name_logo = "logo-" . time() . ".png";
            $new_location_logo = 'uploads/proposal/';
            copy($duplicateProposal->logo, $new_location_logo . $new_name_logo);
            $newProposal->logo = $new_location_logo . $new_name_logo;
        }
        if ($newProposal->save()) {
            $newProposal->signatures()->create([
                'user_id' => $newProposal->user_id,
                'type' => 1,
            ]);
            $newProposal->signatures()->create([
                'user_id' => $newProposal->client_id,
                'type' => 1,
            ]);
            foreach ($duplicateProposal->sections as $section) {
                // Create a new section for the new proposal
                $newSection = new ProposalSection();
                $newSection->proposal_id = $newProposal->id;
                $newSection->type = $section->type;
                $newSection->title = $section->title;
                $newSection->sub_title = $section->sub_title;
                $newSection->slug = Str::slug($section->title, '-');
                $newSection->description = $section->description;
                $newSection->sort = $section->sort;
                $newSection->status = $section->status;
                $newSection->save();
            }
            return response()->json(["status" => "success", "message" => "Proposal save to template successfully", "data" => $newProposal], 200);
        } else {
            return response()->json(["status" => "failed", "message" => "Proposal is not save to template"], 404);
        }
    }

    // public function export()
    // {
    //     return Excel::download(new UsersExport, 'users.xlsx');
    // }




    /// proposal content ai generate
    public function aiGenerateProposal(Request $request)
    {

        // dd($request->all());
        if (auth()->user()->role_id == 3) {
            return response()->json([
                'status' => 'error',
                'message' => 'No permission to create section.'
            ]);
        }
        $proposalInfo = Proposal::where('id', $request->proposal_id)->with('creator', 'client')->first();
        if (!$proposalInfo) {
            return redirect()->back()->with('error', 'Proposal not found.');
        }
        // dd($proposalInfo);
        // Fetch related section (optional if not cloning)
        $oldSection = ProposalSection::where('id', $request->section_id)->with('proposal')->first();

        // Prepare sections data
        $sections = [];

        $titles = $request->input('title', []);
        $contents = $request->input('content', []);

        foreach ($titles as $index => $title) {
            $sections[$title] = $contents[$index] ?? '';
        }

        // Prepare API payload
        $party1 = trim(optional($proposalInfo->creator)->first_name . ' ' . optional($proposalInfo->creator)->last_name);
        $party2 = trim(optional($proposalInfo->client)->first_name . ' ' . optional($proposalInfo->client)->last_name);
        $startDate = $proposalInfo->created_at ? $proposalInfo->created_at->format('Y-m-d') : null;

        $payload = [
            'party1' => $party1,
            'party2' => $party2,
            'start_date' => $startDate,
            'sections' => $sections
        ];

        // dd($payload);

        // dd($payload);

        // Send POST request to external AI API
        $response = Http::timeout(120)->post('https://ai.proposign.com/api/generate-contract', $payload);

        // dd($response->json());

        if ($response->failed()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to generate contract via AI.',
                'error' => $response->body()
            ]);
        }

        $data = $response->json(); // Expecting array of sections
        $sections = $data['contract']['sections'] ?? [];
        // Save each generated section
        foreach ($sections as $item) {
            $newSection = new ProposalSection();
            $newSection->proposal_id = $oldSection ? $oldSection->proposal_id : $request->proposal_id;
            $newSection->type = 1;
            $newSection->title = $item['title'];
            $newSection->slug = Str::slug($item['title'], '-');
            $newSection->description = $item['content'];
            $newSection->sort = $oldSection ? ($oldSection->sort + 1) : 1;
            $newSection->status = $request->status ?? 1;
            $newSection->save();
        }

        return redirect()->route('users.proposal.show', $proposalInfo->slug)
            ->with('success', 'AI generated content saved as a proposal section.');
    }

    public function aiGenerateProposalPdf(Request $request)
    {
        // 1. Permission check
        if (auth()->user()->role_id == 3) {
            return response()->json([
                'status' => 'error',
                'message' => 'No permission to create section.'
            ]);
        }

        // 2. Load proposal info
        $proposal = Proposal::with('creator', 'client')->findOrFail($request->proposal_id);
        $ocrContent = 'No OCR content extracted.';

        // 3. Handle OCR file
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $mimeType = $file->getMimeType();
            $base64File = 'data:' . $mimeType . ';base64,' . base64_encode(file_get_contents($file));

            $ocrPayload = [
                'file' => $base64File,
                'file_type' => $request->input('file_type', 'image'),
                'page_selection' => $request->input('page_selection', 'specific'),
                'specific_page' => $request->input('specific_page', 1),
                'prompt_template' => $request->input('prompt_template')
            ];

            try {
                $ocrResponse = Http::timeout(90)->post('https://ai.proposign.com/api/process', $ocrPayload);

                if ($ocrResponse->successful()) {
                    $ocrData = $ocrResponse->json();
                    $ocrContent = $ocrData['result_text'] ?? $ocrContent;
                } else {
                    Log::error('OCR API failed', ['response' => $ocrResponse->body()]);
                }
            } catch (\Exception $e) {
                Log::error('OCR API exception', ['error' => $e->getMessage()]);
            }
        }
        $titleBase = 'OCR Extracted Content';
        $title = $titleBase;
        $counter = 1;

        // Check for existing titles and make unique
        while (
            ProposalSection::where('proposal_id', $request->proposal_id)
            ->where('title', $title)
            ->exists()
        ) {
            $counter++;
            $title = $titleBase . ' (' . $counter . ')';
        }
        // 4. Save OCR result as a proposal section
        $section = new ProposalSection();
        $section->proposal_id = $request->proposal_id;
        $section->type = 1;
        $section->title = $title;
        $section->slug = Str::slug($title, '-');
        $section->description = $ocrContent;
        $section->sort = ProposalSection::where('proposal_id', $request->proposal_id)->max('sort') + 1 ?? 1;
        $section->status = $request->status ?? 1;
        $section->save();

        return redirect()->route('users.proposal.show', $proposal->slug)
            ->with('success', 'OCR content saved as a proposal section.');
    }

    public function proxySummary(Request $request)
    {
        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
        ])->post('https://youtube.tedgptai.com/text_to_summary', [
            'text' => $request->input('text')
        ]);

        return response($response->body(), $response->status())
            ->header('Content-Type', 'application/json');
    }
}
