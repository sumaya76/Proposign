<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proposal from {{ $data['app_name']->value }}</title>
    <style>
        /* Reset styling */
        body, table, td, a { -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; }
        table, td { mso-table-lspace: 0pt; mso-table-rspace: 0pt; }
        img { -ms-interpolation-mode: bicubic; }

        /* Basic styling */
        body { margin: 0; padding: 0; width: 100%; height: 100%; font-family: Arial, sans-serif; }
        .email-container { max-width: 600px; margin: 0 auto; background-color: #ffffff; border: 1px solid #717bff; padding: 20px; }
        .email-header { background-color: #000437; color: #ffffff; text-align: center; padding: 20px; }
        .email-header h1 { margin: 0; font-size: 24px; }
        .email-body { padding: 20px; font-size: 16px; color: #333333; }
        .email-body p { margin: 0 0 10px; line-height: 1.5; }
        .email-footer { text-align: center; font-size: 14px; color: #999999; padding: 20px; }
        .button { display: inline-block; padding: 10px 20px; background-color: #000437; color: #ffffff !important; text-decoration: none; border-radius: 5px; }
        .proposal-info { background-color: #f8f9fa; padding: 15px; border-radius: 5px; margin: 20px 0; border-left: 4px solid #717bff; }

        /* Responsive styling */
        @media screen and (max-width: 600px) {
            .email-container { width: 100%; padding: 10px; }
            .email-header, .email-body, .email-footer { padding: 15px; }
        }
    </style>
</head>
<body>
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0">
        <tr>
            <td align="center">
                <div class="email-container">
                    <!-- Header -->
                    <div class="email-header">
                        <h1>{{ $data['app_name']->value }}</h1>
                        <p style="margin: 5px 0 0 0; font-size: 16px;">📋 New Proposal Available</p>
                    </div>

                    <!-- Body -->
                    <div class="email-body">
                        <h2>Hello, {{ trim(optional($data['proposal']->client)->first_name . ' ' . optional($data['proposal']->client)->last_name) }}!</h2>

                        <p>We are excited to present you with a new proposal tailored specifically for your needs.</p>

                        <div class="proposal-info">
                            <h3 style="margin-top: 0; color: #000437;">{{ $data['proposal']->title }}</h3>
                            <p><strong>Proposal ID:</strong> #{{ $data['proposal']->id }}</p>
                            <p><strong>Date:</strong> {{ $data['proposal']->created_at->format('F d, Y') }}</p>
                        </div>

                        <p>Please review the proposal details and let us know if you have any questions or need any clarifications.</p>

                        <div style="text-align: center; margin: 30px 0;">
                            <a target="_blank" href="{{ $proposal_url }}" class="button">
                                📄 View Full Proposal
                            </a>
                        </div>

                        <p>You can review, download, and approve the proposal by accessing your client portal.</p>

                        {{-- <p style="margin-top: 20px;">
                            Best regards,<br>
                            <strong>{{ $data['app_name']->value }} Team</strong>
                        </p> --}}
                    </div>

                    <!-- Footer -->
                    <div class="email-footer">
                        <p>&copy; {{ date('Y') }} <strong>{{ $data['app_name']->value }}.</strong> All rights reserved.</p>
                    </div>
                </div>
            </td>
        </tr>
    </table>
</body>
</html>
