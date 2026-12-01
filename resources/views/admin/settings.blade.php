@extends('layouts.admin')

@section('title', 'Pengaturan Admin')

@section('content')
    <div class="admin-page-header">
        <div><p class="admin-eyebrow">Akun & Keamanan</p><h1>Pengaturan</h1></div>
    </div>

    <div class="admin-settings-grid">
        <div class="admin-form-card">
            <h2>Profil Admin</h2>
            <form method="POST" action="{{ route('admin.settings.profile') }}">
                @csrf
                @method('PUT')
                <div class="admin-form-group"><label for="name">Nama lengkap</label><input id="name" type="text" name="name" value="{{ old('name', $admin->name) }}" required></div>
                <div class="admin-form-group"><label for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email', $admin->email) }}" required></div>
                <button type="submit" class="admin-primary-button">Simpan Profil</button>
            </form>
        </div>

        <div class="admin-form-card">
            <h2>Ubah Password</h2>
            <form method="POST" action="{{ route('admin.settings.password') }}">
                @csrf
                @method('PUT')
                <div class="admin-form-group"><label for="current_password">Password saat ini</label><input id="current_password" type="password" name="current_password" required></div>
                <div class="admin-form-group"><label for="password">Password baru</label><input id="password" type="password" name="password" minlength="8" required></div>
                <div class="admin-form-group"><label for="password_confirmation">Konfirmasi password baru</label><input id="password_confirmation" type="password" name="password_confirmation" minlength="8" required></div>
                <button type="submit" class="admin-primary-button">Ubah Password</button>
            </form>
        </div>
    </div>
@endsection
