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

use App\Mail\ExampleMail;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Mail;

class TemplateController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:category-list|category-create|category-edit|category-delete', ['only' => ['index', 'getData']]);
        $this->middleware('permission:category-create', ['only' => ['create', 'addSection']]);
        $this->middleware('permission:category-edit', ['only' => ['edit', 'updateSection', 'updateData']]);
        $this->middleware('permission:category-delete', ['only' => ['delete', 'deleteSection']]);
    }

    public function index(Request $request)
    {
        $tdataId = null;
        if($request->id){
            $tdataId = Crypt::decrypt($request->id);
        }
        $clients = Client::where('user_id', Auth()->user()->id)->with('userInfo')->get();
        if($request->type == 'spacial'){
            $categories = Category::where('user_id', null)->Where(function($query) {
                if(auth()->user()->hasRole('User')){
                    $query->where('is_public', 1);
                }
            })->get();
        }else{
            $categories = Category::where('user_id', Auth()->user()->id)->with('user')->get();
        }
        $proposals = Proposal::where('status', '!=', 3)->get();
        return view('common.templates.index', compact('tdataId','clients', 'categories', 'proposals'));
    }

    public function getTemplates(Request $request)
    {
        if (!$request->ajax()) {
            return 'Sorry! this is a request without proper way.';
        }
        $data = new \stdClass();
        $data->proposals = [];
        if($request->type == 'spacial'){
            $data->category = Category::where('is_active', 1)->where('user_id', null)->where('id', $request->cat_id)->first();
        }else{
            $data->category = Category::where('user_id', Auth()->user()->id)->where('id', $request->cat_id)->with('user')->first();
        }

        $catProposal = collect();

        if ($request->cat_id == 0) {
            $all_user_cats = Category::where('user_id', auth()->user()->id)->where('is_active', 1)->get();

            foreach ($all_user_cats as $all_user_cat) {
                $catProposal = $catProposal->merge(
                    CategoryProposal::where('category_id', $all_user_cat->id)->with('proposal', 'category')->get()
                );
            }
        } else {
            if ($data->category) {
                $catProposal = CategoryProposal::where('category_id', $data->category->id)->with('proposal', 'category')->get();
            }
        }


        $data->cat_proposal = $catProposal;
        $proposalIds = [];
        foreach ($catProposal as $item) {
            if($item->proposal){
                $proposal = $item->proposal;

                if (!in_array($proposal->id, $proposalIds)) {
                    $data->proposals[] = $proposal;
                    $proposalIds[] = $proposal->id;
                }
            }
        }
        $data->all_proposals = Proposal::where('user_id', Auth()->user()->id)->where('status', '!=', 3)->get();
        return $data;
    }

    public function addTemplates(Request $request)
    {
        // return $request->all();

        if (isset($request->proposal_ids) && is_array($request->proposal_ids) && count($request->proposal_ids) > 0) {
            $category = Category::find($request->cat_id);

            if ($category) {
                // Delete existing category proposals efficiently
                $cat_all_pro = CategoryProposal::where('category_id', $request->cat_id)->get();
                $data = new \stdClass();
                foreach($cat_all_pro as $cat_pro){
                    if (!in_array($cat_pro->proposal_id, $request->proposal_ids)) {
                        $cat_pro->delete();
                        $data = $cat_pro;
                    }
                }
                $cPC = 0;
                // Add new proposals
                foreach ($request->proposal_ids as $proposal_id) {
                    $exist_data = CategoryProposal::where('category_id', $category->id)->where('proposal_id', $proposal_id)->first();
                    if(!$exist_data){
                        $newCatPro = new CategoryProposal();
                        $newCatPro->category_id = $category->id;
                        $newCatPro->proposal_id = $proposal_id;
                        $newCatPro->save();
                        $cPC++;
                    }
                }
                // return json_encode($request->proposal_ids)."</br>".json_encode($data)."</br>".$cat_all_pro."</br>".$cPC;
                return redirect()->back()->with('success', 'Added ' . count($request->proposal_ids) . ' templates successfully');
            } else {
                return redirect()->back()->with('error', 'Please select a category');
            }
        } else {
            $category = Category::find($request->cat_id);

            if ($category) {
                $deletedCount = CategoryProposal::where('category_id', $category->id)->count();

                if ($deletedCount > 0) {
                    // Delete category proposals efficiently
                    CategoryProposal::where('category_id', $category->id)->delete();
                    return redirect()->back()->with('success', 'Deleted ' . $deletedCount . ' templates successfully');
                } else {
                    return redirect()->back()->with('error', 'No template found. Please select a template.');
                }
            } else {
                return redirect()->back()->with('error', 'Please select a category');
            }
        }

    }

    public function duplicate(Request $request)
    {
        // dd($request->all());

        // if(Auth()->user()->role_id != 1){
        //     return redirect()->back()->with('error', 'No permission to create proposal.');
        // }

        $this->validate($request, [
            'client_id' => 'required',
            'title' => 'required|max:500|unique:proposals,title',
        ],[
            "client_id.required" => "The client field is required",
            'title.unique' => 'The title must be unique',
        ]);

        $duplicateProposal = Proposal::where('id', $request->id)->with('sections')->first();

        $newProposal = new Proposal();

        $creator = Auth()->user();
        $newProposal->user_id = $creator->id;
        $newProposal->client_id = $request->client_id;
        $newProposal->title = $request->title;
        $newProposal->slug = Str::slug($request->title, '-');
        if($duplicateProposal->cover != null){
            $new_name_cover = "cover-" . time() . ".png";
            $new_location_cover = 'uploads/proposal/';
            copy($duplicateProposal->cover, $new_location_cover . $new_name_cover);
            $newProposal->cover = $new_location_cover . $new_name_cover;
        }
        if($duplicateProposal->logo != null){
            $new_name_logo = "logo-" . time() . ".png";
            $new_location_logo = 'uploads/proposal/';
            copy($duplicateProposal->logo, $new_location_logo . $new_name_logo);
            $newProposal->logo = $new_location_logo . $new_name_logo;
        }
        if($duplicateProposal){
            if($newProposal->save()){
                $newProposal->signatures()->create([
                    'user_id' => $newProposal->user_id,
                    'type' => 1,
                ]);
                $newProposal->signatures()->create([
                    'user_id' => $newProposal->client_id,
                    'type' => 1,
                ]);
                foreach($duplicateProposal->sections as $section){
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
                return redirect()->route('users.proposal.show', ['slug' => $newProposal->slug]);
            }else{
                return redirect()->back()->with('error', 'Failed to copy this proposal.');
            }
        }else{
            return redirect()->back()->with('error', 'Failed to copy this proposal, Please select a proposal');
        }
    }

}
