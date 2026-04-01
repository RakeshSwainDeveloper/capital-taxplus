@extends('layouts.app')

@push('styles')
@vite(['resources/css/user/blog.css'])
<style>
    .blog-detail-hero {
        background: linear-gradient(135deg, rgba(12, 27, 58, 0.9), rgba(0, 123, 255, 0.8)), url('{{ asset("images/contact-us.jpg") }}') no-repeat center center/cover;
        padding: 120px 0 80px;
        color: white;
        text-align: center;
        border-bottom: 5px solid #007bff;
    }
    .blog-detail-hero h1 {
        font-size: 2.8rem;
        font-weight: 800;
        margin-bottom: 20px;
        text-shadow: 0 4px 15px rgba(0,0,0,0.3);
        max-width: 900px;
        margin-left: auto;
        margin-right: auto;
        line-height: 1.3;
    }
    .blog-meta {
        font-size: 1.1rem;
        color: #e2e8f0;
        margin-bottom: 0;
        display: flex;
        justify-content: center;
        gap: 25px;
    }
    .blog-meta i {
        color: #93c5fd;
        margin-right: 5px;
    }
    .blog-detail-body {
        background-color: #f8fafc;
    }
    .blog-content-row {
        position: relative;
        z-index: 10;
        margin-top: -60px;
    }
    .blog-content-wrapper {
        background: #fff;
        padding: 50px;
        border-radius: 16px;
        box-shadow: 0 15px 50px rgba(0,0,0,0.06);
        font-size: 1.15rem;
        line-height: 1.8;
        color: #334155;
    }
    .blog-content-wrapper h3 {
        color: #0f172a;
        margin-top: 35px;
        margin-bottom: 15px;
        font-weight: 800;
        font-size: 1.7rem;
    }
    .blog-content-wrapper p {
        margin-bottom: 20px;
    }
    .blog-content-wrapper ul, .blog-content-wrapper ol {
        margin-bottom: 25px;
        padding-left: 20px;
    }
    .blog-content-wrapper li {
        margin-bottom: 12px;
    }
    .hover-primary {
        transition: color 0.3s ease;
    }
    .hover-primary:hover {
        color: #007bff !important;
    }
    
    @media (max-width: 768px) {
        .blog-detail-hero {
            padding: 80px 20px 60px;
        }
        .blog-detail-hero h1 {
            font-size: 2rem;
        }
        .blog-content-row {
            margin-top: -30px;
        }
        .blog-content-wrapper {
            padding: 30px 20px;
            font-size: 1.05rem;
        }
    }
</style>
@endpush

@section('content')
<!-- Blog Detail Hero -->
<section class="blog-detail-hero">
    <div class="container">
        <h1>{{ $blog['title'] }}</h1>
        <div class="blog-meta">
            <span><i class="bi bi-folder2-open"></i> {{ $blog['category'] }}</span>
            <span><i class="bi bi-calendar3"></i> {{ \Carbon\Carbon::parse($blog['published_at'])->format('F d, Y') }}</span>
        </div>
    </div>
</section>

<!-- Blog Content area -->
<section class="blog-detail-body py-5">
    <div class="container">
        <div class="row g-5 blog-content-row">
            <!-- Main Content -->
            <div class="col-lg-8">
                <div class="blog-content-wrapper">
                    {!! $blog['content'] !!}
                    
                    <div class="mt-5 pt-4 border-top text-center">
                        <h5 class="fw-bold mb-3 text-dark">Share this article</h5>
                        <div class="d-flex justify-content-center gap-3">
                            <a href="#" class="btn btn-outline-primary btn-sm px-3 rounded-pill"><i class="bi bi-facebook"></i> Facebook</a>
                            <a href="#" class="btn btn-outline-info btn-sm px-3 rounded-pill text-dark"><i class="bi bi-twitter-x"></i> Twitter</a>
                            <a href="#" class="btn btn-outline-success btn-sm px-3 rounded-pill"><i class="bi bi-whatsapp"></i> WhatsApp</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <aside class="sticky-top" style="top: 100px;">
                    <!-- Categories -->
                    <div class="sidebar-box rounded-4 shadow-sm bg-white p-4 mb-4 border-0">
                        <h3 class="border-bottom pb-3 mb-4 fs-5 fw-bold text-dark">Categories</h3>
                        <ul class="list-unstyled mb-0">
                            <li class="mb-3"><a href="#" class="text-decoration-none text-secondary hover-primary d-flex justify-content-between"><span>Income Tax</span> <i class="bi bi-chevron-right small"></i></a></li>
                            <li class="mb-3"><a href="#" class="text-decoration-none text-secondary hover-primary d-flex justify-content-between"><span>GST Filing</span> <i class="bi bi-chevron-right small"></i></a></li>
                            <li class="mb-3"><a href="#" class="text-decoration-none text-secondary hover-primary d-flex justify-content-between"><span>Finance</span> <i class="bi bi-chevron-right small"></i></a></li>
                            <li class="mb-0"><a href="#" class="text-decoration-none text-secondary hover-primary d-flex justify-content-between"><span>Business</span> <i class="bi bi-chevron-right small"></i></a></li>
                        </ul>
                    </div>

                    <!-- Recent Posts -->
                    <div class="sidebar-box rounded-4 shadow-sm bg-white p-4 border-0">
                        <h3 class="border-bottom pb-3 mb-4 fs-5 fw-bold text-dark">Recent Posts</h3>
                        <ul class="list-unstyled mb-0">
                            @foreach($recentBlogs as $recent)
                            <li class="mb-4">
                                <a href="{{ route('user.blog.show', $recent['slug']) }}" class="text-decoration-none fw-bold text-dark hover-primary d-block mb-1" style="font-size: 0.95rem;">
                                    {{ $recent['title'] }}
                                </a>
                                <div class="small text-muted"><i class="bi bi-calendar3 me-1"></i> {{ \Carbon\Carbon::parse($recent['published_at'])->format('M d, Y') }}</div>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                </aside>
            </div>
        </div>
    </div>
</section>
@endsection
