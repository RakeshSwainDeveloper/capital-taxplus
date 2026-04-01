@extends('layouts.app')

@push('styles')
<style>
    .policy-hero {
        background: linear-gradient(145deg, #0f1c35, #0a1428);
        padding: 80px 0 60px;
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    .policy-hero::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background: radial-gradient(circle at top right, rgba(79, 70, 229, 0.15), transparent 50%);
        pointer-events: none;
    }
    .policy-title {
        font-weight: 800;
        color: #ffffff;
        margin-bottom: 15px;
        letter-spacing: -0.02em;
    }
    .last-updated {
        color: #94a3b8;
        font-size: 0.95rem;
        font-weight: 500;
    }
    .policy-content-section {
        padding: 50px 0;
        background-color: #fff;
    }
    .policy-container {
        max-width: 900px;
        margin: 0 auto;
        color: #4a5568;
        line-height: 1.8;
    }
    .policy-container h2 {
        color: #2c3e50;
        margin-top: 30px;
        margin-bottom: 15px;
        font-size: 1.5rem;
        font-weight: 600;
    }
    .policy-container h3 {
        color: #34495e;
        margin-top: 25px;
        margin-bottom: 10px;
        font-size: 1.25rem;
        font-weight: 600;
    }
    .policy-container p {
        margin-bottom: 1rem;
    }
    .policy-container ul {
        margin-bottom: 1rem;
        padding-left: 20px;
    }
    .policy-container li {
        margin-bottom: 8px;
    }
    .last-updated {
        color: #718096;
        font-size: 0.9rem;
    }
</style>
@endpush

@section('content')
<section class="policy-hero">
    <div class="container">
        <h1 class="policy-title">Terms & Conditions</h1>
        <!-- <p class="last-updated">Last Updated: {{ date('F d, Y') }}</p> -->
    </div>
</section>

<section class="policy-content-section">
    <div class="container policy-container">
        <h2>1. Acceptance of Terms</h2>
        <p>By accessing and using Capital Taxplus (the "Platform"), you accept and agree to be bound by these Terms and Conditions. If you do not agree to these terms, please do not use our services.</p>

        <h2>2. Services Description</h2>
        <p>Capital Taxplus provides tax consultancy, ITR filing, GST filing, and related financial services. All services are subject to availability and the accuracy of the information you provide to us.</p>
        
        <h2>3. User Obligations and Account</h2>
        <ul>
            <li>You must provide accurate, current, and complete information, including your mobile number and PAN/Aadhaar details, during registration and when requesting services.</li>
            <li>You are responsible for maintaining the confidentiality of your OTP and account information.</li>
            <li>You authorize Capital Taxplus to act as your representative for filing taxes to the respective government authorities.</li>
        </ul>

        <h2>4. Documentation and Accuracy</h2>
        <p>Capital Taxplus relies on the documents, financial records, and details provided by you. We do not audit your records and hold no responsibility for penalties or liabilities arising from inaccurate, false, or incomplete information supplied by you.</p>

        <h2>5. Fees and Payment</h2>
        <p>Service fees are outlined in our Pricing section or communicated upon assessing your needs. Payments are non-refundable once the service (e.g., ITR/GST filing) has been initiated or submitted to the government portal. Please refer to our Refund Policy for more details.</p>

        <h2>6. Limitation of Liability</h2>
        <p>While we strive to provide accurate and timely services, Capital Taxplus is not liable for delayed filings due to government portal downtime, technical issues, or missing documentation from the user. Our maximum liability is limited to the fees paid for the specific service in question.</p>

        <h2>7. Intellectual Property</h2>
        <p>All content, branding, and interfaces on the Capital Taxplus platform are the property of Capital Taxplus and are protected by applicable intellectual property laws.</p>

        <h2>8. Changes to Terms</h2>
        <p>We reserve the right to modify these Terms & Conditions at any time. Significant changes will be communicated via the Platform. Continued use of our services implies acceptance of the updated terms.</p>

        <h2>9. Contact Us</h2>
        <p>If you have any questions regarding these Terms, please contact us at:</p>
        <ul>
            <li>Email: <a href="mailto:support@capitaltaxplus.com">support@capitaltaxplus.com</a></li>
            <li>Phone: <a href="tel:+918926130200">+91 8926130200</a></li>
        </ul>
    </div>
</section>
@endsection 
