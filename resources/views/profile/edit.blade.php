@extends('layouts.app')

@section('title', 'Profil Saya')
@section('page-title', 'Profil Saya')

@section('content')
<div class="row">
    {{-- Kartu Upload Foto & Info Profil --}}
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-user-edit mr-2 text-primary"></i>Informasi Profil & Foto</h3>
            </div>
            <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                @csrf
                @method('patch')
                <div class="card-body">
                    <div class="text-center mb-4">
                        @if ($user->foto)
                            <img src="{{ asset('storage/' . $user->foto) }}" alt="{{ $user->name }}"
                                 class="img-circle elevation-2" style="width: 100px; height: 100px; object-fit: cover;">
                        @else
                            <div class="mx-auto d-flex align-items-center justify-content-center rounded-circle bg-primary text-white font-weight-bold"
                                 style="width: 100px; height: 100px; font-size: 2.2rem;">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                        @endif
                    </div>

                    <div class="form-group">
                        <label for="foto">Ganti Foto Profil</label>
                        <input type="file" id="foto" name="foto" accept="image/*" class="form-control-file @error('foto') is-invalid @enderror">
                        <small class="form-text text-muted">Format: JPG, PNG, WEBP (Maks. 2 MB)</small>
                        @error('foto')
                            <span class="invalid-feedback d-block">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="name">Nama Lengkap</label>
                        <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name', $user->name) }}" required>
                        @error('name')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="email">Alamat Email</label>
                        <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email', $user->email) }}" required>
                        @error('email')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                </div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save mr-1"></i> Simpan Perubahan
                    </button>
                    @if (session('status') === 'profile-updated')
                        <span class="text-success font-weight-bold"><i class="fas fa-check mr-1"></i>Profil berhasil disimpan!</span>
                    @endif
                </div>
            </form>
        </div>
    </div>

    {{-- Kartu Ubah Password --}}
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-key mr-2 text-warning"></i>Ubah Password</h3>
            </div>
            <form method="post" action="{{ route('password.update') }}">
                @csrf
                @method('put')
                <div class="card-body">
                    <div class="form-group">
                        <label for="current_password">Password Saat Ini</label>
                        <input type="password" id="current_password" name="current_password"
                               class="form-control @error('current_password', 'updatePassword') is-invalid @enderror" required>
                        @error('current_password', 'updatePassword')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password">Password Baru</label>
                        <input type="password" id="password" name="password"
                               class="form-control @error('password', 'updatePassword') is-invalid @enderror" required>
                        @error('password', 'updatePassword')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation">Konfirmasi Password Baru</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
                    </div>
                </div>
                <div class="card-footer d-flex align-items-center justify-content-between">
                    <button type="submit" class="btn btn-warning text-dark font-weight-bold">
                        <i class="fas fa-lock mr-1"></i> Perbarui Password
                    </button>
                    @if (session('status') === 'password-updated')
                        <span class="text-success font-weight-bold"><i class="fas fa-check mr-1"></i>Password diperbarui!</span>
                    @endif
                </div>
            </form>
        </div>
    </div>
</div>
@endsection