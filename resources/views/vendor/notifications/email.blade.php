<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $subject ?? 'FutureTech Funders Notification' }}</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        .header {
            background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: 700;
        }
        .header p {
            margin: 10px 0 0 0;
            opacity: 0.9;
            font-size: 16px;
        }
        .content {
            padding: 40px 30px;
        }
        .greeting {
            font-size: 20px;
            font-weight: 600;
            color: #dc2626;
            margin-bottom: 20px;
        }
        .message {
            font-size: 16px;
            line-height: 1.8;
            margin-bottom: 25px;
        }
        .highlight-box {
            background: #f8f9fa;
            border-left: 4px solid #dc2626;
            padding: 20px;
            margin: 25px 0;
            border-radius: 0 8px 8px 0;
        }
        .highlight-box h3 {
            margin: 0 0 15px 0;
            color: #dc2626;
            font-size: 18px;
        }
        .highlight-box ul {
            margin: 0;
            padding-left: 20px;
        }
        .highlight-box li {
            margin-bottom: 8px;
            color: #555;
        }
        .project-details {
            background: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 8px;
            padding: 20px;
            margin: 25px 0;
        }
        .project-details h3 {
            margin: 0 0 15px 0;
            color: #dc2626;
            font-size: 18px;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding: 8px 0;
            border-bottom: 1px solid #e9ecef;
        }
        .detail-row:last-child {
            border-bottom: none;
        }
        .detail-label {
            font-weight: 600;
            color: #555;
        }
        .detail-value {
            color: #333;
        }
        .cta-button {
            display: inline-block;
            background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%);
            color: white;
            text-decoration: none;
            padding: 15px 30px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 16px;
            margin: 25px 0;
            text-align: center;
            box-shadow: 0 4px 15px rgba(220, 38, 38, 0.3);
        }
        .footer {
            background: #f8f9fa;
            padding: 30px;
            text-align: center;
            border-top: 1px solid #e9ecef;
        }
        .footer p {
            margin: 0;
            color: #666;
            font-size: 14px;
        }
        .social-links {
            margin-top: 20px;
        }
        .social-links a {
            display: inline-block;
            margin: 0 10px;
            color: #dc2626;
            text-decoration: none;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🚀 FutureTech Funders</h1>
            <p>Empowering Student Innovation</p>
        </div>
        
        <div class="content">
            <div class="greeting">{{ $greeting ?? 'Hello!' }}</div>
            
            <div class="message">
                {{ $introLines[0] ?? 'Your project has been successfully created!' }}
            </div>
            
            @if(isset($introLines[1]))
                <div class="message">
                    {{ $introLines[1] }}
                </div>
            @endif
            
            @if(isset($actionText) && isset($actionUrl))
                <div style="text-align: center;">
                    <a href="{{ $actionUrl }}" class="cta-button">
                        {{ $actionText }}
                    </a>
                </div>
            @endif
            
            @if(isset($outroLines))
                @foreach($outroLines as $line)
                    <div class="message">
                        {!! $line !!}
                    </div>
                @endforeach
            @endif
            
            @if(isset($salutation))
                <div class="message" style="margin-top: 30px;">
                    {!! $salutation !!}
                </div>
            @endif
        </div>
        
        <div class="footer">
            <p>© {{ date('Y') }} FutureTech Funders. All rights reserved.</p>
            <p>This email was sent to you because you created a project on our platform.</p>
            <div class="social-links">
                <a href="#">LinkedIn</a>
                <a href="#">Twitter</a>
                <a href="#">GitHub</a>
            </div>
        </div>
    </div>
</body>
</html>






