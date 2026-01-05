@extends('layouts.user.app')

@section('title', 'Dashboard Pasien')

@section('content')
<!-- Page Header -->
<div class="page-header">
    <h1>Selamat Datang</h1>
    <p>Dashboard Informasi Kesehatan Anda</p>
</div>

@if($pasien)
    <!-- Stat Boxes -->
    <div class="row mb-4">
        <div class="col-md-4 col-sm-6">
            <div class="stat-box">
                <div class="stat-icon">
                    <i class="bi bi-file-medical"></i>
                </div>
                <div class="stat-number">{{ $totalKunjungan }}</div>
                <div class="stat-label">Total Kunjungan</div>
            </div>
        </div>

        <div class="col-md-4 col-sm-6">
            <div class="stat-box">
                <div class="stat-icon">
                    <i class="bi bi-calendar-check"></i>
                </div>
                <div class="stat-number">{{ \Carbon\Carbon::parse(config('app.launch_date'))->diffInMonths(now()) }}</div>
                <div class="stat-label">Bulan Terdaftar</div>
            </div>
        </div>

        <div class="col-md-4 col-sm-6">
            <div class="stat-box">
                <div class="stat-icon">
                    <i class="bi bi-calendar-event"></i>
                </div>
                <div class="stat-number">{{ $pasien->umur }}</div>
                <div class="stat-label">Usia Anda</div>
            </div>
        </div>
    </div>

    <!-- Jadwal Berobat Mendatang -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="info-card">
                <h5><i class="bi bi-clock"></i> Jadwal Berobat Mendatang</h5>
                @if($upcomingJadwals && $upcomingJadwals->isNotEmpty())
                    <div class="list-group">
                        @foreach($upcomingJadwals as $jadwal)
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <div><strong>{{ \Carbon\Carbon::parse($jadwal->tanggal_kunjungan)->format('d/m/Y') }} {{ $jadwal->jam_kunjungan ?? '' }}</strong></div>
                                    <div class="text-muted small">{{ optional($jadwal->dokter)->nama_dokter ?? '-' }} • {{ optional($jadwal->poli)->nama_poli ?? '-' }}</div>
                                </div>
                                <div>
                                    <span class="badge bg-{{ $jadwal->status_color }} text-dark">{{ $jadwal->status_label }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center text-muted py-3">Tidak ada jadwal berobat yang akan datang.</div>
                @endif
            </div>
        </div>
    </div>

    <!-- Kunjungan Terakhir -->
    @if($kunjunganTerakhir)
        <div class="info-card mb-4">
            <h5><i class="bi bi-clock-history"></i> Kunjungan Terakhir</h5>
            <div class="info-row">
                <span class="info-label">Tanggal & Waktu</span>
                <span class="info-value">{{ $kunjunganTerakhir->tanggal_kunjungan->format('d/m/Y H:i') }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Dokter</span>
                <span class="info-value">{{ $kunjunganTerakhir->dokter->nama_dokter }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Poli</span>
                <span class="info-value">
                    <span class="badge bg-success">{{ $kunjunganTerakhir->poli->nama_poli }}</span>
                </span>
            </div>
            <div class="info-row">
                <span class="info-label">Keluhan</span>
                <span class="info-value">{{ $kunjunganTerakhir->keluhan }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Diagnosis</span>
                <span class="info-value">{{ $kunjunganTerakhir->diagnosis ?? '-' }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Resep</span>
                <span class="info-value">{{ $kunjunganTerakhir->resep ?? '-' }}</span>
            </div>
        </div>
    @endif

    <!-- Riwayat Medis -->
    <div class="table-card">
        <h5><i class="bi bi-file-earmark-medical"></i> Riwayat Kunjungan Medis</h5>
        <div style="overflow-x: auto;">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Dokter</th>
                        <th>Poli</th>
                        <th>Keluhan</th>
                        <th>Diagnosis</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($riwayatMedis as $riwayat)
                        <tr>
                            <td>
                                <small>{{ $riwayat->tanggal_kunjungan->format('d/m/Y H:i') }}</small>
                            </td>
                            <td>{{ $riwayat->dokter->nama_dokter }}</td>
                            <td>
                                <span class="badge bg-primary">{{ $riwayat->poli->nama_poli }}</span>
                            </td>
                            <td><small>{{ Str::limit($riwayat->keluhan, 30) }}</small></td>
                            <td><small>{{ $riwayat->diagnosis ? Str::limit($riwayat->diagnosis, 25) : '-' }}</small></td>
                            <td>
                                <button class="btn btn-custom btn-custom-primary" data-bs-toggle="modal" data-bs-target="#detailModal{{ $riwayat->id }}">
                                    <i class="bi bi-eye"></i> Lihat
                                </button>
                            </td>
                        </tr>

                        <!-- Modal Detail -->
                        <div class="modal fade" id="detailModal{{ $riwayat->id }}" tabindex="-1">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                                        <h5 class="modal-title">Detail Kunjungan Medis</h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Tanggal & Waktu</label>
                                            <p>{{ $riwayat->tanggal_kunjungan->format('d MMMM Y - H:i') }}</p>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Dokter</label>
                                            <p>{{ $riwayat->dokter->nama_dokter }} ({{ $riwayat->dokter->spesialisasi }})</p>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Poli</label>
                                            <p>{{ $riwayat->poli->nama_poli }}</p>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Keluhan</label>
                                            <p>{{ $riwayat->keluhan }}</p>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Diagnosis</label>
                                            <p>{{ $riwayat->diagnosis ?? '-' }}</p>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Resep</label>
                                            <p>{{ $riwayat->resep ?? '-' }}</p>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Catatan</label>
                                            <p>{{ $riwayat->catatan ?? '-' }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Belum ada riwayat kunjungan
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@else
    <div class="alert alert-warning alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle"></i> <strong>Peringatan!</strong> Data pasien tidak ditemukan. Silakan hubungi admin untuk registrasi.
    </div>
@endif
@endsection
