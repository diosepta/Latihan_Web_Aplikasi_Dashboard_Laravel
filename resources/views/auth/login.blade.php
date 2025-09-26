@extends('layouts.app')

@section('content')
<div class="row justify-content-center align-items-center min-vh-100">
    <div class="col-md-5">
        <div class="card auth-card animate__animated animate__fadeInUp">
            <div class="card-body p-5 text-white">
                <div class="text-center mb-4">
                    <div class="feature-icon mb-3">
                        <i class="fas fa-key"></i>
                    </div>
                    <h2 class="fw-bold glow-text">Akses Dashboard</h2>
                    <p class="text-light">Silakan masuk untuk mengakses akun Anda</p>
                </div>
                
                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    
                    <div class="mb-4">
                        <label for="email" class="form-label">Email</label>
                        <div class="input-group">
                            <span class="input-group-text bg-dark border-end-0">
                                <i class="fas fa-envelope text-accent"></i>
                            </span>
                            <input id="email" type="email" class="form-control bg-dark text-white border-start-0 @error('email') is-invalid @enderror" 
                                   name="email" value="{{ old('email') }}" required autocomplete="email" autofocus
                                   placeholder="Masukkan email Anda">
                        </div>
                        @error('email')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label">Kata Sandi</label>
                        <div class="input-group">
                            <span class="input-group-text bg-dark border-end-0">
                                <i class="fas fa-lock text-accent"></i>
                            </span>
                            <input id="password" type="password" class="form-control bg-dark text-white border-start-0 @error('password') is-invalid @enderror" 
                                   name="password" required autocomplete="current-password"
                                   placeholder="Masukkan kata sandi Anda">
                            <button type="button" class="btn btn-outline-accent" id="togglePassword">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        @error('password')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4 form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label" for="remember">Ingat saya</label>
                    </div>

                    <div class="d-grid mb-4">
                        <button type="submit" class="btn btn-primary btn-lg py-3">
                            <i class="fas fa-sign-in-alt me-2"></i>Masuk ke Dashboard
                        </button>
                    </div>
                    
                    @if (Route::has('password.request'))
                        <div class="text-center">
                            <a href="{{ route('password.request') }}" class="text-decoration-none text-accent">
                                <i class="fas fa-question-circle me-1"></i>Lupa kata sandi?
                            </a>
                        </div>
                    @endif
                </form>
                
                <hr class="my-4 border-light">
                
                <div class="text-center">
                    <p class="mb-0 text-light">Belum punya akun? 
                        <a href="{{ route('register') }}" class="text-decoration-none text-accent fw-semibold">
                            <i class="fas fa-user-plus me-1"></i>Daftar di sini
                        </a>
                    </p>
                </div>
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
</script>

<style>
    .auth-card {
        max-width: 450px;
        margin: 0 auto;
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
</style>
@endsection