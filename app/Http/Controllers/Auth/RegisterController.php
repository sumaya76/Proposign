<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use App\Models\User;
use App\Models\UserOtp;
use App\Models\RegistrationRequest;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Carbon\Carbon;


use App\Mail\OtpVerifyMail;
use App\Mail\RegRequestConfirm;
use App\Mail\RegRequestConfirmAdmin;
use Illuminate\Support\Facades\Mail;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\Models\User
     */
    protected function create(array $data)
    {
        $user = User::create([
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'uid' => Crypt::encrypt($data['email']),
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);
        // dd($user);
        return $user;
    }

    protected function registerSubmit(Request $request)
    {
        $this->validate($request, [
            'first_name' => 'required|max:500',
            'last_name' => 'required|max:500',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);


        $newUser = new User();
        $newUser->first_name = $request->first_name;
        $newUser->last_name = $request->last_name;
        $newUser->uid = Str::lower($request->first_name . '-' . $request->last_name);
        $newUser->email = $request->email;
        $newUser->role_id = 2;
        $newUser->password = Hash::make($request->password);
        $newUser->status = 1;
        if($newUser->save()){
            $this->regConfirmationToAdmin($newUser);
            $this->regConfirmationToRequest($newUser);
            $newUser->assignRole($newUser->role_id);
            assignPlan($newUser->id, getSetting('default_plan')->value);
            $otpCode = rand(100000, 999999);
            $newUser->user_otp()->create([
                'code' => $otpCode,
                'status' => 0,
            ]);
            $mailStatus = $this->sendOtp($newUser);
            return response()->json([
                'status' => 'success',
                'message' => 'New user create successfully, Please verify your email',
                'mail_status' => $mailStatus,
                'user_id' => $newUser->id,
            ]);
        }else{
            return response()->json([
                'status' => 'error',
                'message' => 'New user create failed, Please try again'
            ]);
        }
    }

    protected function regConfirmationToRequest($newUser){
        $regRequests = RegistrationRequest::where('email', $newUser->email)->get();
        foreach($regRequests as $regRequest){
            $data = [
                "subject" => "User Registration Request Confirmation",
                "app_name" => getSetting('app-name'),
                "user" => $regRequest->user_info,
                "new_user" => $newUser,
            ];

            try {
                Mail::to($regRequest->user_info->email)->send(new RegRequestConfirm($data));
                $regRequest->update(['status' => 2]);
            } catch (\Exception $e) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Failed send to request confirmation email. ' . $e->getMessage(),
                ]);
            }
        }
        return response()->json([
            'status' => 'success',
            'message' => 'Request confirmation emails sent successfully.'
        ]);
    }

    protected function regConfirmationToAdmin($newUser){
        $data = [
            "subject" => "New User Registration Notification",
            "app_name" => getSetting('app-name'),
            "new_user" => $newUser,
        ];
        try {
            Mail::to(getSetting('received_email')->value)->send(new RegRequestConfirmAdmin($data));
            return response()->json([
                'status' => 'success',
                'message' => 'Request confirmation emails sent successfully.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed send to request confirmation email. ' . $e->getMessage(),
            ]);
        }


    }

    public function sendOtp($newUser){
        $user = User::where('id', $newUser->id)->with('user_otp')->first();
        $data = [
            "subject" => "New user account verification",
            "app_name" => getSetting('app-name'),
            "user" => $user,
        ];

        try {
            Mail::to($user->email)->send(new OtpVerifyMail($data));
            return response()->json([
                'status' => 'success',
                'message' => 'send verify email'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to send verify email. ' . $e->getMessage(),
            ]);
        }
    }

    protected function emailVerifySubmit(Request $request)
    {
        $this->validate($request, [
            'user_id' => 'required|exists:users,id',
            'code' => 'required|digits:6',
        ]);

        $userOtp = UserOtp::where('user_id', $request->user_id)->where('code', $request->code)->where('status', 0)->latest()->first();

        if($userOtp){
            $userOtp->user()->update([
                'email_verified_at' => Carbon::now(),
            ]);
            $userOtp->update(['status' => 1]);
            Auth::login($userOtp->user);
            return response()->json([
                'status' => 'success',
                'message' => 'Email verify successfully',
                'redirect_url' => route('users.index')
            ]);
        }

        return response()->json([
            'status' => 'error',
            'message' => 'Invalid or expired OTP',
        ]);
    }
}
