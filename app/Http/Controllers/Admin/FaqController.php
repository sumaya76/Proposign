<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Faq;
use Yajra\DataTables\Facades\DataTables;
use App\Libraries\CommonFunction;

class FaqController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:faq-list|faq-create|faq-edit|faq-delete', ['only' => ['index', 'getData']]);
        $this->middleware('permission:faq-create', ['only' => ['create', 'addSection']]);
        $this->middleware('permission:faq-edit', ['only' => ['edit', 'updateSection', 'updateData']]);
        $this->middleware('permission:faq-delete', ['only' => ['delete', 'deleteSection']]);
    }
    public function index()
    {
        $faqs = Faq::all();
        return view('admin.faqs.index', compact('faqs'));
    }

    public function getData(Request $request)
    {
        if (!$request->ajax()) {
            return 'Sorry! this is a request without proper way.';
        }

        try {
            $list = Faq::all();

            return DataTables::of($list)

                ->editColumn('answer', function ($list) {
                    return strlen(strip_tags($list->answer)) > 50 
                        ? substr(strip_tags($list->answer), 0, 50) . '...' 
                        : strip_tags($list->answer);
                })
            
                ->editColumn('status', function ($list) {
                    return CommonFunction::getStatus($list->status);
                })
                ->addColumn('action', function ($list) {
                    // return "";
                    if(auth()->user()->can('faq-edit') || auth()->user()->can('faq-delete')){
                        $ht = '<a href="javascript:;" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                        <i class="text-primary ti ti-dots-vertical"></i></a>
                        <ul class="dropdown-menu dropdown-menu-end m-0 p-0">
                            <li><a href="javascript:;" class="dropdown-item py-2 text-center">Options</a></li>
                            <div class="dropdown-divider m-0"></div>
                            <li>';
                        if(auth()->user()->can('faq-edit')){
                        $ht .= '<button class="dropdown-item btn py-2 text-primary" onclick="editFaq(this)" data-id="'. $list->id.'"><i class="fas fa-pen pr-2"></i> Edit</button>';
                        }
                        if(auth()->user()->can('faq-delete')){
                        $ht .= '<button class="dropdown-item btn py-2 text-danger" onclick="deleteFaq(this)" data-id="'.$list->id.'"><i class="fas fa-trash pr-2"></i> Delete</button>';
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
                ->rawColumns(['answer','status', 'action'])
                ->make(true);
        } catch (\Exception $e) {
            // Session::flash('error', CommonFunction::showErrorPublic($e->getMessage()) . '[UC-1001]');
            return Redirect::back();
        }

    }

    public function create(Request $request)
    {
        // dd($request->all());

        if(Auth()->user()->role_id != 1){
            return redirect()->back()->with('error', 'No permission to create Organisation.');
        }

        $this->validate($request, [
            'question' => 'nullable|max:500',
        ]);

        $faq = new Faq();

        $faq->question = $request->question;
        $faq->answer = $request->answer;
        $faq->status = $request->status;

        if($faq->save()){
            return redirect()->back()->with('success', 'New Faq create successful.');
        }else{
            return redirect()->back()->with('error', 'Faq create failed.');
        }
    }

    public function getFaq(Request $request)
    {
        return Faq::find($request->id);
    }

    public function updateFaq(Request $request)
    {
        if(Auth()->user()->role_id != 1){
            return redirect()->back()->with('error', 'No permission to update Faq.');
        }

        $this->validate($request, [
            'question' => 'nullable|max:500',
        ]);

        $faq = Faq::find($request->id);
        $faq->question = $request->question;
        $faq->answer = $request->answer;
        $faq->status = $request->status;

        if($faq->save()){
            return redirect()->back()->with('success', 'Update Faq successful.');
        }else{
            return redirect()->back()->with('error', 'Failed to update Faq.');
        }
    }

    public function deleteFaq(Request $request)
    {
        $request->validate([
            'id' => 'required',
        ]);
        $faq = Faq::find($request->id);
        if($faq->delete()) {
            return response()->json(['success' => true, 'message' => 'Faq deleted successfully.']);
        } else {
            return response()->json(['success' => false, 'message' => 'Failed to delete Faq.'], 500);
        }

    }
}
