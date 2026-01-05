@extends('layouts.user.app')

@section('title', 'Profil Saya')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="page-header mb-4">
        <h2 class="profile-header-title" style="color:#ffffff;"><i class="bi bi-person-circle"></i> Profil Saya</h2>
        <p class="text-muted">Kelola informasi pribadi dan riwayat medis Anda</p>
    </div>

    @if($pasien)
        <div class="row">
            <!-- Left Column - Profile Info -->
            <div class="col-lg-4 mb-4">
                <!-- Profile Card -->
                <div class="card profile-card shadow-sm">
                    <div class="card-body text-center">
                        <div class="profile-avatar mb-3">
                            <i class="bi bi-person-circle"></i>
                        </div>
                        <h4 class="mb-1">{{ $pasien->nama_pasien }}</h4>
                        <p class="text-muted mb-2">
                            <small><i class="bi bi-hospital"></i> No. RM: {{ $pasien->no_rm }}</small>
                        </p>
                        <div class="profile-stats">
                            <div class="stat-item">
                                <i class="bi bi-calendar-check"></i>
                                <span>{{ $pasien->umur }} Tahun</span>
                            </div>
                            <div class="stat-item">
                                <i class="bi bi-gender-{{ $pasien->jenis_kelamin == 'Laki-laki' ? 'male' : 'female' }}"></i>
                                <span>{{ $pasien->jenis_kelamin }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Info Card -->
                <div class="card shadow-sm mt-3">
                    <div class="card-header bg-light">
                        <h6 class="mb-0"><i class="bi bi-info-circle"></i> Informasi Kontak</h6>
                    </div>
                    <div class="card-body">
                        <div class="info-item">
                            <i class="bi bi-telephone"></i>
                            <div>
                                <small class="text-muted">Telepon</small>
                                <p class="mb-0">{{ $pasien->no_telepon ?: '-' }}</p>
                            </div>
                        </div>
                        <div class="info-item">
                            <i class="bi bi-geo-alt"></i>
                            <div>
                                <small class="text-muted">Alamat</small>
                                <p class="mb-0">{{ $pasien->alamat ?: '-' }}</p>
                            </div>
                        </div>
                        <div class="info-item">
                            <i class="bi bi-calendar3"></i>
                            <div>
                                <small class="text-muted">Tanggal Lahir</small>
                                <p class="mb-0">{{ $pasien->tanggal_lahir->format('d F Y') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column - Edit Form & Recent Activity -->
            <div class="col-lg-8">
                <!-- Success Message -->
                @if ($message = Session::get('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle"></i> {{ $message }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-triangle"></i> <strong>Terjadi Kesalahan!</strong>
                        <ul class="mb-0 mt-2">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <!-- Edit Profile Form -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="bi bi-pencil-square"></i> Edit Profil</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('user.profile.update', $pasien->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="nama_pasien" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                        <input type="text" id="nama_pasien" name="nama_pasien" 
                                               class="form-control @error('nama_pasien') is-invalid @enderror" 
                                               value="{{ old('nama_pasien', $pasien->nama_pasien) }}" required>
                                        @error('nama_pasien') 
                                            <div class="invalid-feedback">{{ $message }}</div> 
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="no_rm" class="form-label">No. Rekam Medis</label>
                                        <input type="text" id="no_rm" class="form-control" value="{{ $pasien->no_rm }}" disabled readonly>
                                        <small class="text-muted">No. RM tidak dapat diubah</small>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="jenis_kelamin" class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                                        <select id="jenis_kelamin" name="jenis_kelamin" 
                                                class="form-select @error('jenis_kelamin') is-invalid @enderror" required>
                                            <option value="Laki-laki" {{ old('jenis_kelamin', $pasien->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                            <option value="Perempuan" {{ old('jenis_kelamin', $pasien->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                                        </select>
                                        @error('jenis_kelamin') 
                                            <div class="invalid-feedback">{{ $message }}</div> 
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="tanggal_lahir" class="form-label">Tanggal Lahir <span class="text-danger">*</span></label>
                                        <input type="date" id="tanggal_lahir" name="tanggal_lahir" 
                                               class="form-control @error('tanggal_lahir') is-invalid @enderror" 
                                               value="{{ old('tanggal_lahir', $pasien->tanggal_lahir->format('Y-m-d')) }}" 
                                               max="{{ date('Y-m-d') }}" required>
                                        @error('tanggal_lahir') 
                                            <div class="invalid-feedback">{{ $message }}</div> 
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <div class="form-group mb-3">
                                <label for="no_telepon" class="form-label">No. Telepon</label>
                                <input type="text" id="no_telepon" name="no_telepon" 
                                       class="form-control @error('no_telepon') is-invalid @enderror" 
                                       value="{{ old('no_telepon', $pasien->no_telepon) }}"
                                       placeholder="Contoh: 081234567890">
                                @error('no_telepon') 
                                    <div class="invalid-feedback">{{ $message }}</div> 
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label for="alamat" class="form-label">Alamat</label>
                                <textarea id="alamat" name="alamat" 
                                          class="form-control @error('alamat') is-invalid @enderror" 
                                          rows="3" placeholder="Alamat lengkap">{{ old('alamat', $pasien->alamat) }}</textarea>
                                @error('alamat') 
                                    <div class="invalid-feedback">{{ $message }}</div> 
                                @enderror
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-save"></i> Simpan Perubahan
                                </button>
                                <a href="{{ route('user.dashboard') }}" class="btn btn-outline-secondary">
                                    <i class="bi bi-arrow-left"></i> Kembali
                                </a>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Recent Appointments -->
                @if(isset($jadwalTerbaru) && $jadwalTerbaru->count() > 0)
                <div class="card shadow-sm">
                    <div class="card-header bg-light">
                        <h6 class="mb-0"><i class="bi bi-calendar-event"></i> Jadwal Terbaru</h6>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Poli</th>
                                        <th>Dokter</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($jadwalTerbaru as $jadwal)
                                    <tr>
                                        <td>
                                            <small>{{ $jadwal->tanggal_kunjungan->format('d M Y') }}</small><br>
                                            <small class="text-muted">{{ $jadwal->jam_kunjungan }}</small>
                                        </td>
                                        <td>{{ $jadwal->poli->nama_poli }}</td>
                                        <td>Dr. {{ $jadwal->dokter->nama_dokter }}</td>
                                        <td>
                                            @if($jadwal->status == 'pending')
                                                <span class="badge bg-warning">Menunggu</span>
                                            @elseif($jadwal->status == 'selesai')
                                                <span class="badge bg-success">Selesai</span>
                                            @else
                                                <span class="badge bg-secondary">{{ $jadwal->status }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer bg-light text-center">
                        <a href="{{ route('user.jadwal.index') }}" class="text-decoration-none">
                            Lihat Semua Jadwal <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
                @endif
            </div>
        </div>
    @else
        <div class="alert alert-warning shadow-sm" role="alert">
            <h5 class="alert-heading"><i class="bi bi-exclamation-triangle"></i> Data Tidak Ditemukan</h5>
            <p>Data pasien Anda tidak ditemukan dalam sistem. Ini mungkin terjadi karena:</p>
            <ul>
                <li>Akun Anda belum terhubung dengan data pasien</li>
                <li>Terjadi kesalahan pada sistem</li>
            </ul>
            <hr>
            <p class="mb-0">Silakan hubungi administrator rumah sakit untuk bantuan lebih lanjut.</p>
            <div class="mt-3">
                <a href="{{ route('user.dashboard') }}" class="btn btn-warning">
                    <i class="bi bi-house"></i> Kembali ke Dashboard
                </a>
            </div>
        </div>
    @endif
</div>

<style>
    .profile-card {
        border: none;
        border-radius: 12px;
    }

    .profile-avatar {
        width: 120px;
        height: 120px;
        margin: 0 auto;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 60px;
        color: white;
    }

    .profile-stats {
        display: flex;
        justify-content: space-around;
        margin-top: 20px;
        padding-top: 20px;
        border-top: 1px solid #e9ecef;
    }

    .stat-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 5px;
    }

    .stat-item i {
        font-size: 24px;
        color: #667eea;
    }

    .stat-item span {
        font-size: 14px;
        font-weight: 600;
        color: #2d3436;
    }

    .info-item {
        display: flex;
        gap: 15px;
        padding: 12px 0;
        border-bottom: 1px solid #f1f3f5;
    }

    .info-item:last-child {
        border-bottom: none;
    }

    .info-item i {
        font-size: 20px;
        color: #667eea;
        width: 30px;
        flex-shrink: 0;
    }

    .info-item div {
        flex: 1;
    }

    .info-item small {
        display: block;
        color: #868e96;
        font-size: 12px;
    }

    .info-item p {
        color: #2d3436;
        font-weight: 500;
    }

    .card {
        border: none;
        border-radius: 12px;
    }

    .card-header {
        border-radius: 12px 12px 0 0 !important;
        border-bottom: none;
        padding: 15px 20px;
    }

    .form-label {
        font-weight: 600;
        color: #2d3436;
        margin-bottom: 8px;
    }

    .form-control, .form-select {
        border-radius: 8px;
        border: 1px solid #e9ecef;
        padding: 10px 15px;
    }

    .form-control:focus, .form-select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    }

    .btn {
        border-radius: 8px;
        padding: 10px 20px;
        font-weight: 600;
    }

    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #5568d3 0%, #65408b 100%);
    }

    .table th {
        font-weight: 600;
        color: #495057;
        font-size: 14px;
        border-bottom: 2px solid #dee2e6;
    }

    .table td {
        vertical-align: middle;
        font-size: 14px;
    }

    .badge {
        font-weight: 600;
        padding: 6px 12px;
        border-radius: 6px;
    }

    .page-header h2 {
        color: #2d3436;
        font-weight: 700;
    }

    .alert {
        border-radius: 12px;
        border: none;
    }
</style>
@endsection
