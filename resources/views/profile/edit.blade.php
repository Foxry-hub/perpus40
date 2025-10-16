@extends('layouts.app')

@section('title', 'Edit Profil')

@push('styles')
<style>
    .profile-card {
        background: white;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    }
    .profile-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 2rem;
        border-radius: 15px 15px 0 0;
    }
    .avatar-upload {
        position: relative;
        width: 150px;
        height: 150px;
        margin: 0 auto;
    }
    .avatar-preview {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        border: 5px solid white;
        object-fit: cover;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }
    .avatar-edit {
        position: absolute;
        bottom: 10px;
        right: 10px;
        background: #667eea;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        box-shadow: 0 2px 8px rgba(0,0,0,0.2);
    }
    .avatar-edit:hover {
        background: #764ba2;
    }
    .avatar-edit input[type="file"] {
        display: none;
    }
    .form-section {
        padding: 2rem;
    }
    .section-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: #2d3748;
        margin-bottom: 1.5rem;
        padding-bottom: 0.5rem;
        border-bottom: 2px solid #e2e8f0;
    }
    .form-label {
        font-weight: 600;
        color: #4a5568;
        margin-bottom: 0.5rem;
    }
    .form-control, .form-select {
        border: 2px solid #e2e8f0;
        border-radius: 8px;
        padding: 0.65rem 1rem;
        transition: all 0.3s;
    }
    .form-control:focus, .form-select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }
    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        padding: 0.75rem 2rem;
        border-radius: 8px;
        font-weight: 600;
    }
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
    }
    .badge-role {
        background: rgba(255,255,255,0.2);
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-size: 0.85rem;
    }
</style>
@endpush

@section('content')
<div class="container py-5">
    <div class="row">
        <!-- Left Column - Profile Info -->
        <div class="col-md-4 mb-4">
            <div class="profile-card">
                <div class="profile-header text-center">
                    <h5 class="mb-3">Profil Saya</h5>
                    
                    <!-- Avatar Upload (Only for Peminjam) -->
                    <div class="avatar-upload">
                        @if(Auth::user()->role === 'peminjam')
                            <img src="{{ Auth::user()->profile && Auth::user()->profile->avatar ? asset('storage/' . Auth::user()->profile->avatar) : 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name) . '&size=150&background=667eea&color=fff' }}" 
                                 alt="Avatar" class="avatar-preview" id="avatarPreview">
                            <label for="avatarInput" class="avatar-edit">
                                <i class="fas fa-camera text-white"></i>
                            </label>
                        @else
                            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&size=150&background=667eea&color=fff" 
                                 alt="Avatar" class="avatar-preview">
                        @endif
                    </div>
                    
                    <h6 class="mt-3 mb-1">{{ Auth::user()->name }}</h6>
                    <span class="badge-role">
                        <i class="fas fa-user me-1"></i>{{ ucfirst(Auth::user()->role) }}
                    </span>
                </div>
                
                <div class="form-section">
                    <div class="mb-3">
                        <small class="text-muted d-block"><i class="fas fa-envelope me-2"></i>Email</small>
                        <strong>{{ Auth::user()->email }}</strong>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block"><i class="fas fa-calendar me-2"></i>Bergabung</small>
                        <strong>{{ Auth::user()->created_at->format('d F Y') }}</strong>
                    </div>
                    @if(Auth::user()->profile)
                        <div class="mb-3">
                            <small class="text-muted d-block"><i class="fas fa-check-circle me-2"></i>Status</small>
                            @if(Auth::user()->profile->is_complete)
                                <span class="badge bg-success">Profil Lengkap</span>
                            @else
                                <span class="badge bg-warning">Profil Belum Lengkap</span>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Right Column - Edit Form -->
        <div class="col-md-8">
            <div class="profile-card">
                <div class="profile-header">
                    <h5 class="mb-0">
                        <i class="fas fa-edit me-2"></i>Edit Informasi Profil
                    </h5>
                </div>
                
                <div class="form-section">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- Hidden Avatar Input (Only for Peminjam) -->
                        @if(Auth::user()->role === 'peminjam')
                            <input type="file" id="avatarInput" name="avatar" accept="image/*" style="display: none;">
                        @endif

                        <!-- Bio & Other Details Section -->
                        <div class="section-title">
                            <i class="fas fa-user-circle me-2"></i>Informasi Akun
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="name" class="form-label">Nama Display</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                    id="name" name="name" value="{{ old('name', Auth::user()->name) }}" required>
                                <small class="text-muted">Nama yang ditampilkan di sistem</small>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="full_name" class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control @error('full_name') is-invalid @enderror" 
                                    id="full_name" name="full_name" value="{{ old('full_name', $profile->full_name) }}" required>
                                <small class="text-muted">Sesuai identitas resmi</small>
                                @error('full_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="nisn" class="form-label">NISN</label>
                                <input type="text" class="form-control @error('nisn') is-invalid @enderror" 
                                    id="nisn" name="nisn" value="{{ old('nisn', $profile->nisn) }}" required>
                                @error('nisn')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="birth_date" class="form-label">Tanggal Lahir</label>
                                <input type="date" class="form-control @error('birth_date') is-invalid @enderror" 
                                    id="birth_date" name="birth_date" value="{{ old('birth_date', $profile->birth_date ? $profile->birth_date->format('Y-m-d') : '') }}" required>
                                @error('birth_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="phone" class="form-label">Nomor Telepon</label>
                                <input type="tel" class="form-control @error('phone') is-invalid @enderror" 
                                    id="phone" name="phone" value="{{ old('phone', $profile->phone) }}" required>
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-12">
                                <label for="address" class="form-label">Alamat</label>
                                <textarea class="form-control @error('address') is-invalid @enderror" 
                                    id="address" name="address" rows="2" required>{{ old('address', $profile->address) }}</textarea>
                                @error('address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-12">
                                <label for="bio" class="form-label">Bio (Opsional)</label>
                                <textarea class="form-control @error('bio') is-invalid @enderror" 
                                    id="bio" name="bio" rows="2" placeholder="Ceritakan tentang diri Anda...">{{ old('bio', $profile->bio) }}</textarea>
                                @error('bio')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Change Password Section (Only for Peminjam) -->
                        @if(Auth::user()->role === 'peminjam')
                            <div class="section-title mt-4">
                                <i class="fas fa-lock me-2"></i>Ubah Password
                            </div>

                            <div class="row g-3 mb-4">
                                <div class="col-md-12">
                                    <label for="current_password" class="form-label">Password Saat Ini</label>
                                    <input type="password" class="form-control @error('current_password') is-invalid @enderror" 
                                        id="current_password" name="current_password" placeholder="Kosongkan jika tidak ingin mengubah password">
                                    @error('current_password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="new_password" class="form-label">Password Baru</label>
                                    <input type="password" class="form-control @error('new_password') is-invalid @enderror" 
                                        id="new_password" name="new_password" placeholder="Minimal 8 karakter">
                                    @error('new_password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="new_password_confirmation" class="form-label">Konfirmasi Password Baru</label>
                                    <input type="password" class="form-control" 
                                        id="new_password_confirmation" name="new_password_confirmation" placeholder="Ulangi password baru">
                                </div>
                            </div>
                        @endif

                        <div class="text-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
// Preview avatar before upload
document.getElementById('avatarInput')?.addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('avatarPreview').src = e.target.result;
        }
        reader.readAsDataURL(file);
    }
});
</script>
@endpush
@endsection