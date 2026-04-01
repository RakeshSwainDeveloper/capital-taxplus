@extends('layouts.app')

@push('styles')
<style>
    /* ========== PAGE BACKGROUND ========== */
    .gst-page {
        background: linear-gradient(135deg, #f0f4ff 0%, #e8f8f5 100%);
        font-family: 'Inter', sans-serif;
    }

    /* ========== HERO SECTION ========== */
    .gst-hero {
        background: linear-gradient(135deg, #016b69 0%, #009bc0 60%, #00c2a8 100%);
        padding: 100px 0 90px;
        position: relative;
        overflow: hidden;
    }

    .gst-hero::before,
    .gst-hero::after {
        content: '';
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.06);
        pointer-events: none;
    }

    .gst-hero::before {
        width: 400px; height: 400px;
        top: -150px; right: -100px;
    }

    .gst-hero::after {
        width: 250px; height: 250px;
        bottom: -80px; left: 50px;
    }

    .hero-glass-box {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(16px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 24px;
        padding: 50px 60px;
        display: inline-block;
        position: relative;
        z-index: 1;
        animation: floatIn 1s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        box-shadow: 0 8px 40px rgba(0, 0, 0, 0.1);
    }

    @keyframes floatIn {
        from { opacity: 0; transform: translateY(40px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .gst-hero h1 {
        font-size: 3rem;
        font-weight: 900;
        background: linear-gradient(90deg, #ffffff, #a7f3d0);
        background-clip: text;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        margin-bottom: 16px;
    }

    .gst-hero p {
        font-size: 1.2rem;
        color: rgba(255, 255, 255, 0.88);
        margin-bottom: 30px;
    }

    .btn-hero-gst {
        background: linear-gradient(135deg, #00c2a8, #007bff);
        color: #fff;
        padding: 15px 40px;
        border-radius: 30px;
        font-weight: 700;
        font-size: 1.1rem;
        text-decoration: none;
        display: inline-block;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
        transition: all 0.3s ease;
    }

    .btn-hero-gst:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.25);
        color: #fff;
    }

    /* ========== SECTION HEADERS ========== */
    .gst-section-title {
        font-size: 2.5rem;
        font-weight: 900;
        background: linear-gradient(90deg, #016b69, #009bc0);
        background-clip: text;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        margin-bottom: 12px;
    }

    .gst-section-divider {
        width: 80px;
        height: 5px;
        background: linear-gradient(90deg, #00a38d, #009bc0);
        border-radius: 4px;
        margin: 0 auto 16px;
        box-shadow: 0 2px 10px rgba(0, 163, 141, 0.3);
    }

    /* ========== SERVICE PLAN CARDS ========== */
    .plans-section {
        background: linear-gradient(135deg, #f0f9f8 0%, #e8f5ff 100%);
        padding: 90px 0;
    }

    .gst-card {
        background: rgba(255, 255, 255, 0.97);
        backdrop-filter: blur(10px);
        border-radius: 22px !important;
        border: 1px solid rgba(0, 163, 141, 0.12) !important;
        border-top: 6px solid #00a38d !important;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1) !important;
        position: relative;
        overflow: hidden;
    }

    .gst-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 100%;
        background: linear-gradient(135deg, rgba(0, 163, 141, 0.03), transparent);
        pointer-events: none;
    }

    .gst-card:hover {
        transform: translateY(-14px) !important;
        box-shadow: 0 25px 50px rgba(0, 163, 141, 0.15) !important;
        border-top-color: #007bff !important;
    }

    .gst-card-body {
        display: flex;
        flex-direction: column;
        height: 100%;
        padding: 36px 30px;
    }

    .gst-icon-bubble {
        width: 64px;
        height: 64px;
        border-radius: 18px;
        background: linear-gradient(135deg, rgba(0, 163, 141, 0.12), rgba(0, 155, 192, 0.12));
        border: 1px solid rgba(0, 163, 141, 0.2);
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 20px;
        transition: transform 0.3s ease;
    }

    .gst-card:hover .gst-icon-bubble {
        transform: scale(1.1) rotate(5deg);
    }

    .gst-card h4 {
        font-size: 1.25rem;
        font-weight: 800;
        color: #1e3a4a;
        margin-bottom: 12px;
        line-height: 1.3;
    }

    .gst-card p.text-muted {
        font-size: 0.95rem;
        line-height: 1.65;
        color: #64748b !important;
        margin-bottom: 20px;
    }

    .gst-card ul {
        list-style: none;
        padding: 0;
        margin-bottom: 24px;
        flex-grow: 1;
    }

    .gst-card ul li {
        font-size: 0.92rem;
        color: #475569;
        padding: 8px 0;
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .gst-card ul li:last-child { border-bottom: none; }

    .gst-price {
        font-size: 2.2rem;
        font-weight: 900;
        margin-bottom: 24px;
        background: linear-gradient(90deg, #016b69, #00a38d);
        background-clip: text;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .btn-gst-select {
        display: block;
        width: 100%;
        padding: 14px;
        border-radius: 30px;
        background: linear-gradient(135deg, #00a38d, #009bc0);
        color: #fff;
        font-weight: 700;
        font-size: 1rem;
        text-align: center;
        border: none;
        cursor: pointer;
        box-shadow: 0 5px 15px rgba(0, 163, 141, 0.3);
        transition: all 0.3s ease;
        text-decoration: none;
        margin-top: auto;
    }

    .btn-gst-select:hover {
        background: linear-gradient(135deg, #007bff, #00a38d);
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0, 163, 141, 0.4);
        color: #fff;
    }

    /* ========== DOCUMENTS SECTION ========== */
    .docs-section {
        background: #ffffff;
        padding: 90px 0;
    }

    .doc-card {
        background: #ffffff;
        border-radius: 20px;
        padding: 36px 30px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
        border: 1px solid rgba(0, 0, 0, 0.05);
        border-left: 6px solid #007bff;
        transition: all 0.4s ease;
        height: 100%;
    }

    .doc-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 45px rgba(0, 123, 255, 0.1);
        border-left-color: #00a38d;
    }

    .doc-card h5 {
        font-size: 1.1rem;
        font-weight: 800;
        color: #1e3a8a;
        margin-bottom: 20px;
    }

    .doc-card ul {
        padding-left: 0;
        list-style: none;
        margin: 0;
    }

    .doc-card ul li {
        color: #475569;
        font-size: 0.95rem;
        padding: 9px 0;
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        display: flex;
        align-items: flex-start;
        gap: 10px;
        line-height: 1.5;
    }

    .doc-card ul li:last-child { border-bottom: none; }

    .doc-card ul li::before {
        content: '✓';
        color: #00a38d;
        font-weight: 900;
        flex-shrink: 0;
        margin-top: 1px;
    }

    /* ========== CTA SECTION ========== */
    .gst-cta {
        background: linear-gradient(135deg, #016b69 0%, #009bc0 60%, #00c2a8 100%);
        padding: 90px 0;
        position: relative;
        overflow: hidden;
    }

    .gst-cta::before {
        content: '';
        position: absolute;
        width: 350px; height: 350px;
        border-radius: 50%;
        background: rgba(255,255,255,0.05);
        top: -120px; right: -80px;
        pointer-events: none;
    }

    .gst-cta h2 {
        font-size: 2.8rem;
        font-weight: 900;
        color: #fff;
        margin-bottom: 16px;
    }

    .gst-cta p {
        font-size: 1.15rem;
        color: rgba(255, 255, 255, 0.85);
        margin-bottom: 40px;
        max-width: 620px;
        margin-left: auto;
        margin-right: auto;
        line-height: 1.7;
    }

    .btn-cta-primary {
        background: rgba(255, 255, 255, 0.15);
        color: #fff;
        padding: 15px 36px;
        border-radius: 30px;
        font-weight: 700;
        font-size: 1rem;
        border: 1px solid rgba(255, 255, 255, 0.3);
        text-decoration: none;
        display: inline-block;
        backdrop-filter: blur(8px);
        transition: all 0.3s ease;
    }

    .btn-cta-primary:hover {
        background: rgba(255, 255, 255, 0.25);
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        color: #fff;
    }

    .btn-cta-outline {
        background: transparent;
        color: #fff;
        padding: 15px 36px;
        border-radius: 30px;
        font-weight: 700;
        font-size: 1rem;
        border: 2px solid rgba(255, 255, 255, 0.5);
        text-decoration: none;
        display: inline-block;
        transition: all 0.3s ease;
    }

    .btn-cta-outline:hover {
        background: rgba(255, 255, 255, 0.15);
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        color: #fff;
    }
</style>
@endpush

@section('content')
<div class="gst-page">

<!-- ======================== HERO SECTION ======================== -->
<section class="gst-hero text-center">
    <div class="container">
        <div class="hero-glass-box">
            <h1>Your GST Compliance Partner</h1>
            <p>Seamless registration, timely filing, and expert consultation<br>for Goods and Services Tax.</p>
            <a href="#plans" class="btn-hero-gst">Explore GST Plans &darr;</a>
        </div>
    </div>
</section>

<!-- ======================== SERVICE PLANS ======================== -->
<section id="plans" class="plans-section">
    <div class="container">

        <div class="text-center mb-5">
            <h2 class="gst-section-title">Our GST Service Plans</h2>
            <div class="gst-section-divider"></div>
            <p class="text-muted mt-3" style="max-width:640px;margin:auto;font-size:1.05rem;line-height:1.7;">
                Choose the plan that best fits your business needs. Our tax experts are ready to guide you every step of the way.
            </p>
        </div>

        <div class="row g-4 justify-content-center">

            <!-- GST Registration -->
            <div class="col-md-4">
                <div class="card border-0 h-100 gst-card">
                    <div class="gst-card-body">
                        <div class="gst-icon-bubble">
                            <img src="https://cdn-icons-png.flaticon.com/512/921/921347.png" width="36" alt="GST Registration">
                        </div>
                        <h4>GST Registration</h4>
                        <p class="text-muted">
                            Obtain your GSTIN quickly and efficiently. Required for all eligible businesses looking to comply with law.
                        </p>
                        <ul>
                            <li>✔ New GSTIN Application</li>
                            <li>✔ Verification & Follow-up</li>
                            <li>✔ Document Checklist Support</li>
                        </ul>
                        <div class="gst-price">₹ 1,999</div>
                        <a href="#" class="btn-gst-select">Select Plan</a>
                    </div>
                </div>
            </div>

            <!-- Quarterly Filing -->
            <div class="col-md-4">
                <div class="card border-0 h-100 gst-card" style="border-top-color: #007bff !important;">
                    <div class="gst-card-body">
                        <div class="gst-icon-bubble" style="background: linear-gradient(135deg, rgba(0,123,255,0.1), rgba(0,180,255,0.1)); border-color: rgba(0,123,255,0.2);">
                            <img src="https://cdn-icons-png.flaticon.com/512/2989/2989849.png" width="36" alt="Quarterly Filing">
                        </div>
                        <h4>Quarterly Filing (GSTR-3B & GSTR-1)</h4>
                        <p class="text-muted">
                            Ideal for businesses opting for Quarterly Return Filing and Monthly Payment (QRMP scheme).
                        </p>
                        <ul>
                            <li>✔ 4 × GSTR-3B Filings</li>
                            <li>✔ 4 × GSTR-1 Filings</li>
                            <li>✔ Monthly Dedicated Support</li>
                        </ul>
                        <div class="gst-price" style="background: linear-gradient(90deg, #0056b3, #007bff); background-clip: text; -webkit-background-clip: text;">₹ 4,999 / Year</div>
                        <a href="#" class="btn-gst-select" style="background: linear-gradient(135deg, #007bff, #00b4ff);">Select Plan</a>
                    </div>
                </div>
            </div>

            <!-- Annual Compliance -->
            <div class="col-md-4">
                <div class="card border-0 h-100 gst-card" style="border-top-color: #8b5cf6 !important;">
                    <div class="gst-card-body">
                        <div class="gst-icon-bubble" style="background: linear-gradient(135deg, rgba(139,92,246,0.1), rgba(167,139,250,0.1)); border-color: rgba(139,92,246,0.2);">
                            <img src="https://cdn-icons-png.flaticon.com/512/1828/1828884.png" width="36" alt="Annual Compliance">
                        </div>
                        <h4>Comprehensive Annual Compliance</h4>
                        <p class="text-muted">
                            Full package including monthly/quarterly filings and annual reconciliation for complete peace of mind.
                        </p>
                        <ul>
                            <li>✔ Monthly / Quarterly Filings</li>
                            <li>✔ Annual Reconciliation (GSTR-9)</li>
                            <li>✔ Dedicated Tax Expert</li>
                        </ul>
                        <div class="gst-price" style="background: linear-gradient(90deg, #7c3aed, #8b5cf6); background-clip: text; -webkit-background-clip: text;">Custom Quote</div>
                        <a href="#" class="btn-gst-select" style="background: linear-gradient(135deg, #7c3aed, #8b5cf6);">Request Quote</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>


<!-- ======================== DOCUMENTS REQUIRED ======================== -->
<section class="docs-section">
    <div class="container">

        <div class="text-center mb-5">
            <h2 class="gst-section-title">Documents Required</h2>
            <div class="gst-section-divider"></div>
            <p class="text-muted mt-3" style="max-width:680px;margin:auto;font-size:1.05rem;line-height:1.7;">
                To start any GST service, please be ready with the following documents. The exact requirements may vary based on your service choice.
            </p>
        </div>

        <div class="row g-4 justify-content-center mt-2">

            <!-- Business Identity Proof -->
            <div class="col-md-4">
                <div class="doc-card">
                    <h5>🏢 Business Identity Proof</h5>
                    <ul>
                        <li><strong>PAN Card</strong> of the Applicant/Business</li>
                        <li><strong>Aadhaar Card</strong> (for Proprietor/Partners/Directors)</li>
                        <li><strong>MOA / Partnership Deed</strong> (if applicable)</li>
                    </ul>
                </div>
            </div>

            <!-- Principal Place of Business -->
            <div class="col-md-4">
                <div class="doc-card" style="border-left-color: #00a38d;">
                    <h5>📍 Principal Place of Business Proof</h5>
                    <ul>
                        <li><strong>Electricity Bill / Rent Agreement</strong> (most recent)</li>
                        <li><strong>NOC</strong> from owner (if rented/leased)</li>
                        <li><strong>Property Tax Receipt</strong> (if owned)</li>
                    </ul>
                </div>
            </div>

            <!-- Bank & Transaction Details -->
            <div class="col-md-4">
                <div class="doc-card" style="border-left-color: #8b5cf6;">
                    <h5>🏦 Bank & Transaction Details</h5>
                    <ul>
                        <li><strong>Cancelled Cheque</strong> / Bank Statement</li>
                        <li><strong>Sales & Purchase Invoices Data</strong></li>
                        <li><strong>Login Credentials</strong> (Portal access)</li>
                    </ul>
                </div>
            </div>

        </div>
    </div>
</section>



<!-- ======================== READY TO START ======================== -->
<section class="gst-cta text-center">
    <div class="container" style="position:relative;z-index:1;">
        <h2>Ready to Get GST Compliant?</h2>
        <p>
            Click below to connect directly with a Tax Expert for a free consultation or to submit your documents.
        </p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="{{ route('user.contact') }}" class="btn-cta-primary">
                <i class="bi bi-chat-dots-fill me-2"></i> Chat With GST Expert
            </a>
            <a href="{{ route('user.contact') }}" class="btn-cta-outline">
                <i class="bi bi-cloud-upload me-2"></i> Upload Documents
            </a>
        </div>
    </div>
</section>

</div>
@endsection