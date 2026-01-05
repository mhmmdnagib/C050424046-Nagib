@extends('layouts.app')

@section('title', 'Pengaturan')

@section('content')
<div class="container-fluid">
    <div class="card shadow-sm" style="border-radius: 12px;">
        <div class="card-header bg-primary text-white" style="border-radius: 12px 12px 0 0;">
            <h4 class="mb-0"><i class="bi bi-gear"></i> Pengaturan</h4>
        </div>
        <div class="card-body">
            <p class="text-muted mb-4">Pengaturan akun admin. Anda dapat memperbarui informasi dasar di sini.</p>
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Nama Admin</label>
                        <input type="text" class="form-control" value="{{ session('admin_name', 'Admin') }}" disabled>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="text" class="form-control" value="{{ session('admin_email', 'admin@example.com') }}" disabled>
                    </div>
                </div>
            </div>
            <div class="mt-4">
                <a href="{{ route('auth.logout') }}" class="btn btn-outline-danger">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
