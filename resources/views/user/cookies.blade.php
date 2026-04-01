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
        <h1 class="policy-title">Cookies Policy</h1>
        <p class="last-updated">Last Updated: {{ date('F d, Y') }}</p>
    </div>
</section>

<section class="policy-content-section">
    <div class="container policy-container">
        <h2>1. What Are Cookies?</h2>
        <p>Cookies are small text files that are stored on your device (computer, tablet, or mobile) when you visit a website. They are widely used to make websites work more efficiently and provide information to the website owners.</p>

        <h2>2. How We Use Cookies</h2>
        <p>Capital Taxplus uses cookies for the following purposes:</p>
        <ul>
            <li><strong>Essential Cookies:</strong> These are necessary for the website to function properly, such as maintaining your session and authentication.</li>
            <li><strong>Performance Cookies:</strong> These help us understand how visitors interact with our website by collecting information anonymously.</li>
            <li><strong>Functionality Cookies:</strong> These allow the website to remember choices you make (such as your language or region) to provide enhanced features.</li>
        </ul>

        <h2>3. Managing Cookies</h2>
        <p>Most web browsers allow you to control cookies through their settings preferences. However, if you limit the ability of websites to set cookies, you may worsen your overall user experience, as it will no longer be personalized to you. It may also stop you from saving customized settings like login information.</p>

        <h2>4. Changes to This Cookies Policy</h2>
        <p>We may update our Cookies Policy from time to time. We will notify you of any changes by posting the new Cookies Policy on this page.</p>

        <h2>5. Contact Us</h2>
        <p>If you have any questions about our use of cookies, please contact us at:</p>
        <ul>
            <li>Email: <a href="mailto:support@capitaltaxplus.com">support@capitaltaxplus.com</a></li>
        </ul>
    </div>
</section>
@endsection
