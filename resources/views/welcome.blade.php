@extends('layouts.app')

@section('content')
<div class="min-vh-100 d-flex align-items-center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10 text-center">
                <!-- Animated Title -->
                <h1 class="display-3 fw-bold mb-4 text-white animate__animated animate__fadeInDown">
                    Welcome to Dashboard
                </h1>
                
                <!-- Subtitle -->
                <div class="mb-5">
                    <p class="lead fs-4 text-white opacity-75">
                        Keamanan tingkat enterprise untuk data Anda
                    </p>
                </div>
                
                <!-- Features Grid -->
                <div class="row g-4 mb-5 animate__animated animate__fadeInUp animate__delay-1s">
                    <div class="col-md-4">
                        <div class="card h-100 border-0 bg-transparent">
                            <div class="card-body p-4">
                                <div class="feature-icon">
                                    <i class="fas fa-user-shield"></i>
                                </div>
                                <h4 class="text-white mb-3">Profil Pribadi</h4>
                                <div class="text-start">
                                    <div class="mb-3 p-3 bg-dark rounded">
                                        <h6 class="text-warning mb-2">
                                            <i class="fas fa-shield-alt me-2"></i>Aman & Terpercaya
                                        </h6>
                                        <ul class="list-unstyled text-white opacity-75 mb-0">
                                            <li class="mb-1">
                                                <i class="fas fa-check me-2 text-success"></i>
                                                Data terlindungi dengan sistem keamanan terbaik
                                            </li>
                                            <li>
                                                <i class="fas fa-check me-2 text-success"></i>
                                                SSL Encryption
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="card h-100 border-0 bg-transparent">
                            <div class="card-body p-4">
                                <div class="feature-icon">
                                    <i class="fas fa-bolt"></i>
                                </div>
                                <h4 class="text-white mb-3">Mudah Digunakan</h4>
                                <div class="text-start">
                                    <div class="mb-3 p-3 bg-dark rounded">
                                        <h6 class="text-info mb-2">
                                            <i class="fas fa-star me-2"></i>Pengalaman Terbaik
                                        </h6>
                                        <ul class="list-unstyled text-white opacity-75 mb-0">
                                            <li class="mb-1">
                                                <i class="fas fa-check me-2 text-success"></i>
                                                Antarmuka intuitif dan user-friendly
                                            </li>
                                            <li>
                                                <i class="fas fa-check me-2 text-success"></i>
                                                Responsive Design
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="card h-100 border-0 bg-transparent">
                            <div class="card-body p-4">
                                <div class="feature-icon">
                                    <i class="fas fa-rocket"></i>
                                </div>
                                <h4 class="text-white mb-3">Fitur Unggulan</h4>
                                <div class="text-start">
                                    <div class="p-3 bg-dark rounded">
                                        <ul class="list-unstyled text-white opacity-75 mb-0">
                                            <li class="mb-2">
                                                <i class="fas fa-database me-2 text-primary"></i>
                                                Penyimpanan data terenkripsi
                                            </li>
                                            <li class="mb-2">
                                                <i class="fas fa-sync-alt me-2 text-primary"></i>
                                                Sync data real-time
                                            </li>
                                            <li class="mb-2">
                                                <i class="fas fa-mobile-alt me-2 text-primary"></i>
                                                Akses dari berbagai device
                                            </li>
                                            <li>
                                                <i class="fas fa-cloud me-2 text-primary"></i>
                                                Cloud backup otomatis
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Horizontal Line -->
                <div class="my-5">
                    <hr class="border-white opacity-25">
                </div>
                
                <!-- CTA Buttons -->
                <div class="d-flex justify-content-center gap-4 flex-wrap animate__animated animate__fadeInUp animate__delay-2s">
                    <a href="{{ route('register') }}" class="btn btn-primary btn-lg px-5 py-3 fs-5">
                        <i class="fas fa-rocket me-2"></i><strong>Mulai Sekarang</strong>
                    </a>
                    <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg px-5 py-3 fs-5">
                        <i class="fas fa-sign-in-alt me-2"></i><strong>Masuk</strong>
                    </a>
                </div>
                
                <!-- Additional Info -->
                <div class="row mt-5 text-white opacity-75">
                    <div class="col-md-4">
                        <div class="text-center">
                            <i class="fas fa-lock fa-2x mb-2 text-success"></i>
                            <h5>100% Aman</h5>
                            <small>Data Anda dienkripsi dengan teknologi terbaru</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center">
                            <i class="fas fa-bolt fa-2x mb-2 text-warning"></i>
                            <h5>Cepat</h5>
                            <small>Loading super cepat dengan teknologi modern</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center">
                            <i class="fas fa-headset fa-2x mb-2 text-info"></i>
                            <h5>Support 24/7</h5>
                            <small>Tim support siap membantu kapan saja</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .text-white {
        color: #ffffff !important;
    }
    
    .opacity-75 {
        opacity: 0.75 !important;
    }
    
    .opacity-25 {
        opacity: 0.25 !important;
    }
    
    .bg-transparent {
        background: transparent !important;
    }
    
    .bg-dark {
        background: rgba(0, 0, 0, 0.3) !important;
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }
    
    .card {
        background: transparent !important;
        border: none !important;
    }
    
    .card:hover {
        transform: none !important;
    }
    
    .list-unstyled li {
        margin-bottom: 0.5rem;
        padding: 0.25rem 0;
    }
    
    .btn-lg {
        font-weight: 600;
        border-radius: 12px;
    }
</style>
@endsection