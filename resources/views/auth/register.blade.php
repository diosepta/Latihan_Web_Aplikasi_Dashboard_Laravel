@extends('layouts.app')

@section('content')
<div class="row justify-content-center align-items-center min-vh-100">
    <div class="col-md-8">
        <div class="card auth-card animate__animated animate__fadeInUp">
            <div class="card-body p-5 text-white">
                <div class="text-center mb-4">
                    <div class="feature-icon mb-3">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <h2 class="fw-bold glow-text">Buat Akun Baru</h2>
                    <p class="text-light">Isi data berikut untuk bergabung dengan kami</p>
                </div>
                
                <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-6">
                            <!-- NIM -->
                            <div class="mb-3">
                                <label for="nim" class="form-label">NIM</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-dark border-end-0">
                                        <i class="fas fa-id-card text-accent"></i>
                                    </span>
                                    <input id="nim" type="text" class="form-control bg-dark text-white border-start-0 @error('nim') is-invalid @enderror" 
                                           name="nim" value="{{ old('nim') }}" required autofocus placeholder="Masukkan NIM">
                                </div>
                                @error('nim')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <!-- Nama Lengkap -->
                            <div class="mb-3">
                                <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-dark border-end-0">
                                        <i class="fas fa-user text-accent"></i>
                                    </span>
                                    <input id="nama_lengkap" type="text" class="form-control bg-dark text-white border-start-0 @error('nama_lengkap') is-invalid @enderror" 
                                           name="nama_lengkap" value="{{ old('nama_lengkap') }}" required placeholder="Masukkan nama lengkap">
                                </div>
                                @error('nama_lengkap')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <!-- Tempat Lahir -->
                            <div class="mb-3">
                                <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-dark border-end-0">
                                        <i class="fas fa-map-marker-alt text-accent"></i>
                                    </span>
                                    <input id="tempat_lahir" type="text" class="form-control bg-dark text-white border-start-0 @error('tempat_lahir') is-invalid @enderror" 
                                           name="tempat_lahir" value="{{ old('tempat_lahir') }}" required placeholder="Masukkan tempat lahir">
                                </div>
                                @error('tempat_lahir')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <!-- Tanggal Lahir -->
                            <div class="mb-3">
                                <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-dark border-end-0">
                                        <i class="fas fa-calendar-alt text-accent"></i>
                                    </span>
                                    <input id="tanggal_lahir" type="date" class="form-control bg-dark text-white border-start-0 @error('tanggal_lahir') is-invalid @enderror" 
                                           name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" required>
                                </div>
                                @error('tanggal_lahir')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <!-- Foto -->
                    <div class="mb-4">
                        <label for="foto" class="form-label">Foto Profil (Opsional)</label>
                        <div class="input-group">
                            <input id="foto" type="file" class="form-control bg-dark text-white @error('foto') is-invalid @enderror" name="foto">
                            <span class="input-group-text bg-dark border-start-0">
                                <i class="fas fa-camera text-accent"></i>
                            </span>
                        </div>
                        <div class="form-text text-light">Format: JPG, JPEG, PNG. Maksimal 2MB.</div>
                        @error('foto')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <!-- Email -->
                    <div class="mb-4">
                        <label for="email" class="form-label">Email</label>
                        <div class="input-group">
                            <span class="input-group-text bg-dark border-end-0">
                                <i class="fas fa-envelope text-accent"></i>
                            </span>
                            <input id="email" type="email" class="form-control bg-dark text-white border-start-0 @error('email') is-invalid @enderror" 
                                   name="email" value="{{ old('email') }}" required placeholder="Masukkan email">
                        </div>
                        @error('email')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <!-- Password -->
                            <div class="mb-4">
                                <label for="password" class="form-label">Kata Sandi</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-dark border-end-0">
                                        <i class="fas fa-lock text-accent"></i>
                                    </span>
                                    <input id="password" type="password" class="form-control bg-dark text-white border-start-0 @error('password') is-invalid @enderror" 
                                           name="password" required placeholder="Masukkan kata sandi">
                                    <button type="button" class="btn btn-outline-accent" id="togglePassword">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                @error('password')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <!-- Confirm Password -->
                            <div class="mb-4">
                                <label for="password_confirmation" class="form-label">Konfirmasi Kata Sandi</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-dark border-end-0">
                                        <i class="fas fa-lock text-accent"></i>
                                    </span>
                                    <input id="password_confirmation" type="password" class="form-control bg-dark text-white border-start-0" 
                                           name="password_confirmation" required placeholder="Konfirmasi kata sandi">
                                    <button type="button" class="btn btn-outline-accent" id="togglePasswordConfirm">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-grid mb-4">
                        <button type="submit" class="btn btn-primary btn-lg py-3">
                            <i class="fas fa-user-plus me-2"></i>Buat Akun
                        </button>
                    </div>
                    
                    <div class="text-center">
                        <p class="mb-0 text-light">Sudah punya akun? 
                            <a href="{{ route('login') }}" class="text-decoration-none text-accent fw-semibold">
                                <i class="fas fa-sign-in-alt me-1"></i>Masuk di sini
                            </a>
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Toggle password visibility
    document.getElementById('togglePassword').addEventListener('click', function() {
        const passwordInput = document.getElementById('password');
        const icon = this.querySelector('i');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            passwordInput.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    });
    
    document.getElementById('togglePasswordConfirm').addEventListener('click', function() {
        const passwordInput = document.getElementById('password_confirmation');
        const icon = this.querySelector('i');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            passwordInput.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    });
</script>

<style>
    .auth-card {
        background: rgba(26, 26, 26, 0.9);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(0, 212, 255, 0.2);
    }
    
    .bg-dark {
        background: #111 !important;
        border-color: #333 !important;
    }
    
    .text-accent {
        color: #00d4ff !important;
    }
    
    .btn-outline-accent {
        border-color: #00d4ff;
        color: #00d4ff;
    }
    
    .btn-outline-accent:hover {
        background: #00d4ff;
        color: #000;
    }
    
    .form-control:focus {
        border-color: #00d4ff;
        box-shadow: 0 0 0 0.2rem rgba(0, 212, 255, 0.25);
    }
    
    .form-text {
        color: #b0b0b0 !important;
    }
</style>
@endsection