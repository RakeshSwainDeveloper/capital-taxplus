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
        <h1 class="policy-title">Privacy Policy</h1>
        <!-- <p class="last-updated">Last Updated: {{ date('F d, Y') }}</p> -->
    </div>
</section>

<section class="policy-content-section">
    <div class="container policy-container">
        <h2>1. Introduction</h2>
        <p>Capital Taxplus ("we," "our," or "us") is committed to protecting your privacy. This Privacy Policy explains how we collect, use, disclose, and safeguard your personal and financial information when you visit our website or use our tax consultancy services.</p>

        <h2>2. Information We Collect</h2>
        <p>To provide our services, we may collect the following types of information:</p>
        <ul>
            <li><strong>Personal Information:</strong> Name, mobile number, email address, date of birth, and communication records.</li>
            <li><strong>Tax & Financial Information:</strong> PAN card details, Aadhaar card details, bank account information, income details, Form 16, investment proofs, and other documents required for ITR or GST filing.</li>
            <li><strong>Technical Data:</strong> IP address, browser type, device identifiers, and usage data collected automatically when you visit our platform.</li>
        </ul>

        <h2>3. How We Use Your Information</h2>
        <p>We use your information exclusively for the following purposes:</p>
        <ul>
            <li>To prepare and file your Income Tax Returns (ITR) and GST Returns.</li>
            <li>To verify your identity using OTP authentication and prevent fraud.</li>
            <li>To communicate with you regarding your application status, queries, and tax deadlines.</li>
            <li>To process payments for our services.</li>
            <li>To improve our platform, services, and user experience.</li>
        </ul>

        <h2>4. Information Sharing and Disclosure</h2>
        <p>We take strict measures to keep your data confidential. We do not sell or rent your personal data to third parties. We may share your information only in the following scenarios:</p>
        <ul>
            <li><strong>Government Authorities:</strong> We share necessary details securely with the Income Tax Department and GST Network (GSTN) to process your filings.</li>
            <li><strong>Service Providers:</strong> Authorized third-party service providers (e.g., payment gateways, SMS gateways) who assist us in operating our platform, subject to strict confidentiality agreements.</li>
            <li><strong>Legal Requirements:</strong> If required by law, court order, or regulatory authorities.</li>
        </ul>

        <h2>5. Data Security</h2>
        <p>We implement robust industry-standard security measures, including encryption and secure servers, to protect your personal and financial data against unauthorized access, alteration, disclosure, or destruction. However, no data transmission over the internet can be guaranteed as 100% secure.</p>

        <h2>6. Document Retention</h2>
        <p>We retain your tax documents and personal data only for as long as necessary to fulfill the purposes outlined in this policy or as required by Indian tax laws. You may request the deletion of your account and documents, subject to our legal obligations to retain historical filing records.</p>

        <h2>7. User Rights</h2>
        <p>You have the right to review, update, and correct the personal information we hold about you. You may also withdraw your consent for us to process your data; however, this may prevent us from providing you with our core services.</p>

        <h2>8. Contact Us</h2>
        <p>If you have any concerns or questions regarding this Privacy Policy or how we handle your data, please contact our Data Protection Officer at:</p>
        <ul>
            <li>Email: <a href="mailto:support@capitaltaxplus.com">support@capitaltaxplus.com</a></li>
            <li>Phone: <a href="tel:+918926130200">+91 8926130200</a></li>
        </ul>

        <h2>9. Related Policies</h2>
        <p>For more information on our service terms and conditions, please visit:</p>
        <ul>
            <li><a href="{{ url('/refund-policy') }}" class="text-indigo-600 hover:underline">Refund & Cancellation Policy</a></li>
            <li><a href="{{ url('/cookies-policy') }}" class="text-indigo-600 hover:underline">Cookies Policy</a></li>
        </ul>
    </div>
</section>
@endsection
