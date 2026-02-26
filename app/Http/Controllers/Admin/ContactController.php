<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Contact;
use Yajra\DataTables\Facades\DataTables;

class ContactController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:contact-list|contact-delete', ['only' => ['index', 'getData']]);
        $this->middleware('permission:contact-delete', ['only' => ['delete', 'deleteSection']]);
    }
    public function index()
    {
        $contacts = Contact::all();
        return view('admin.contacts.index', compact('contacts'));
    }

    public function getData(Request $request)
    {
        if (!$request->ajax()) {
            return 'Sorry! this is a request without proper way.';
        }

        try {
            $list = Contact::all();

            return DataTables::of($list)
                ->addColumn('action', function ($list) {
                    // return "";
                    if(auth()->user()->can('contact-delete')){
                        $ht = '<a href="javascript:;" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                        <i class="text-primary ti ti-dots-vertical"></i></a>
                        <ul class="dropdown-menu dropdown-menu-end m-0 p-0">
                            <li><a href="javascript:;" class="dropdown-item py-2 text-center">Options</a></li>
                            <div class="dropdown-divider m-0"></div>
                            <li>';
                        if(auth()->user()->can('contact-delete')){
                        $ht .= '<button class="dropdown-item btn py-2 text-danger" onclick="deleteContact(this)" data-id="'.$list->id.'"><i class="fas fa-trash pr-2"></i> Delete</button>';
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
                ->rawColumns(['action'])
                ->make(true);
        } catch (\Exception $e) {
            // Session::flash('error', CommonFunction::showErrorPublic($e->getMessage()) . '[UC-1001]');
            return Redirect::back();
        }

    }

    public function deleteContact(Request $request)
    {
        $request->validate([
            'id' => 'required',
        ]);
        $contact = Contact::find($request->id);
        if($contact->delete()) {
            return response()->json(['success' => true, 'message' => 'contact deleted successfully.']);
        } else {
            return response()->json(['success' => false, 'message' => 'Failed to delete contact.'], 500);
        }

    }
}
