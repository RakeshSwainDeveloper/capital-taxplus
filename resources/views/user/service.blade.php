@extends('layouts.app')

@push('styles')
@vite(['resources/css/user/service.css'])
@endpush

@section('content')
<!-- Hero Section -->
<section class="service-hero">
    <div class="hero-top">
        <div class="overlay"></div>

        <div class="container text-center">
            <h1 class="fw-bold mb-2 text-white">OUR SERVICES</h1>
        </div>
    </div>

    <div class="container py-5">
        <div class="row align-items-center">
            <div class="col-md-6 mb-3 mb-md-0">
                <h2 class="fw-bold text-teal">We have over 15 year of experience</h2>
            </div>
            <div class="col-md-6">
                <p class="text-muted">
                    Capital Taxplus provides professional tax consultancy services for individuals, professionals, and businesses. With more than 15 years of experience, we specialize in Income Tax Return filing, GST registration and compliance, business registration, accounting, and financial advisory services. Our goal is to simplify taxation and ensure our clients remain fully compliant while maximizing their financial efficiency.
                </p>
            </div>
        </div>
    </div>
</section>



<!-- What We Do -->
<section class="extra-services py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h4 class="section-title">Service we provide</h>
                <h2 class="section-subtitle">WHAT WE DO FOR YOU</h2>
        </div>

        <div class="row g-4">
            <!-- 01 -->
            <div class="col-md-4">
                <a href="{{ route('user.itr-filing') }}" class="text-decoration-none">
                    <div class="service-box p-4 text-center bg-teal text-white h-100">
                        <div class="number-circle">01.</div>
                        <h4 class="fw-bold mt-3">ITR FILING</h4>
                        <p>Expert-led income tax filing to maximize your refunds and ensure 100% compliance with the latest regimes.</p>
                    </div>
                </a>
            </div>
            <!-- /gst-filing -->
            <!-- 02 -->
            <div class="col-md-4">
                <a href="{{ route('user.gst-filing') }}" class="text-decoration-none">
                    <div class="service-box p-4 text-center bg-darkblue text-white h-100">
                        <div class="number-circle">02.</div>
                        <h4 class="fw-bold mt-3">GST FILING</h4>
                        <p>Seamless registration and return filing (GSTR-1, 3B) to keep your business supply chain uninterrupted.</p>
                    </div>
                </a>
            </div>

            <!-- 03 -->
            <div class="col-md-4">
                <a href="{{ url('#') }}" class="text-decoration-none">
                    <div class="service-box p-4 text-center bg-teal text-white h-100">
                        <div class="number-circle">03.</div>
                        <h4 class="fw-bold mt-3">NOTICE HANDLING</h4>
                        <p>Professional representation and strategic responses to resolve tax scrutiny or departmental notices with total peace of mind.</p>
                    </div>
                </a>
            </div>

            <!-- 04 -->
            <div class="col-md-4">
                <a href="{{ url('#') }}" class="text-decoration-none">
                    <div class="service-box p-4 text-center bg-darkblue text-white h-100">
                        <div class="number-circle">04.</div>
                        <h4 class="fw-bold mt-3">TDS FILING</h4>
                        <p>Precise deduction calculations and timely quarterly returns to help you avoid heavy interest and penalties.</p>
                    </div>
                </a>
            </div>

            <!-- 05 -->
            <div class="col-md-4">
                <a href="{{ url('services') }}" class="text-decoration-none">
                    <div class="service-box p-4 text-center bg-teal text-white h-100">
                        <div class="number-circle">05.</div>
                        <h4 class="fw-bold mt-3">TAX CONSULTATION</h4>
                        <p>Personalized advisory to optimize your tax planning, save money, and navigate complex financial laws effortlessly.</p>
                    </div>
                </a>
            </div>

            <!-- 06 -->
            <div class="col-md-4">
                <a href="{{ url('#') }}" class="text-decoration-none">
                    <div class="service-box p-4 text-center bg-darkblue text-white h-100">
                        <div class="number-circle">06.</div>
                        <h4 class="fw-bold mt-3">BOOK KEEPING</h4>
                        <p>Our professional book keeping solutions ensure that all financial transactions are recorded systematically, making it easier for businesses to track income, expenses, and overall financial performance.</p>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Popular Services -->
<section class="popular-services py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h4 class="section-title">Service we provide</h4>
            <h2 class="section-subtitle">OUR POPULAR SERVICES</h2>
        </div>

        <div class="row g-4">
            <div class="col-md-4 d-flex">
                <div class="card border-0 shadow-sm flex-fill">
                    <div class="service-img-wrapper">
                        <img src="{{ asset('images/about-mission.png') }}" class="card-img-top service-img" alt="Financial Planning">
                        <div class="service-label">
                            <span>Financial Planning</span>
                        </div>
                    </div>
                    <div class="card-body">
                        <p>We provide expert financial planning services to help individuals and businesses manage their income, taxes, and investments efficiently while achieving long-term financial stability.</p>
                        <!-- <a href="#" class="text-primary fw-bold">Continue Reading →</a> -->
                        <a href="#" class="text-primary fw-bold" data-bs-toggle="modal" data-bs-target="#modalFinancialPlanning">
                            Continue Reading →
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-4 d-flex">
                <div class="card border-0 shadow-sm flex-fill">
                    <div class="service-img-wrapper">
                        <img src="{{ asset('images/about-us.jpg') }}" class="card-img-top service-img" alt="Investment Advisor">
                        <div class="service-label">
                            <span>Investment Advisor</span>
                        </div>
                    </div>
                    <div class="card-body">
                        <p>Our professionals offer reliable investment advisory services, guiding clients in making smart financial decisions while considering tax benefits and long-term growth opportunities.</p>
                        <!-- <a href="#" class="text-primary fw-bold">Continue Reading →</a> -->
                        <a href="#" class="text-primary fw-bold" data-bs-toggle="modal" data-bs-target="#modalInvestmentAdvisor">
                            Continue Reading →
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-4 d-flex">
                <div class="card border-0 shadow-sm flex-fill">
                    <div class="service-img-wrapper">
                        <img src="{{ asset('images/pricing.png') }}" class="card-img-top service-img" alt="Saving Money">
                        <div class="service-label">
                            <span>Saving Money</span>
                        </div>
                    </div>
                    <div class="card-body">
                        <p>We help clients reduce their tax burden through effective tax planning strategies, ensuring maximum savings while staying fully compliant with government regulations.</p>
                        <!-- <a href="#" class="text-primary fw-bold">Continue Reading →</a> -->
                        <a href="#" class="text-primary fw-bold" data-bs-toggle="modal" data-bs-target="#modalSavingPlanning">
                            Continue Reading →
                        </a>

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Modal -->
<div class="modal fade myModal" id="modalFinancialPlanning" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <!-- MODAL HEADER -->
            <div class="modal-header">
                <h4 class="modal-title fw-bold">Financial Planning</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- MODAL BODY -->
            <div class="modal-body">

                <p class="mt-3">
                    Our Financial Planning Services Include Personal financial planning , Tax-efficient income management , Retirement planning , Business financial planning and Risk management strategies. Our experienced professionals analyse your financial situation and provide customized solutions to ensure long-term financial stability and growth.
                </p>

                <hr>

                <button class="btn btn-secondary mt-4" data-bs-dismiss="modal">Close</button>

            </div>

        </div>
    </div>
</div>


<div class="modal fade myModal" id="modalInvestmentAdvisor" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <!-- MODAL HEADER -->
            <div class="modal-header">
                <h4 class="modal-title fw-bold">Investment Advisor</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- MODAL BODY -->
            <div class="modal-body">

                <p class="mt-3">
                    Our Investment Advisory Services Include Investment planning and strategy ,Tax-saving investment options, Mutual fund and long-term investment guidance ,Portfolio analysis and improvement and Wealth growth planning.We provide professional investment advice that aligns with your financial goals and helps you achieve stable and long-term returns.
</p>
                <hr>

                <button class="btn btn-secondary mt-4" data-bs-dismiss="modal">Close</button>

            </div>

        </div>
    </div>
</div>


<div class="modal fade myModal" id="modalSavingPlanning" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <!-- MODAL HEADER -->
            <div class="modal-header">
                <h4 class="modal-title fw-bold">Saving Money</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- MODAL BODY -->
            <div class="modal-body">

                <p class="mt-3">
                    Our Tax Saving Services Include Income tax planning, Tax deduction guidance, Investment-based tax savings, Business tax optimization and Compliance and documentation support.Our goal is to help you maximize savings while ensuring complete compliance with tax laws and financial regulations.
                </p>

                <hr>

                <button class="btn btn-secondary mt-4" data-bs-dismiss="modal">Close</button>

            </div>

        </div>
    </div>
</div>

<!-- FAQ Section -->
<section class="faq-box-clean py-5">
    <div class="container">
        <div class="faq-clean-wrapper">
            <div class="faq-text">
                <h2>Frequently Asked Questions</h2>
                <p>Find quick answers to common tax, GST, and compliance questions.</p>
            </div>

            <div>
                <a href="{{ route('user.faq') }}" class="faq-clean-btn">
                    Explore FAQs →
                </a>
            </div>
        </div>
    </div>
</section>


<!-- CTA Section -->
<section class="cta">
    <div class="container cta-flex">
        <div class="cta-image">
            <img src="{{ asset('images/contact-us.jpg') }}" alt="Business Illustration">
        </div>
        <div class="cta-text">
            <h2>Let’s Discuss Your Business Goals & Schedule a Free Consultation Today</h2>
        </div>
        <div class="cta-button">
            <a href="/contact" class="btn">Contact Us</a>
        </div>
    </div>
</section>
@endsection
<!-- ==========================
   SCRIPTS: TOOLTIP + POPOVER
=========================== -->
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {

        // Enable popovers
        document.querySelectorAll('[data-bs-toggle="popover"]').forEach(function(el) {
            new bootstrap.Popover(el);
        });

        // Enable tooltips
        document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function(el) {
            new bootstrap.Tooltip(el);
        });

    });
</script>
@endpush