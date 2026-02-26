<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\TrafficLog;
use App\Models\Plan;
use Illuminate\Http\Request;
use App\Rules\MatchOldPassword;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Intervention\Image\Facades\Image;
use Yajra\DataTables\Facades\DataTables;

class TrafficController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:visitor-traffic-list', ['only' => ['visitorIndex']]);
        $this->middleware('permission:user-traffic-list', ['only' => ['userIndex']]);
    }

    public function visitorIndex(){
        return view('admin.traffic.visitor');
    }

    public function getVisitorData(Request $request){
        if (!$request->ajax()) {
            return 'Sorry! this is a request without proper way.';
        }

        // try {
            $list = TrafficLog::where('user_id', null)->orderBy('created_at', 'desc')->get();
            return DataTables::of($list)
                ->addColumn('ip', function ($list) {
                    return $list->ip;

                })
                ->addColumn('date', function ($list) {
                    return $list->created_at;

                })
                ->addIndexColumn()
                ->make(true);
        // } catch (\Exception $e) {
        //     return Redirect::back();
        // }
    }

    public function userIndex(){
        return view('admin.traffic.user');
    }

    public function getUserData(Request $request){
        if (!$request->ajax()) {
            return 'Sorry! this is a request without proper way.';
        }

        // try {
            $list = TrafficLog::where('user_id', '!=',null)->where('url', 'login.post')->orderBy('created_at', 'desc')->get();
            // return($list);
            return DataTables::of($list)
                ->addColumn('ip', function ($list) {
                    return $list->ip;
                })
                ->addColumn('date', function ($list) {
                    return $list->created_at;
                })
                ->addColumn('user_info', function ($list) {
                    $html = "";
                    if($list->user_info != null){
                        if(optional($list->user_info)->full_name != null){
                            $html .= '<span class="d-block"><strong>Name : </strong>'.optional($list->user_info)->full_name.'</span>';
                        }
                        $html .= '<span class="d-block"><strong>Email : </strong>'.$list->user_info->email.'</span>';
                    }else{
                        $html .= '<span class="d-block text-danger">('.$list->user_id.') Field Login</span>';
                    }
                    return $html;

                })
                ->addIndexColumn()
                ->rawColumns(['user_info', 'location'])
                ->make(true);
        // } catch (\Exception $e) {
        //     return Redirect::back();
        // }
    }

}
