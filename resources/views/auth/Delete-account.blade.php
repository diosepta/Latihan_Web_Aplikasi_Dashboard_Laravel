@extends('layouts.app')

@section('content')
<div class="row justify-content-center align-items-center min-vh-100">
    <div class="col-md-5">
        <div class="card auth-card animate__animated animate__fadeInUp">
            <div class="card-body p-5 text-white">
                <div class="text-center mb-4">
                    <div class="feature-icon mb-3">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <h2 class="fw-bold text-warning">Hapus Akun</h2>
                    <p class="text-light">Tindakan ini tidak dapat dibatalkan. Semua data akan dihapus permanen.</p>
                </div>

                <form method="POST" action="{{ route('profile.destroy') }}">
                    @csrf
                    @method('DELETE')

                    <div class="alert alert-dark border-warning">
                        <i class="fas fa-info-circle me-2 text-warning"></i>
                        <strong>Peringatan:</strong> Setelah menghapus akun, semua data termasuk profil, foto, dan informasi lainnya akan hilang permanen.
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label">Konfirmasi dengan Kata Sandi</label>
                        <div class="input-group">
                            <span class="input-group-text bg-dark border-end-0">
                                <i class="fas fa-lock text-accent"></i>
                            </span>
                            <input id="password" type="password" class="form-control bg-dark text-white border-start-0 @error('password') is-invalid @enderror" 
                                   name="password" required placeholder="Masukkan kata sandi Anda">
                            <button type="button" class="btn btn-outline-accent" id="togglePassword">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        @error('password')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-grid gap-3">
                        <button type="submit" class="btn btn-danger btn-lg py-3" onclick="return confirm('Yakin ingin menghapus akun? Tindakan ini tidak dapat dibatalkan!')">
                            <i class="fas fa-trash-alt me-2"></i>Hapus Akun Permanen
                        </button>
                        <a href="{{ route('dashboard') }}" class="btn btn-outline-light btn-lg py-3">
                            <i class="fas fa-arrow-left me-2"></i>Kembali ke Dashboard
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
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
        background: rgba(26, 26, 26, 0.9);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 193, 7, 0.3);
    }
    
    .text-warning {
        color: #ffc107 !important;
    }
    
    .alert-dark {
        background: rgba(0, 0, 0, 0.4) !important;
        border: 1px solid #ffc107;
    }
</style>
@endsection