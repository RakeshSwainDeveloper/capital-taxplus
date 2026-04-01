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
        <h1 class="policy-title">Refund & Cancellation Policy</h1>
        <p class="last-updated">Last Updated: {{ date('F d, Y') }}</p>
    </div>
</section>

<section class="policy-content-section">
    <div class="container policy-container">
        <h2>1. Overview</h2>
        <p>At Capital Taxplus, we strive to provide seamless and professional tax filing and consultancy services. This Refund & Cancellation Policy outlines the conditions under which a refund may be provided for the services purchased on our platform.</p>

        <h2>2. Cancellation Policy</h2>
        <ul>
            <li><strong>Before Work Commencement:</strong> If you place a request for a service (e.g., ITR filing, GST registration) but cancel your request before our team has begun processing your application or assessing your documents, you are eligible for a full refund minus any payment gateway processing fees.</li>
            <li><strong>After Work Commencement:</strong> Once our tax experts have commenced work on your application, reviewed your uploaded documents, or initiated the computation process, cancellation is no longer possible, and no refund will be provided.</li>
        </ul>

        <h2>3. Refund Policy</h2>
        <h3>3.1 Non-Refundable Scenarios</h3>
        <p>Refunds will <strong>not</strong> be issued under the following circumstances:</p>
        <ul>
            <li>The tax return (ITR/GST) has already been successfully filed or submitted to the government portal.</li>
            <li>The filing is delayed or rejected due to inaccurate, missing, or false information/documents provided by the user.</li>
            <li>The user changes their mind after the professional service has been rendered or the initial consultation has taken place.</li>
            <li>Delays caused by government portal downtimes, maintenance, or technical issues beyond our control.</li>
        </ul>

        <h3>3.2 Eligible Scenarios for Refund</h3>
        <p>A partial or full refund may be issued if:</p>
        <ul>
            <li>We are unable to file your return due to an error on our part and the statutory deadline cannot be met as a result.</li>
            <li>We decline or are unable to process your application after payment has been received (e.g., assessing the case is outside our scope of service).</li>
            <li>Duplicate payments are made accidentally for the same service.</li>
        </ul>

        <h2>4. Refund Processing</h2>
        <p>If you believe you are entitled to a refund based on this policy:</p>
        <ul>
            <li>Please submit a formal refund request to <a href="mailto:support@capitaltaxplus.com">support@capitaltaxplus.com</a> including your application ID, payment receipt, and reason for the request.</li>
            <li>Our team will review your request within 5-7 business days.</li>
            <li>If approved, the refund will be credited back to the original method of payment (e.g., Bank Account, Credit Card) within 7-14 business days, depending on your bank's processing times.</li>
        </ul>

        <h2>5. Offline Payments</h2>
        <p>For services requiring offline payments or NEFT/IMPS transfers, the same refund and cancellation terms apply. Refunds for offline payments will require the user to provide correct bank account details for the reverse transfer.</p>

        <h2>6. Contact Us</h2>
        <p>If you have any questions regarding your payment or our Refund Policy, please get in touch with our billing department:</p>
        <ul>
            <li>Email: <a href="mailto:support@capitaltaxplus.com">support@capitaltaxplus.com</a></li>
            <li>Phone: <a href="tel:+918926130200">+91 8926130200</a></li>
        </ul>
    </div>
</section>
@endsection
