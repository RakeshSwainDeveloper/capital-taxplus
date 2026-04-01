<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f7f6;
            color: #333333;
            line-height: 1.6;
        }
        .container {
            max-width: 600px;
            margin: 20px auto;
            background-color: #ffffff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #0057ff;
            padding-bottom: 15px;
            margin-bottom: 25px;
            padding-top: 5px;
        }
        .header img {
            max-width: 140px;
            height: auto;
            border-radius: 8px;
        }
        .otp-box {
            background-color: #eef4ff;
            border: 1px dashed #0057ff;
            text-align: center;
            padding: 15px;
            font-size: 24px;
            font-weight: bold;
            color: #0057ff;
            letter-spacing: 5px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .footer {
            text-align: center;
            font-size: 12px;
            color: #777777;
            margin-top: 20px;
            border-top: 1px solid #eeeeee;
            padding-top: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <img src="{{ $message->embed(public_path('images/logoMail.png')) }}" alt="Capital Taxplus Logo" style="display:block; margin: 0 auto; max-width: 140px; height: auto;">
        </div>
        <p>Hello,</p>
        <p>You requested an OTP to securely log in to your Capital Taxplus account. Please use the following code:</p>
        
        <div class="otp-box">
            {{ $otp }}
        </div>
        
        <p>This code is valid for 5 minutes. If you did not request this, please ignore this email.</p>
        
        <div class="footer">
            &copy; {{ date('Y') }} Capital Taxplus. All rights reserved.
        </div>
    </div>
</body>
</html>
