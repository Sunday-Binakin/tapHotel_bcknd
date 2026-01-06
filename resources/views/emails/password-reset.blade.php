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
        .reset-title {
            font-size: 28px;
            color: #1a2238;
            margin-bottom: 30px;
            font-weight: normal;
        }
        .reset-text {
            font-size: 16px;
            margin-bottom: 30px;
            color: #555555;
            text-align: left;
        }
        .reset-button {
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
        .reset-button:hover {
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
        .security-warning {
            background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%);
            border-left: 4px solid #d4af37;
            border-radius: 8px;
            padding: 25px;
            margin: 30px 0;
            color: #721c24;
            text-align: left;
        }
        .warning-title {
            font-weight: bold;
            color: #1a2238;
            margin-bottom: 10px;
            font-size: 16px;
        }
        .security-tips {
            background: #f1f3f4;
            border-radius: 8px;
            padding: 20px;
            margin: 30px 0;
            text-align: left;
            color: #555;
        }
        .tips-title {
            font-weight: bold;
            color: #1a2238;
            margin-bottom: 15px;
        }
        .tips-list {
            list-style: none;
            margin: 0;
            padding: 0;
        }
        .tips-list li {
            padding: 5px 0;
            position: relative;
            padding-left: 20px;
        }
        .tips-list li::before {
            content: '•';
            position: absolute;
            left: 0;
            color: #d4af37;
            font-weight: bold;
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
            <h1 class="reset-title">Password Reset Request</h1>
            
            <p class="reset-text">
                Dear {{ $userName }},
            </p>
            
            <p class="reset-text">
                We have received a request to reset the password for your TapHotel account. To proceed with creating a new secure password, please click the button below within the next hour.
            </p>

            <a href="{{ $resetUrl }}" class="reset-button">Reset My Password</a>

            <div class="url-section">
                <div class="url-label">If the button doesn't work, copy and paste this secure link into your browser:</div>
                <div class="url-link">{{ $resetUrl }}</div>
            </div>

            <div class="security-warning">
                <div class="warning-title">Critical Security Information</div>
                <p style="margin: 0;">This password reset link will expire in <strong>1 hour</strong> for your security. If you did not request this password reset, please contact our security team immediately at security@taphotel.com or call +1 (555) 123-4567.</p>
            </div>

            <div class="security-tips">
                <div class="tips-title">Password Security Best Practices:</div>
                <ul class="tips-list">
                    <li>Never share your password reset link with anyone</li>
                    <li>Create a strong password with at least 8 characters</li>
                    <li>Use a combination of letters, numbers, and special characters</li>
                    <li>Avoid using personal information in your password</li>
                    <li>Consider enabling two-factor authentication for added security</li>
                </ul>
            </div>

            <p style="margin-top: 40px; font-style: italic; color: #666; text-align: left;">
                If you need immediate assistance, our security team is available 24/7.<br><br>
                With regards,<br>
                <strong>The TapHotel Security Team</strong>
            </p>
        </div>

        <div class="footer">
            <div class="footer-content">
                <div class="contact-info">TapHotel International | Account Security Division</div>
                <div class="contact-info">Email: security@taphotel.com | Phone: +1 (555) 123-4567</div>
                <div class="contact-info">24/7 Security Support | Fraud Prevention Hotline</div>
            </div>
            
            <div class="copyright">
                &copy; {{ date('Y') }} TapHotel International. All rights reserved.<br>
                This is an automated security email for password reset verification.
            </div>
        </div>
    </div>
</body>
</html>
