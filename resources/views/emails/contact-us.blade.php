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
        .details-box {
            background-color: #f9f9f9;
            border: 1px solid #eeeeee;
            padding: 20px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            background-color: #fff8e1;
            color: #f57f17;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .details-row {
            margin-bottom: 10px;
            border-bottom: 1px solid #f1f1f1;
            padding-bottom: 5px;
            display: table;
            width: 100%;
        }
        .details-label {
            font-weight: bold;
            color: #555555;
            width: 120px;
            display: table-cell;
            vertical-align: top;
        }
        .details-value {
            display: table-cell;
            vertical-align: top;
            word-break: break-all;
        }
        .footer {
            text-align: center;
            font-size: 12px;
            color: #777777;
            margin-top: 20px;
            border-top: 1px solid #eeeeee;
            padding-top: 10px;
        }
        @media only screen and (max-width: 480px) {
            .container {
                width: 95% !important;
                margin: 10px auto !important;
                padding: 15px !important;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <img src="{{ $message->embed(public_path('images/logoMail.png')) }}" alt="Capital Taxplus Logo">
        </div>
        
        <h2>New Contact Inquiry</h2>
        <p>You have received a new message through the Contact Us form. Here are the details:</p>
        
        <div class="details-box">
            <div class="details-row">
                <span class="details-label">Name:</span>
                <span class="details-value">{{ $contactData['name'] }}</span>
            </div>
            <div class="details-row">
                <span class="details-label">Email:</span>
                <span class="details-value">{{ $contactData['email'] }}</span>
            </div>
            <div class="details-row">
                <span class="details-label">Mobile:</span>
                <span class="details-value">{{ $contactData['mobile'] }}</span>
            </div>
            <div class="details-row">
                <span class="details-label">Subject:</span>
                <span class="details-value">{{ $contactData['subject'] }}</span>
            </div>
            <div class="details-row">
                <span class="details-label">Message:</span>
                <span class="details-value">{{ $contactData['message'] }}</span>
            </div>
        </div>
        
        <p>You can reply directly to this email to contact the sender.</p>
        
        <div class="footer">
            &copy; {{ date('Y') }} Capital Taxplus. All rights reserved.
        </div>
    </div>
</body>
</html>
