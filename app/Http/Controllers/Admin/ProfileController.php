<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Setting;
use App\Models\Plan;
use Illuminate\Http\Request;
use App\Rules\MatchOldPassword;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Intervention\Image\Facades\Image;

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
        $settings = Setting::get();
        $plans = Plan::where('status', 1)->get();
        return view('admin.profile.index', compact('settings', 'plans'));
    }

    public function updateSettings(Request $request)
    {
        // return $request->all();
        $request->validate([
            'app_name'    => 'required',
            'currency'     => 'required',
            'currency_position' => 'required',
            'default_plan' => 'required',
            'demo_client'     => 'required',
        ]);

        try {
            if($request->app_name != null){
                $appNameUpdate = Setting::where('name', 'app-name')->first();
                $appNameUpdate->value = $request->app_name;
                $appNameUpdate->save();
            }

            if($request->currency != null){
                $appCurrencyUpdate = Setting::where('name', 'currency')->first();
                $appCurrencyUpdate->value = $request->currency;
                $appCurrencyUpdate->save();
            }

            if($request->currency_position != null){
                $appCurrencyPositionUpdate = Setting::where('name', 'currency_position')->first();
                $appCurrencyPositionUpdate->value = $request->currency_position;
                $appCurrencyPositionUpdate->save();
            }

            if($request->default_plan != null){
                $appDefaultPlanUpdate = Setting::where('name', 'default_plan')->first();
                $appDefaultPlanUpdate->value = $request->default_plan;
                $appDefaultPlanUpdate->save();
            }

            if($request->demo_client != null){
                $appDemoClientUpdate = Setting::where('name', 'demo_client')->first();
                $appDemoClientUpdate->value = $request->demo_client;
                $appDemoClientUpdate->save();
            }

            if($request->logo_baseImage != null){
                $logoSetting = Setting::where('name', 'app-logo')->first();
                if($logoSetting){
                    $oldLogoSetting = Setting::find($logoSetting->id);
                    @unlink($logoSetting->value);
                    $logoBaseImage      = $request->logo_baseImage;
                    $logo_base64_str = substr($logoBaseImage, strpos($logoBaseImage, ",") + 1);
                    $logo_image      = base64_decode($logo_base64_str);
                    $logo_image_name   = "logo-" . time() . ".png";
                    $logo_location   = 'uploads/app/';
                    if (!file_exists($logo_location)) {
                        mkdir('uploads/app/');
                    }
                    Image::make($logo_image)->save($logo_location . $logo_image_name);
                    $oldLogoSetting->value = $logo_location . $logo_image_name;
                    $oldLogoSetting->save();
                }else{
                    $newLogoSetting = new Setting();
                    $newLogoSetting->name = 'app-logo';
                    $logoBaseImage      = $request->logo_baseImage;
                    $logo_base64_str = substr($logoBaseImage, strpos($logoBaseImage, ",") + 1);
                    $logo_image      = base64_decode($logo_base64_str);
                    $logo_image_name   = "logo-" . time() . ".png";
                    $logo_location   = 'uploads/app/';
                    if (!file_exists($logo_location)) {
                        mkdir('uploads/app/');
                    }
                    Image::make($logo_image)->save($logo_location . $logo_image_name);
                    $newLogoSetting->value = $logo_location . $logo_image_name;
                    $newLogoSetting->save();
                }
            }

            if($request->favicon_baseImage != null){
                $faviconSetting = Setting::where('name', 'app-favicon')->first();
                if($faviconSetting){
                    $oldFaviconSetting = Setting::find($faviconSetting->id);
                    @unlink($faviconSetting->value);
                    $faviconBaseImage      = $request->favicon_baseImage;
                    $favicon_base64_str = substr($faviconBaseImage, strpos($faviconBaseImage, ",") + 1);
                    $favicon_image      = base64_decode($favicon_base64_str);
                    $favicon_image_name   = "favicon-" . time() . ".png";
                    $favicon_location   = 'uploads/app/';
                    if (!file_exists($favicon_location)) {
                        mkdir('uploads/app/');
                    }
                    Image::make($favicon_image)->save($favicon_location . $favicon_image_name);
                    $oldFaviconSetting->value = $favicon_location . $favicon_image_name;
                    $oldFaviconSetting->save();
                }else{
                    $newFaviconSetting = new Setting();
                    $newFaviconSetting->name = 'app-favicon';
                    $faviconBaseImage      = $request->favicon_baseImage;
                    $favicon_base64_str = substr($faviconBaseImage, strpos($faviconBaseImage, ",") + 1);
                    $favicon_image      = base64_decode($favicon_base64_str);
                    $favicon_image_name   = "favicon-" . time() . ".png";
                    $favicon_location   = 'uploads/app/';
                    if (!file_exists($favicon_location)) {
                        mkdir('uploads/app/');
                    }
                    Image::make($favicon_image)->save($favicon_location . $favicon_image_name);
                    $newFaviconSetting->value = $favicon_location . $favicon_image_name;
                    $newFaviconSetting->save();
                }
            }

            #Return To Profile page with success
            return back()->with('success', 'Application Settings Updated Successfully.');

        } catch (\Throwable $th) {
            return back()->with('error', 'Application Settings Update Field.');
        }
    }


    /**
     * Update Profile
     * @param $profileData
     * @return Boolean With Success Message
     * @author Shani Singh
     */
    public function updateProfile(Request $request)
    {
        #Validations
        $request->validate([
            'first_name'    => 'required',
            'last_name'     => 'required',
            'mobile_number' => 'required|numeric|digits:11',
        ]);

        // try {
            DB::beginTransaction();

            #Update Profile Data
            User::whereId(auth()->user()->id)->update([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'mobile_number' => $request->mobile_number,
            ]);

            if($request->logo_baseImage != null){
                $logoSetting = Setting::where('name', 'app-logo')->first();
                if($logoSetting){
                    $oldLogoSetting = Setting::find($logoSetting->id);
                    @unlink($logoSetting->value);
                    $logoBaseImage      = $request->logo_baseImage;
                    $logo_base64_str = substr($logoBaseImage, strpos($logoBaseImage, ",") + 1);
                    $logo_image      = base64_decode($logo_base64_str);
                    $logo_image_name   = "logo-" . time() . ".png";
                    $logo_location   = 'uploads/app/';
                    if (!file_exists($logo_location)) {
                        mkdir('uploads/app/');
                    }
                    Image::make($logo_image)->save($logo_location . $logo_image_name);
                    $oldLogoSetting->value = $logo_location . $logo_image_name;
                    $oldLogoSetting->save();
                }else{
                    $newLogoSetting = new Setting();
                    $newLogoSetting->name = 'app-logo';
                    $logoBaseImage      = $request->logo_baseImage;
                    $logo_base64_str = substr($logoBaseImage, strpos($logoBaseImage, ",") + 1);
                    $logo_image      = base64_decode($logo_base64_str);
                    $logo_image_name   = "logo-" . time() . ".png";
                    $logo_location   = 'uploads/app/';
                    if (!file_exists($logo_location)) {
                        mkdir('uploads/app/');
                    }
                    Image::make($logo_image)->save($logo_location . $logo_image_name);
                    $newLogoSetting->value = $logo_location . $logo_image_name;
                    $newLogoSetting->save();
                }
            }

            if($request->favicon_baseImage != null){
                $faviconSetting = Setting::where('name', 'app-favicon')->first();
                if($faviconSetting){
                    $oldFaviconSetting = Setting::find($faviconSetting->id);
                    @unlink($faviconSetting->value);
                    $faviconBaseImage      = $request->favicon_baseImage;
                    $favicon_base64_str = substr($faviconBaseImage, strpos($faviconBaseImage, ",") + 1);
                    $favicon_image      = base64_decode($favicon_base64_str);
                    $favicon_image_name   = "favicon-" . time() . ".png";
                    $favicon_location   = 'uploads/app/';
                    if (!file_exists($favicon_location)) {
                        mkdir('uploads/app/');
                    }
                    Image::make($favicon_image)->save($favicon_location . $favicon_image_name);
                    $oldFaviconSetting->value = $favicon_location . $favicon_image_name;
                    $oldFaviconSetting->save();
                }else{
                    $newFaviconSetting = new Setting();
                    $newFaviconSetting->name = 'app-favicon';
                    $faviconBaseImage      = $request->favicon_baseImage;
                    $favicon_base64_str = substr($faviconBaseImage, strpos($faviconBaseImage, ",") + 1);
                    $favicon_image      = base64_decode($favicon_base64_str);
                    $favicon_image_name   = "favicon-" . time() . ".png";
                    $favicon_location   = 'uploads/app/';
                    if (!file_exists($favicon_location)) {
                        mkdir('uploads/app/');
                    }
                    Image::make($favicon_image)->save($favicon_location . $favicon_image_name);
                    $newFaviconSetting->value = $favicon_location . $favicon_image_name;
                    $newFaviconSetting->save();
                }
            }

            #Commit Transaction
            DB::commit();

            #Return To Profile page with success
            return back()->with('success', 'Profile Updated Successfully.');

        // } catch (\Throwable $th) {
        //     DB::rollBack();
        //     return back()->with('error', $th->getMessage());
        // }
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
            User::find(auth()->user()->id)->update(['password'=> Hash::make($request->new_password)]);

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
