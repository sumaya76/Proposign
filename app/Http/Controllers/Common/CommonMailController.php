<?php

namespace App\Http\Controllers\Common;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Category;
use App\Models\CategoryProposal;
use App\Models\Proposal;
use App\Models\Client;
use App\Models\ProposalSection;
use App\Models\ProposalSignature;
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

use App\Mail\CommonEmail;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Mail;
use App\Enums\EmailType;

use App\Http\Controllers\UserController;

class CommonMailController extends Controller
{
    public function commonEmailSend(string $type, $sendData)
    {
        if (!in_array($type, EmailType::values())) {
            return response()->json(['error' => 'Invalid email type.'], 400);
        }

        $data = [
            "app_name" => getSetting('app-name'),
        ];

        $sendUserEmail = "";

        switch ($type) {
            case EmailType::CLIENT_SIGNATURE:
                $data["subject"] = "Client Signed";
                $data["proposal"] = Proposal::where('id', $sendData->proposal_id)->with('client')->first();
                $data["user"] = $data['proposal']->creator;
                $data["message"] = (optional($data['proposal']->client)->full_name ?? 'A client') . " has signed your proposal, you can check it by going to this proposal.";
                $data["btn_name"] = "Go to Proposal";
                $data["btn_url"] = route('users.proposal.show', $data['proposal']->slug)."#witness-signature";
                $sendUserEmail = $data['proposal']->creator->email;
                break;
            case EmailType::ADD_WITNESS:
                $data["subject"] = "Add Witness in Proposal";
                $data["proposal"] = Proposal::where('id', $sendData->proposal_id)->with('client')->first();
                $data["user"] = $sendData->user;
                $data["message"] = "You have been added as a witness to this proposal, please go to the proposal and signature your designated space.";
                $data["btn_name"] = "Go to Proposal";
                $data["btn_url"] = route('users.proposal.show', $data['proposal']->slug)."#witness-signature";
                $sendUserEmail = $sendData->user->email;
                break;
            case EmailType::WITNESS_SIGNATURE:
                $data["subject"] = "Witness Signed";
                $data["proposal"] = Proposal::where('id', $sendData->proposal_id)->with('client')->first();
                $data["user"] = $data['proposal']->creator;
                $data["message"] = (optional($data['proposal']->client)->full_name ?? 'A client') . " has signed your proposal, you can check it by going to this proposal.";
                $data["btn_name"] = "Go to Proposal";
                $data["btn_url"] = route('users.proposal.show', $data['proposal']->slug)."#witness-signature";
                $sendUserEmail = $data['proposal']->creator->email;
                // return response()->json($data, 200);
                break;
            case EmailType::ADD_REVIEWER:
                $data["subject"] = "Add Reviewer in Proposal";
                $data["proposal"] = Proposal::where('id', $sendData->proposal_id)->with('client')->first();
                $data["user"] = $sendData->userInfo;
                $data["message"] = "You have been added as a reviewer to this proposal, please go to the proposal you check and review.";
                $data["btn_name"] = "Go to Proposal";
                $data["btn_url"] = route('users.proposal.show', $data['proposal']->slug);
                $sendUserEmail = $sendData->userInfo->email;
                break;
            case EmailType::REVIEW:
                $section = ProposalSection::where('id', $sendData->section_id)->first();
                $data["subject"] = "Comment in Proposal";
                $data["proposal"] = Proposal::where('id',$section->proposal_id)->with('client')->first();
                $data["user"] = $data['proposal']->creator;
                $data["message"] = (optional($sendData->user)->full_name ?? 'A user') . " has comment your proposal, you can check it by going to this proposal.";
                $data["btn_name"] = "Go to Proposal";
                $data["btn_url"] = route('users.proposal.show', $data['proposal']->slug);
                $sendUserEmail = $data['proposal']->creator->email;
                break;
            case EmailType::RESPONSE_REVIEW:
                $section = ProposalSection::where('id', $sendData->section_id)->first();
                $cStatus = "Pending";
                if($sendData->status == 2){
                    $cStatus = "Decline";
                }else if( $sendData->status == 1){
                    $cStatus = "Approve";
                }else{
                    $cStatus = "Pending";
                }
                $data["subject"] = "Reply to comment";
                $data["proposal"] = Proposal::where('id',$section->proposal_id)->with('client')->first();
                $data["user"] = $sendData->user;
                $data["message"] = (optional($data['proposal']->creator)->full_name ?? 'A user') . " replied to your comment, <br>Your comment was : " . $sendData->comment . ", <br>Reply : " . $cStatus . ", <br>you can check it by going to this proposal.";
                $data["btn_name"] = "Go to Proposal";
                $data["btn_url"] = route('users.proposal.show', $data['proposal']->slug);
                $sendUserEmail = $sendData->user->email;
                break;
            // ... other cases
        }
        if($sendUserEmail != ""){
            Mail::to($sendUserEmail)->send(new CommonEmail($data));
            return response()->json(['status' => 'success', 'message' => 'Successfully send email'], 200);
        }else{
            return response()->json(['status' => 'error', 'message' => 'Failed send email'], 200);
        }
    }
}
