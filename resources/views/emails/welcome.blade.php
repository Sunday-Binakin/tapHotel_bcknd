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
        }
        .greeting {
            font-size: 24px;
            color: #1a2238;
            margin-bottom: 30px;
            font-weight: normal;
        }
        .welcome-text {
            font-size: 16px;
            margin-bottom: 30px;
            color: #555555;
        }
        .services-section {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-radius: 8px;
            padding: 30px;
            margin: 30px 0;
            border-left: 4px solid #d4af37;
        }
        .services-title {
            color: #1a2238;
            font-size: 18px;
            margin-bottom: 20px;
            font-weight: bold;
        }
        .services-list {
            list-style: none;
            margin: 0;
            padding: 0;
        }
        .services-list li {
            padding: 8px 0;
            color: #555555;
            position: relative;
            padding-left: 25px;
        }
        .services-list li::before {
            content: '✓';
            position: absolute;
            left: 0;
            color: #d4af37;
            font-weight: bold;
        }
        .account-details {
            background: #ffffff;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            padding: 25px;
            margin: 30px 0;
        }
        .account-title {
            color: #1a2238;
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 15px;
        }
        .detail-item {
            padding: 5px 0;
            color: #555555;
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
        .social-links {
            margin: 20px 0;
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
            <h1 class="greeting">Welcome, {{ $user->first_name }}</h1>
            
            <p class="welcome-text">
                It is our absolute pleasure to welcome you to the TapHotel family. Your membership has been successfully activated, granting you access to our world-class hospitality services and exclusive guest privileges.
            </p>

            <div class="services-section">
                <h2 class="services-title">Your Exclusive Member Benefits</h2>
                <ul class="services-list">
                    <li>Priority reservations at all TapHotel properties worldwide</li>
                    <li>Complimentary room upgrades subject to availability</li>
                    <li>24/7 concierge services and personalized assistance</li>
                    <li>Access to exclusive member rates and seasonal offers</li>
                    <li>Seamless booking management through your personal dashboard</li>
                    <li>Loyalty points program with premium rewards</li>
                </ul>
            </div>

            <div class="account-details">
                <h3 class="account-title">Account Information</h3>
                <div class="detail-item"><strong>Full Name:</strong> {{ $user->first_name }} {{ $user->last_name }}</div>
                <div class="detail-item"><strong>Email Address:</strong> {{ $user->email }}</div>
                @if ($user->phone)
                    <div class="detail-item"><strong>Contact Number:</strong> {{ $user->phone }}</div>
                @endif
                <div class="detail-item"><strong>Membership Status:</strong> Active</div>
            </div>

            <p class="welcome-text">
                Should you require any assistance or have questions about your membership, our dedicated guest relations team is available 24/7 to ensure your experience exceeds expectations.
            </p>

            <p style="margin-top: 40px; font-style: italic; color: #666;">
                With warm regards,<br>
                <strong>The TapHotel Guest Relations Team</strong>
            </p>
        </div>

        <div class="footer">
            <div class="footer-content">
                <div class="contact-info">TapHotel International | Luxury Hospitality Redefined</div>
                <div class="contact-info">Email: concierge@taphotel.com | Phone: +1 (555) 123-4567</div>
                <div class="contact-info">24/7 Guest Services | Premium Locations Worldwide</div>
            </div>
            
            <div class="copyright">
                &copy; {{ date('Y') }} TapHotel International. All rights reserved.<br>
                This email was sent to a registered TapHotel member.
            </div>
        </div>
    </div>
</body>
</html>
