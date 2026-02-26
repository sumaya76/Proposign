<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserInfo;
use App\Models\Setting;
use App\Models\Content;
use Illuminate\Http\Request;
use App\Rules\MatchOldPassword;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;

class ProfileController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }


    /**
     * User Profile
     * @param Nill
     * @return View Profile
     * @author Shani Singh
     */
    public function getProfile()
    {
        return view('users.profile.index');
    }

    /**
     * Update Profile
     * @param $profileData
     * @return Boolean With Success Message
     * @author Shani Singh
     */
    public function updateProfile(Request $request)
    {
        // ✅ Validations
        $request->validate([
            'first_name'    => 'required',
            'last_name'     => 'required',

            'uid'           => 'required|unique:users,uid,' . auth()->user()->id . '|regex:/^[a-z0-9-]+$/',

            // ✅ Updated Mobile Number Validation (Bangladesh + International)
            'mobile_number' => [
                'required',
                'phone:AUTO',
            ],

        ], [
            'uid.required' => 'The user id must be required. Please fill-up in this field.',
            'uid.unique'   => 'The user id must be unique. Please choose a different one.',
            'uid.regex'    => 'The user id must be a valid slug containing only lowercase letters, numbers, and hyphens.',

            // ✅ Custom Phone Error Message
            'mobile_number.phone' =>
            'Please enter a valid phone number with country code. Example: +8801712345678',
        ]);

        try {

            $user = User::with('user_info')->find(auth()->user()->id);

            // ✅ Update User Basic Info
            $user->first_name     = $request->first_name;
            $user->last_name      = $request->last_name;
            $user->uid            = Str::slug($request->uid);

            // ✅ Save Mobile Number with Country Code
            $user->mobile_number  = $request->mobile_number;

            $user->save();

            // ✅ User Info Section
            if ($user->user_info != null) {
                $userInfo = UserInfo::find($user->user_info->id);
            } else {
                $userInfo = new UserInfo();
                $userInfo->user_id = $user->id;
            }

            // ✅ Profile Image Upload
            if ($request->profile_image_baseImage != null) {

                if ($userInfo->profile_image != null) {
                    @unlink($userInfo->profile_image);
                }

                $baseProfileImage = $request->profile_image_baseImage;
                $base64_str_profile = substr($baseProfileImage, strpos($baseProfileImage, ",") + 1);
                $imageProfile = base64_decode($base64_str_profile);

                $profile_image_name = $user->id . "-" . time() . ".png";
                $locationProfile = 'uploads/user/';

                if (!file_exists($locationProfile)) {
                    mkdir('uploads/user/');
                }

                Image::make($imageProfile)->save($locationProfile . $profile_image_name);

                $userInfo->profile_image = $locationProfile . $profile_image_name;
            }

            $userInfo->save();

            return redirect()->back()->with('success', 'Profile Updated Successfully.');
        } catch (\Throwable $th) {

            return redirect()->back()->with('error', $th->getMessage());
        }
    }



    /**
     * Change Password
     * @param Old Password, New Password, Confirm New Password
     * @return Boolean With Success Message
     * @author Shani Singh
     */
    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', new MatchOldPassword],
            'new_password' => ['required'],
            'new_confirm_password' => ['same:new_password'],
        ]);

        try {
            DB::beginTransaction();

            #Update Password
            User::find(auth()->user()->id)->update(['password' => Hash::make($request->new_password)]);

            #Commit Transaction
            DB::commit();

            #Return To Profile page with success
            return back()->with('success', 'Password Changed Successfully.');
        } catch (\Throwable $th) {
            DB::rollBack();
            return back()->with('error', $th->getMessage());
        }
    }
}
