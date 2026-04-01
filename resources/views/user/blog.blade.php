@extends('layouts.app')

@push('styles')
@vite(['resources/css/user/blog.css'])
@endpush

@section('content')
<section id="hero-carousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">
    <!-- Dots -->
    <div class="carousel-indicators">
        <button type="button" data-bs-target="#hero-carousel" data-bs-slide-to="0" class="active" aria-current="true"></button>
        <button type="button" data-bs-target="#hero-carousel" data-bs-slide-to="1"></button>
        <button type="button" data-bs-target="#hero-carousel" data-bs-slide-to="2"></button>
    </div>

    <!-- Slides -->
    <div class="carousel-inner">

        <!-- Slide 1 -->
        <div class="carousel-item active">
            <div class="hero" style="background: url('{{ asset('images/BlogCer1.jpg') }}') no-repeat center center/cover;">
                <div class="hero-overlay">
                    <div class="hero-text">
                        <h1>File your ITR with ease</h1>
                        <p>We provide easy and affordable ITR filing services.</p>
                        <a href="{{ route('user.itr-filing') }}" class="btn-slide">Get Started</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Slide 2 -->
        <div class="carousel-item">
            <div class="hero" style="background: url('{{ asset('images/BlogCer2.jpg') }}') no-repeat center center/cover;">
                <div class="hero-overlay">
                    <div class="hero-text">
                        <h1>Fast and Secure Tax Filing</h1>
                        <p>Experience hassle-free and confidential filing with our experts.</p>
                        <a href="{{ route('user.about') }}" class="btn-slide">Learn More</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Slide 3 -->
        <div class="carousel-item">
            <div class="hero" style="background: url('{{ asset('images/BlogCer3.jpg') }}') no-repeat center center/cover;">
                <div class="hero-overlay">
                    <div class="hero-text">
                        <h1>Affordable Plans for Everyone</h1>
                        <p>Choose a plan that suits your needs and budget.</p>
                        <a href="{{ route('user.pricing') }}" class="btn-slide">View Plans</a>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Controls -->
    <button class="carousel-control-prev" type="button" data-bs-target="#hero-carousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
    </button>

    <button class="carousel-control-next" type="button" data-bs-target="#hero-carousel" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
    </button>
</section>
<section class="blog-hero">
    <div class="container py-5 blog-layout">

        <div class="blog-main">
            <h1 class="blog-title">Our Latest Blogs</h1>

            <div class="blog-list">
                @foreach ($blogs as $post)
                <div class="blog-card">
                    <div class="blog-content">
                        <span class="blog-category">{{ $post['category'] }}</span>
                        <h3 class="blog-heading">{{ $post['title'] }}</h3>
                        <p class="blog-excerpt">{{ $post['excerpt'] }}</p>
                        <a href="{{ route('user.blog.show', $post['slug']) }}" class="read-more">Read Full Article →</a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <aside class="blog-sidebar">
            <div class="sidebar-box">
                <h3 class="sidebar-title">Search</h3>
                <input type="text" class="sidebar-input" placeholder="Search blog...">
            </div>

            <div class="sidebar-box">
                <h3 class="sidebar-title">Categories</h3>
                <ul class="sidebar-list">
                    <li>Income Tax</li>
                    <li>GST</li>
                    <li>Finance</li>
                    <li>Business</li>
                </ul>
            </div>

            <div class="sidebar-box">
                <h3 class="sidebar-title">Recent Posts</h3>
                <ul class="sidebar-list">
                    @foreach($blogs as $recent)
                    <li><a href="{{ route('user.blog.show', $recent['slug']) }}">{{ $recent['title'] }}</a></li>
                    @endforeach
                </ul>
            </div>
        </aside>
    </div>
</section>

@endsection