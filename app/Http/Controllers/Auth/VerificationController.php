<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Proposal;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\VerifiesEmails;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Auth;

class VerificationController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Email Verification Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling email verification for any
    | user that recently registered with the application. Emails may also
    | be re-sent if the user didn't receive the original email message.
    |
    */

    use VerifiesEmails;

    /**
     * Where to redirect users after verification.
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
        // $this->middleware('auth');
        // $this->middleware('signed')->only('verify');
        // $this->middleware('throttle:6,1')->only('verify', 'resend');
    }

    public function verify(Request $request)
    {

        $timestamp = $request->expires;
        $expires = Carbon::createFromTimestamp($timestamp);

        if ($expires->isFuture()) {
            $clientUser = User::find($request->id);
            if ($clientUser->email_verified_at == null) {
                return view('auth.verify', ['clientUser' => $clientUser]);
            } else {
                return redirect()->route('login')->with('verify_error', 'You already verified, Please login your client account');
            }
        } else {
            return redirect()->route('login')->with('verify_error', 'Your verify session is time out');
        }
    }

    public function verifySave(Request $request)
    {
        $request->validate([
            'password' => [
                'required',
                'string',
                'min:8',
                'regex:/[A-Za-z]/',
                'regex:/[0-9]/',
                'regex:/[@$!%*?&#]/',
            ],
            'confirm_password' => 'required|same:password',
        ], [
            'password.required' => 'The password field is required.',
            'password.string' => 'The password must be a string.',
            'password.min' => 'The password must be at least 8 characters long.',
            'password.regex' => 'The password must include at least one letter, one number, and one special character (@$!%*?&#).',
            'confirm_password.required' => 'The confirm password field is required.',
            'confirm_password.same' => 'The confirm password must match the password.',
        ]);

        $client = User::find($request->id);

        if ($client->email_verified_at == null) {
            $client->password = Hash::make($request->password);
            $client->email_verified_at = Carbon::now();

            if ($client->save()) {
                // Check if there's a pending proposal
                $proposalId = session('pending_proposal_id');

                if ($proposalId) {
                    // Clear session data
                    session()->forget(['pending_proposal_id', 'verification_context']);
                    $proposal = Proposal::find($proposalId);
                    // Auto-login and redirect to proposal
                    Auth::login($client);

                    return redirect()->route('users.proposal.show', $proposal->slug)->with([
                        'verify_success' => 'Email verified and password set successfully! Welcome to your proposal.',
                        'auto_login_success' => true
                    ]);
                } else {
                    // Regular verification flow
                    return redirect()->route('home')->with([
                        'verify_success' => 'Your password has been set successfully! Please login to your account.',
                        'auto_login_email' => $client->email,
                        'auto_login_password' => $request->password,
                        'show_login_modal' => true
                    ]);
                }
            }
        }

        return redirect()->back()->with('verify_error', 'Verification failed. Please try again.');
    }
}
