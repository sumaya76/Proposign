<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Proposal;
use Illuminate\Http\Request;
use Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\URL;

class AccessProposalController extends Controller
{
    public function checkAccess($slug, $token)
    {
        $proposal = Proposal::where('slug', $slug)->with('client')->first();

        if (!$proposal) {
            abort(404, 'Proposal not found');
        }

        // Step 1: Validate token
        if (!$this->validateAccessToken($proposal->client, $token)) {
            return $this->denyAccess('Invalid or expired access token');
        }

        // Step 2: Check if user is authenticated
        if (!Auth::check()) {
            return $this->handleUnauthenticatedAccess($proposal);
        }

        // Step 3: Check if authenticated user is the correct client
        if (Auth::id() !== $proposal->client_id) {
            return $this->handleUnauthorizedAccess($proposal);
        }

        // Step 4: All checks passed - show proposal
        return redirect()->route('users.proposal.show', $slug)
            ->with('access_success', 'Welcome! Here is your proposal.');
    }

    /**
     * Validate access token
     */
    private function validateAccessToken($client, $token)
    {
        if (!$token || !$client->access_token || !$client->token_expires_at) {
            return false;
        }

        $hashedToken = hash('sha256', $token);

        // Check if token matches and hasn't expired
        return hash_equals($client->access_token, $hashedToken) &&
               $client->token_expires_at > now();
    }

    /**
     * Deny access with error
     */
    private function denyAccess($message)
    {
        return response()->view('errors.email-login-required', [
            'message' => $message
        ], 403);
    }

    /**
     * Handle unauthenticated access
     */
    private function handleUnauthenticatedAccess($proposal)
    {
        $client = $proposal->client;

        // Check if client email is verified
        if (!$client->email_verified_at) {
            // Email not verified - redirect to verification
            return $this->redirectToEmailVerification($client, $proposal);
        } else {
            // Email verified - auto-login client
            return $this->autoLoginClient($proposal);
        }
    }

    /**
     * Handle unauthorized access (wrong user)
     */
    private function handleUnauthorizedAccess($proposal)
    {
        $client = $proposal->client;

        // Check if client email is verified
        if (!$client->email_verified_at) {
            // Email not verified - redirect to verification
            return $this->redirectToEmailVerification($client, $proposal);
        } else {
            // Email verified - auto-login correct client
            return $this->autoLoginClient($proposal);
        }
    }

    /**
     * Auto-login the client
     */
    private function autoLoginClient($proposal)
    {
        // Auto-login the client
        Auth::login($proposal->client);

        // Log the auto-login action
        \Log::info('Client auto-logged in for proposal access', [
            'client_id' => $proposal->client->id,
            'client_email' => $proposal->client->email,
            'proposal_id' => $proposal->id,
            'timestamp' => now()
        ]);

        // Redirect directly to proposal
        return redirect()->route('users.proposal.show', $proposal->slug)->with([
            'auto_login_success' => 'Welcome! You have been automatically logged in.',
            'proposal_access' => true,
            'login_method' => 'auto_login_from_token'
        ]);
    }

    /**
     * Redirect to email verification
     */
    private function redirectToEmailVerification($client, $proposal)
    {
        // Generate verification URL
        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            Carbon::now()->addHours(24),
            [
                'id' => $client->id,
                'hash' => sha1($client->getEmailForVerification())
            ]
        );

        // Store proposal context in session
        session([
            'pending_proposal_id' => $proposal->id,
            'verification_context' => 'proposal_access'
        ]);

        return redirect($verificationUrl);
    }
}
