@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card dashboard-card animate__animated animate__fadeInUp">
            <div class="card-header bg-gradient-primary py-4">
                <h4 class="mb-0 text-white"><i class="fas fa-chart-line me-2"></i>Dashboard</h4>
            </div>
            <div class="card-body p-5">
                
                <!-- Section Title -->
                <div class="mb-4">
                    <h5 class="text-white"><strong>Select Data</strong></h5>
                </div>

                <!-- Welcome Message -->
                <div class="row align-items-center mb-4">
                    <div class="col-md-3 text-center">
                        @if(Auth::user()->foto)
                            <img src="{{ asset('storage/' . Auth::user()->foto) }}" class="profile-img rounded-circle shadow" alt="Foto Profil">
                        @else
                            <div class="profile-img rounded-circle bg-gradient-primary d-flex align-items-center justify-content-center mx-auto">
                                <i class="fas fa-user text-white" style="font-size: 60px;"></i>
                            </div>
                        @endif
                    </div>
                    <div class="col-md-9">
                        <div class="bg-dark p-4 rounded">
                            <h5 class="text-white mb-2"><strong>Selamat Datang, {{ Auth::user()->nama_lengkap }}!</strong></h5>
                            <p class="text-white mb-0">Berikut adalah informasi profil Anda di Dashboard</p>
                        </div>
                    </div>
                </div>
                
                <!-- Horizontal Line -->
                <div class="my-4">
                    <hr class="border-white opacity-25">
                </div>
                
                <!-- Academic Information -->
                <div class="mb-4">
                    <h6 class="text-white mb-3"><strong>Informasi Akademik</strong></h6>
                    <div class="card bg-dark mb-3 border-0">
                        <div class="card-body">
                            <ul class="list-unstyled text-white mb-0">
                                <li class="mb-2">
                                    <i class="fas fa-id-card me-2 text-primary"></i>
                                    <strong>NIM:</strong> {{ Auth::user()->nim }}
                                </li>
                                <li>
                                    <i class="fas fa-envelope me-2 text-primary"></i>
                                    <strong>Email:</strong> {{ Auth::user()->email }}
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Horizontal Line -->
                <div class="my-4">
                    <hr class="border-white opacity-25">
                </div>
                
                <!-- Personal Information -->
                <div class="mb-4">
                    <h6 class="text-white mb-3"><strong>Informasi Pribadi</strong></h6>
                    <div class="card bg-dark mb-3 border-0">
                        <div class="card-body">
                            <ul class="list-unstyled text-white mb-0">
                                <li class="mb-2">
                                    <i class="fas fa-user me-2 text-primary"></i>
                                    <strong>Nama Lengkap:</strong> {{ Auth::user()->nama_lengkap }}
                                </li>
                                <li>
                                    <i class="fas fa-birthday-cake me-2 text-primary"></i>
                                    <strong>Tempat, Tanggal Lahir:</strong> {{ Auth::user()->tempat_lahir }}, {{ \Carbon\Carbon::parse(Auth::user()->tanggal_lahir)->format('d/m/Y') }}
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <!-- Notification Box -->
                <div class="alert alert-dark border-primary mt-4 d-flex align-items-center">
                    <i class="fas fa-info-circle me-3 text-primary fa-lg"></i>
                    <span class="text-white">Anda dapat mengedit profil Anda melalui menu pengaturan (jika tersedia).</span>
                </div>

            </div>
        </div>
    </div>
</div>

<style>
    .bg-gradient-primary {
        background: linear-gradient(135deg, #00d4ff, #0099cc) !important;
    }
    
    .dashboard-card {
        background: rgba(26, 26, 26, 0.95);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(0, 212, 255, 0.3);
    }
    
    .profile-img {
        width: 150px;
        height: 150px;
        object-fit: cover;
        border: 4px solid #00d4ff;
        box-shadow: 0 0 20px rgba(0, 212, 255, 0.5);
    }
    
    .bg-dark {
        background: rgba(0, 0, 0, 0.4) !important;
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }
    
    .alert-dark {
        background: rgba(0, 0, 0, 0.4) !important;
        border: 1px solid #00d4ff;
    }
    
    .text-white {
        color: #ffffff !important;
    }
    
    .opacity-25 {
        opacity: 0.25 !important;
    }
    
    .list-unstyled li {
        padding: 0.5rem 0;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }
    
    .list-unstyled li:last-child {
        border-bottom: none;
    }
</style>
@endsection