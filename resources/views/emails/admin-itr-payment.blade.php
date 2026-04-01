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
            background-color: #e8f5e9;
            color: #2e7d32;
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
            width: 150px;
            display: table-cell;
            vertical-align: top;
        }
        .details-value {
            display: table-cell;
            vertical-align: top;
            word-break: break-all;
        }
        .doc-list {
            margin: 10px 0;
            padding-left: 20px;
        }
        .doc-list li {
            padding: 4px 0;
            color: #444;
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
            <img src="{{ $message->embed(public_path('images/logoMail.png')) }}" alt="Capital Tax Plus Logo">
        </div>

        <h2>New ITR Payment Request</h2>
        <p>A user has clicked <strong>Pay Now</strong> for their ITR filing. Here are the complete details:</p>

        <div class="details-box">
            <div class="details-row">
                <span class="details-label">Application ID:</span>
                <span class="details-value">#{{ $application->id }}</span>
            </div>
            <div class="details-row">
                <span class="details-label">Plan Type:</span>
                <span class="details-value">{{ $application->plan->source_type ?? 'N/A' }}</span>
            </div>
            <div class="details-row">
                <span class="details-label">Plan Name:</span>
                <span class="details-value">{{ $application->plan->income_source ?? 'N/A' }}</span>
            </div>
            <div class="details-row">
                <span class="details-label">Amount:</span>
                <span class="details-value">₹{{ number_format($application->total_price, 0) }}</span>
            </div>
            <div class="details-row">
                <span class="details-label">Document Method:</span>
                <span class="details-value">{{ $application->document_method ?? 'N/A' }}</span>
            </div>
            <div class="details-row">
                <span class="details-label">User Name:</span>
                <span class="details-value">{{ $application->user->name ?? 'N/A' }}</span>
            </div>
            <div class="details-row">
                <span class="details-label">User Email/Mobile:</span>
                <span class="details-value">{{ $application->user->mobile ?? $application->user->email ?? 'N/A' }}</span>
            </div>
            <div class="details-row">
                <span class="details-label">Status:</span>
                <span class="details-value"><span class="status-badge">Payment Requested</span></span>
            </div>
        </div>

        @if(!empty($documentNames))
        <h3>Uploaded Documents</h3>
        <p style="color:#555; font-size:14px;">The following documents are attached to this email:</p>
        <ol class="doc-list">
            @foreach($documentNames as $docName)
            <li>{{ $docName }}</li>
            @endforeach
        </ol>
        @else
        <p style="color:#999; font-style:italic;">No documents were uploaded by the user.</p>
        @endif

        <p>Please log in to the admin panel to manage this request and contact the customer to complete payment.</p>

        <div class="footer">
            &copy; {{ date('Y') }} Capital Taxplus. All rights reserved.
        </div>
    </div>
</body>
</html>
