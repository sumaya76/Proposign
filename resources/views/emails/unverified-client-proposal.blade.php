<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Email - Proposal from {{ $data['app_name']->value }}</title>
    <style>
        /* Reset styling */
        body, table, td, a { -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; }
        table, td { mso-table-lspace: 0pt; mso-table-rspace: 0pt; }
        img { -ms-interpolation-mode: bicubic; }

        /* Basic styling */
        body { margin: 0; padding: 0; width: 100%; height: 100%; font-family: Arial, sans-serif; }
        .email-container { max-width: 600px; margin: 0 auto; background-color: #ffffff; border: 1px solid #717bff; padding: 20px; }
        .email-header { background: linear-gradient(135deg, #000437, #717bff); color: #ffffff; text-align: center; padding: 25px; }
        .email-header h1 { margin: 0; font-size: 24px; }
        .email-body { padding: 20px; font-size: 16px; color: #333333; }
        .email-body p { margin: 0 0 10px; line-height: 1.5; }
        .email-footer { text-align: center; font-size: 14px; color: #999999; padding: 20px; }
        .button { display: inline-block; padding: 12px 24px; background: linear-gradient(135deg, #28a745, #20c997); color: #ffffff !important; text-decoration: none; border-radius: 25px; font-weight: bold; }
        .verify-notice { background: linear-gradient(135deg, #fff3cd, #ffeaa7); padding: 20px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #ffc107; }
        .proposal-preview { background-color: #e3f2fd; padding: 15px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #2196f3; }
        .steps-box { background-color: #f8f9fa; padding: 20px; border-radius: 8px; margin: 20px 0; }
        .warning { color: #856404; font-weight: bold; }

        /* Responsive styling */
        @media screen and (max-width: 600px) {
            .email-container { width: 100%; padding: 10px; }
            .email-header, .email-body, .email-footer { padding: 15px; }
            .button { padding: 10px 18px; font-size: 14px; }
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
                        <p style="margin: 5px 0 0 0; font-size: 18px;">🎉 Your Proposal is Ready!</p>
                        <p style="margin: 5px 0 0 0; font-size: 14px;">Just one quick step to access it</p>
                    </div>

                    <!-- Body -->
                    <div class="email-body">
                        <h2>Hello, {{ trim(optional($data['proposal']->client)->first_name . ' ' . optional($data['proposal']->client)->last_name) }}!</h2>

                        <p>Great news! We have prepared a custom proposal for you and it's ready for your review.</p>

                        <div class="verify-notice">
                            <h3 style="margin-top: 0;" class="warning">🔐 Email Verification Required</h3>
                            <p>To ensure secure access to your proposal, please verify your email address first.</p>
                        </div>

                        <div class="proposal-preview">
                            <h3 style="margin-top: 0; color: #1976d2;">📋 {{ $data['proposal']->title }}</h3>
                            <p><strong>Proposal ID:</strong> #{{ $data['proposal']->id }}</p>
                            <p><strong>Date:</strong> {{ $data['proposal']->created_at->format('F d, Y') }}</p>
                        </div>

                        <div class="steps-box">
                            <h3 style="margin-top: 0; color: #000437;">⚡ Quick Email Verification (30 seconds)</h3>
                            <p><strong>Simple 3-step process:</strong></p>
                            <ol style="margin: 10px 0; padding-left: 20px;">
                                <li>Click the verification button below</li>
                                <li>Set your secure account password</li>
                                <li>You'll be automatically logged in and redirected to your proposal!</li>
                            </ol>
                        </div>

                        <div style="text-align: center; margin: 30px 0;">
                            <a target="_blank" href="{{ $proposal_url }}" class="button">
                                ✅ Verify Email & Access Proposal
                            </a>
                        </div>

                        <p><strong>What you'll get after verification:</strong></p>
                        <ul style="margin: 15px 0; padding-left: 20px;">
                            <li>🔒 Secure access to your complete proposal</li>
                            <li>📊 Personal client dashboard</li>
                            <li>📄 Download proposal as PDF</li>
                            <li>✍️ Digital signature capabilities</li>
                        </ul>

                        <p style="font-size: 14px; color: #666;"><em>⏰ This verification link expires in 48 hours for your security.</em></p>

                        {{-- <p style="margin-top: 20px;">
                            Best regards,<br>
                            <strong>{{ $data['app_name']->value }} Team</strong>
                        </p> --}}
                    </div>

                    <!-- Footer -->
                    <div class="email-footer">
                        <p>&copy; {{ date('Y') }} <strong>{{ $data['app_name']->value }}.</strong> All rights reserved.</p>
                        <p style="margin-top: 5px; font-size: 12px;">You are receiving this email regarding your proposal #{{ $data['proposal']->id }}.</p>
                    </div>
                </div>
            </td>
        </tr>
    </table>
</body>
</html>
