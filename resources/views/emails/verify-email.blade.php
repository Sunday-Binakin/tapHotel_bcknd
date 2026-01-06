<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Georgia', 'Times New Roman', serif;
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            margin: 0;
            padding: 40px 20px;
            line-height: 1.6;
        }
        .email-wrapper {
            max-width: 650px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }
        .header {
            background: linear-gradient(135deg, #1a2238 0%, #2d4175 100%);
            padding: 40px 30px;
            text-align: center;
            position: relative;
        }
        .header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="50" cy="50" r="2" fill="%23ffffff" opacity="0.1"/></svg>') repeat;
        }
        .logo {
            color: #d4af37;
            font-size: 32px;
            font-weight: bold;
            letter-spacing: 3px;
            margin-bottom: 10px;
            position: relative;
            z-index: 2;
        }
        .tagline {
            color: #ffffff;
            font-size: 14px;
            opacity: 0.9;
            letter-spacing: 1px;
            position: relative;
            z-index: 2;
        }
        .content {
            padding: 50px 40px;
            color: #333333;
            text-align: center;
        }
        .verification-title {
            font-size: 28px;
            color: #1a2238;
            margin-bottom: 30px;
            font-weight: normal;
        }
        .verification-text {
            font-size: 16px;
            margin-bottom: 30px;
            color: #555555;
            text-align: left;
        }
        .verify-button {
            display: inline-block;
            background: linear-gradient(135deg, #d4af37 0%, #f4d03f 100%);
            color: #1a2238;
            padding: 18px 40px;
            text-decoration: none;
            border-radius: 50px;
            margin: 30px 0;
            font-weight: bold;
            font-size: 16px;
            letter-spacing: 1px;
            text-transform: uppercase;
            transition: all 0.3s ease;
            box-shadow: 0 8px 20px rgba(212, 175, 55, 0.3);
        }
        .verify-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 25px rgba(212, 175, 55, 0.4);
        }
        .url-section {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin: 30px 0;
            border-left: 4px solid #d4af37;
            text-align: left;
        }
        .url-label {
            font-size: 14px;
            color: #666;
            margin-bottom: 10px;
        }
        .url-link {
            word-break: break-all;
            font-family: 'Courier New', monospace;
            font-size: 12px;
            color: #1a2238;
            background: #ffffff;
            padding: 10px;
            border-radius: 4px;
            border: 1px solid #dee2e6;
        }
        .expiry-notice {
            background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%);
            border-radius: 8px;
            padding: 20px;
            margin: 30px 0;
            color: #856404;
            text-align: left;
        }
        .security-note {
            font-size: 14px;
            color: #666;
            font-style: italic;
            margin-top: 30px;
            text-align: left;
        }
        .footer {
            background: #1a2238;
            color: #ffffff;
            padding: 40px 30px;
            text-align: center;
        }
        .footer-content {
            margin-bottom: 20px;
        }
        .contact-info {
            font-size: 12px;
            opacity: 0.8;
            margin: 10px 0;
        }
        .copyright {
            font-size: 11px;
            opacity: 0.7;
            border-top: 1px solid #2d4175;
            padding-top: 20px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="email-wrapper">
        <div class="header">
            <div class="logo">TAPHOTEL</div>
            <div class="tagline">LUXURY • COMFORT • EXCELLENCE</div>
        </div>

        <div class="content">
            <h1 class="verification-title">Email Verification Required</h1>
            
            <p class="verification-text">
                Dear {{ $user->first_name }},
            </p>
            
            <p class="verification-text">
                Thank you for joining the TapHotel family. To complete your membership registration and ensure the security of your account, please verify your email address by clicking the button below.
            </p>

            <a href="{{ $verificationUrl }}" class="verify-button">Verify Email Address</a>

            <div class="url-section">
                <div class="url-label">Alternatively, you may copy and paste this link into your browser:</div>
                <div class="url-link">{{ $verificationUrl }}</div>
            </div>

            <div class="expiry-notice">
                <strong>Important:</strong> This verification link will expire in 24 hours for security purposes. Please complete your verification promptly to activate your membership benefits.
            </div>

            <p class="security-note">
                If you did not create a TapHotel account, please disregard this email. Your email address will not be added to our system without verification.
            </p>

            <p style="margin-top: 40px; font-style: italic; color: #666; text-align: left;">
                With warm regards,<br>
                <strong>The TapHotel Security Team</strong>
            </p>
        </div>

        <div class="footer">
            <div class="footer-content">
                <div class="contact-info">TapHotel International | Secure Account Management</div>
                <div class="contact-info">Email: security@taphotel.com | Phone: +1 (555) 123-4567</div>
                <div class="contact-info">24/7 Account Support | Premium Locations Worldwide</div>
            </div>
            
            <div class="copyright">
                &copy; {{ date('Y') }} TapHotel International. All rights reserved.<br>
                This is an automated security email for account verification.
            </div>
        </div>
    </div>
</body>
</html>
