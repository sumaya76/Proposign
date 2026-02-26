<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Http\Controllers\User\AccessProposalController;

class ExampleMail extends Mailable
{
    use Queueable, SerializesModels;

    public $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    /**
     * Get the message envelope.
     *
     * @return \Illuminate\Mail\Mailables\Envelope
     */
    public function envelope()
    {
        // Check if this is a proposal email with verification context
        if (isset($this->data['is_verified'])) {
            $subject = $this->data['is_verified']
                ? 'New Proposal: ' . $this->data['subject']
                : 'Verify Email to Access Your Proposal: ' . $this->data['subject'];
        } else {
            $subject = $this->data['subject'];
        }

        return new Envelope(
            subject: $subject,
        );
    }

    /**
     * Get the message content definition.
     *
     * @return \Illuminate\Mail\Mailables\Content
     */
    public function content()
    {
        // Determine which template to use
        $view = 'emails.new-proposal'; // Default view

        if (isset($this->data['is_verified'])) {
            $view = $this->data['is_verified']
                ? 'emails.verified-client-proposal'
                : 'emails.unverified-client-proposal';
        }
        // $accessUrl = AccessProposalController::generateEmailAccessUrl($this->data['proposal']);
        return new Content(
            view: $view,
            with: [
                'data' => $this->data,
                // Pass individual variables for easier template access
                'app_name' => $this->data['app_name'] ?? null,
                'proposal' => $this->data['proposal'] ?? null,
                'client' => $this->data['client'] ?? null,
                'proposal_url' => $this->data['proposal_url'] ?? null,
                'verification_url' => $this->data['verification_url'] ?? null,
                'is_verified' => $this->data['is_verified'] ?? true,
            ],
        );
    }


    /**
     * Get the attachments for the message.
     *
     * @return array
     */
    public function attachments()
    {
        return [];
    }
}
