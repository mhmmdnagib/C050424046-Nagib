@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid">
    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3 col-sm-6">
            <div class="stat-card primary">
                <div class="stat-icon primary">
                    <i class="bi bi-people-fill"></i>
                </div>
                <div class="stat-number">{{ $totalPasien }}</div>
                <div class="stat-label">Total Pasien</div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="stat-card success">
                <div class="stat-icon success">
                    <i class="bi bi-person-badge-fill"></i>
                </div>
                <div class="stat-number">{{ $totalDokter }}</div>
                <div class="stat-label">Total Dokter</div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="stat-card warning">
                <div class="stat-icon warning">
                    <i class="bi bi-hospital-fill"></i>
                </div>
                <div class="stat-number">{{ $totalPoli }}</div>
                <div class="stat-label">Total Poli</div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6">
            <div class="stat-card info">
                <div class="stat-icon info">
                    <i class="bi bi-calendar-check-fill"></i>
                </div>
                <div class="stat-number">{{ $kunjunganHariIni }}</div>
                <div class="stat-label">Kunjungan Hari Ini</div>
            </div>
        </div>
    </div>

    <!-- Statistics Overview -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="stat-card" style="border-left-color: var(--primary-color);">
                <div style="display: flex; align-items: center; gap: 15px;">
                    <div style="font-size: 32px; color: var(--primary-color);">
                        <i class="bi bi-file-medical-fill"></i>
                    </div>
                    <div>
                        <div style="font-size: 32px; font-weight: bold; color: var(--text-main);">{{ $totalKunjungan }}</div>
                        <div style="color: var(--text-muted); margin-top: 5px;">Total Kunjungan Pasien</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Row -->
    <div class="row">
        <!-- Riwayat Kunjungan Terbaru -->
        <div class="col-lg-8">
            <div class="table-container">
                        <style>
                            /* Force readable (black) text for tables in this dashboard section only */
                            .table-container .table thead th,
                            .table-container .table tbody td {
                                color: #0b0c0f !important;
                            }
                            .table-container .table tbody td small {
                                color: #0b0c0f !important;
                            }
                        </style>
                <h5>
                    <i class="bi bi-clock-history"></i>
                    Riwayat Kunjungan Terbaru
                </h5>
                <div style="overflow-x: auto;">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Pasien</th>
                                <th>Dokter</th>
                                <th>Poli</th>
                                <th>Keluhan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($riwayatTerbaru as $riwayat)
                                <tr>
                                    <td>
                                        <small class="text-muted">
                                            {{ $riwayat->tanggal_kunjungan->format('d/m/Y H:i') }}
                                        </small>
                                    </td>
                                    <td>
                                        <strong>{{ $riwayat->pasien->nama_pasien }}</strong>
                                    </td>
                                    <td>
                                        {{ $riwayat->dokter->nama_dokter }}
                                    </td>
                                    <td>
                                        <span class="badge bg-primary">{{ $riwayat->poli->nama_poli }}</span>
                                    </td>
                                    <td>
                                        <small>{{ Str::limit($riwayat->keluhan, 30) }}</small>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">
                                        Belum ada riwayat kunjungan
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Sidebar Stats -->
        <div class="col-lg-4">
            <!-- Poli Terpopuler -->
            <div class="table-container">
                <h5>
                    <i class="bi bi-trending-up"></i>
                    Poli Terpopuler
                </h5>
                <div style="max-height: 300px; overflow-y: auto;">
                    @forelse($poliTerpopuler as $poli)
                        <div style="padding: 12px 0; border-bottom: 1px solid var(--border-muted); display: flex; justify-content: space-between; align-items: center;">
                            <div>
                                <div style="font-weight: 600; color: var(--text-main);">{{ $poli->nama_poli }}</div>
                                <small style="color: var(--text-muted);">Kunjungan</small>
                            </div>
                            <div style="background: var(--bg-elevated); color: var(--primary-color); padding: 6px 12px; border-radius: 20px; font-weight: 600; font-size: 14px; border: 1px solid rgba(212,175,55,0.35);">
                                {{ $poli->riwayat_medis_count }}
                            </div>
                        </div>
                    @empty
                        <div class="text-center text-muted py-4">
                            Belum ada data poli
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Dokter Teratas -->
            <div class="table-container">
                <h5>
                    <i class="bi bi-star-fill"></i>
                    Dokter Teratas
                </h5>
                <div style="max-height: 300px; overflow-y: auto;">
                    @forelse($dokterTeratas as $dokter)
                        <div style="padding: 12px 0; border-bottom: 1px solid var(--border-muted); display: flex; justify-content: space-between; align-items: center;">
                            <div>
                                <div style="font-weight: 600; color: var(--text-main);">{{ $dokter->nama_dokter }}</div>
                                <small style="color: var(--text-muted);">{{ $dokter->poli->nama_poli }}</small>
                            </div>
                            <div style="background: var(--bg-elevated); color: #5cb85c; padding: 6px 12px; border-radius: 20px; font-weight: 600; font-size: 14px; border: 1px solid rgba(92,184,92,0.35);">
                                {{ $dokter->riwayat_medis_count }}
                            </div>
                        </div>
                    @empty
                        <div class="text-center text-muted py-4">
                            Belum ada data dokter
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
