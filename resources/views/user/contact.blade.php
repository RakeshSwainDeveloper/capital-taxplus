@extends('layouts.app')

@push('styles')
@vite(['resources/css/user/contact.css'])
@endpush

@section('content')
<div class="contact-page">
    <div class="hero-section">
        <div class="hero-bg-shapes">
            <div class="shape shape-1"></div>
            <div class="shape shape-2"></div>
            <div class="shape shape-3"></div>
        </div>
        <div class="container hero-container">
            <div class="hero-content">
                <span class="hero-badge"><i class="bi bi-stars"></i> We're Here to Help</span>
                <h1>Get in <span class="text-gradient">Touch</span></h1>
                <p>Have questions about your income tax returns? Our expert team is ready to assist you with personalized solutions.</p>
                <div class="hero-stats">
                    <div class="stat-item">
                        <span class="stat-number">10K+</span>
                        <span class="stat-label">Happy Clients</span>
                    </div>
                    <div class="stat-divider"></div>
                    <div class="stat-item">
                        <span class="stat-number">15+</span>
                        <span class="stat-label">Years Experience</span>
                    </div>
                    <div class="stat-divider"></div>
                    <div class="stat-item">
                        <span class="stat-number">24/7</span>
                        <span class="stat-label">Support</span>
                    </div>
                </div>
            </div>
            <div class="hero-image">
                <img src="{{ asset('images/contact_illustration_3d.png') }}" alt="Contact Us" class="img-fluid floating-img">
            </div>
        </div>
    </div>

    <div class="main-content">
        <div class="container">
            <!-- Contact Info Cards -->
            <div class="contact-info-wrapper">
                <div class="row g-4 justify-content-center">
                    <div class="col-lg-4 col-md-6">
                        <a href="tel:+918926130200" class="contact-card">
                            <div class="card-icon">
                                <i class="bi bi-telephone"></i>
                            </div>
                            <div class="card-content">
                                <h6>Call Us</h6>
                                <p>+91 8926130200</p>
                                <span class="card-link">Click to call <i class="bi bi-arrow-right"></i></span>
                            </div>
                            <div class="card-glow"></div>
                        </a>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <a href="mailto:support@capitaltaxplus.com" class="contact-card">
                            <div class="card-icon">
                                <i class="bi bi-envelope"></i>
                            </div>
                            <div class="card-content">
                                <h6>Email Us</h6>
                                <p>support@capitaltaxplus.com</p>
                                <span class="card-link">Click to email <i class="bi bi-arrow-right"></i></span>
                            </div>
                            <div class="card-glow"></div>
                        </a>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="contact-card working-hours">
                            <div class="card-icon">
                                <i class="bi bi-clock"></i>
                            </div>
                            <div class="card-content">
                                <h6>Working Hours</h6>
                                <p>Mon - Sat: 9:00 AM - 7:00 PM</p>
                                <span class="card-link">We're here for you</span>
                            </div>
                            <div class="card-glow"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Form Section -->
            <div class="form-section">
                <div class="row align-items-center">
                    <div class="col-lg-5 order-2 order-lg-1">
                        <div class="form-illustration">
                            <div class="illustration-card">
                                <div class="card-header">
                                    <i class="bi bi-chat-dots-fill"></i>
                                    <span>Send us a Message</span>
                                </div>
                                <p>Fill out the form and we'll get back to you within 24 hours.</p>
                                <div class="social-section">
                                    <span class="social-label">Follow Us:</span>
                                    <div class="social-icons">
                                        <a href="https://www.facebook.com/profile.php?id=61556642542120&mibextid=ZbWKwL" target="_blank" class="social-icon"><i class="bi bi-facebook"></i></a>
                                        <a href="https://x.com/capitaltaxplus?t=Kc6_1TNaw6DYo-oj6Gkr6A&s=09" target="_blank" class="social-icon"><i class="bi bi-twitter-x"></i></a>
                                        <a href="https://www.instagram.com/capitaltaxplus?utm_source=qr&igsh=a3JxdHEwaHljaXZj" target="_blank" class="social-icon"><i class="bi bi-instagram"></i></a>
                                    </div>
                                </div>
                            </div>
                            <img src="{{ asset('images/contact-envolpe-image.png') }}" alt="Envelope" class="envelope-img">
                        </div>
                    </div>
                    <div class="col-lg-7 order-1 order-lg-2">
                        <form id="contactForm" action="{{ route('user.contact.send') }}" method="POST" class="modern-form">
                            @csrf
                            
                            @if($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                            @endif

                            <div class="row g-4 mb-4">
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" name="name" id="name" placeholder="Your Name" required>
                                        <i class="bi bi-person"></i>
                                        <label for="name">Your Name</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="email" name="email" id="email" placeholder="Your Email" required>
                                        <i class="bi bi-envelope"></i>
                                        <label for="email">Your Email</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row g-4 mb-4">
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="tel" name="mobile" id="mobile" placeholder="Mobile Number" required pattern="[0-9]{10}">
                                        <i class="bi bi-phone"></i>
                                        <label for="mobile">Mobile Number</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="text" name="subject" id="subject" placeholder="Subject" required>
                                        <i class="bi bi-chat-text"></i>
                                        <label for="subject">Subject</label>
                                    </div>
                                </div>
                            </div>
                            <div class="form-floating mb-4">
                                <textarea name="message" id="message" rows="4" placeholder="Your Message" required></textarea>
                                <i class="bi bi-pencil"></i>
                                <label for="message">Your Message</label>
                            </div>

                            <button type="submit" class="submit-btn">
                                <span>Send Message</span>
                                <i class="bi bi-send"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Locations Section -->
            <div class="locations-section">
                <div class="section-header">
                    <span class="section-badge"><i class="bi bi-geo-alt"></i> Our Locations</span>
                    <h2>Visit Our <span class="text-gradient">Offices</span></h2>
                    <p>Come meet our team at any of our conveniently located offices</p>
                </div>
                <div class="row g-4">
                    <div class="col-lg-4 col-md-6">
                        <div class="location-card">
                            <div class="map-wrapper">
                                <iframe 
                                    src="https://maps.google.com/maps?q=Capital+Taxplus+Konark&t=&z=14&ie=UTF8&iwloc=B&output=embed"
                                    allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                                </iframe>
                            </div>
                            <div class="location-content">
                                <div class="location-badge head-office">
                                    <i class="bi bi-building"></i> HEAD OFFICE
                                </div>
                                <h4>Capital Taxplus – Konark</h4>
                                <p><i class="bi bi-geo"></i> Ward No 02, Plot No 658, Junei, near Mallikai Temple, Konark, Odisha 752111</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="location-card">
                            <div class="map-wrapper">
                                <iframe 
                                    src="https://maps.google.com/maps?q=Capital+Taxplus+Bhubaneswar+Delta+Square+Satabdi+Nagar+Odisha+751003&t=&z=14&ie=UTF8&iwloc=B&output=embed"
                                    allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                                </iframe>
                            </div>
                            <div class="location-content">
                                <div class="location-badge branch">
                                    <i class="bi bi-diagram-3"></i> BRANCH
                                </div>
                                <h4>Capital Taxplus – Bhubaneswar</h4>
                                <p><i class="bi bi-geo"></i> Delta Square, Plot No 2456, Axis Bank Building, High School Rd, Satabdi Nagar, Delta Colony, Bhubaneswar, Odisha 751003</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="location-card">
                            <div class="map-wrapper">
                                <iframe 
                                    src="https://maps.google.com/maps?q=Capital+Taxplus+Puri,+Odisha&t=&z=16&ie=UTF8&iwloc=B&output=embed"
                                    allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                                </iframe>
                            </div>
                            <div class="location-content">
                                <div class="location-badge branch">
                                    <i class="bi bi-diagram-3"></i> BRANCH
                                </div>
                                <h4>Capital Taxplus – Puri</h4>
                                <p><i class="bi bi-geo"></i> Plot No 27, in front of Kadalibari U.P School, Gopal Nagar, Charinala, Puri, Odisha 752002</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', async (e) => {
            e.preventDefault();

            const formData = new FormData(contactForm);
            
            try {
                showPageLoader('Sending message...');
                const response = await fetch(contactForm.action, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: formData
                });

                const result = await response.json();
                hidePageLoader();

                if (result.success) {
                    contactForm.reset();
                    showCustomToast('Message Sent!', 'Your message has been sent successfully. We will get back to you soon.');
                } else {
                    alert('Something went wrong. Please try again.');
                }
            } catch (error) {
                hidePageLoader();
                console.error(error);
                alert('An error occurred. Please try again later.');
            }
        });
    }
});
</script>
@endpush