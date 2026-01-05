@extends('layouts.user.app')

@section('title', 'Jadwal Berobat')

@section('content')
<div class="container mt-4">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2>
                <i class="bi bi-calendar-event"></i> Jadwal Berobat Saya
            </h2>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('user.jadwal.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Buat Jadwal Baru
            </a>
        </div>
    </div>

    @if ($message = Session::get('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle"></i> {{ $message }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if ($jadwals->count() > 0)
        <div class="row">
            @foreach ($jadwals as $jadwal)
                <div class="col-md-6 mb-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h5 class="card-title">
                                <i class="bi bi-hospital"></i> {{ $jadwal->poli->nama_poli }}
                            </h5>
                            @if($jadwal->nomor_antrian)
                                <div style="margin-top: 5px;">
                                    <span style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 5px 12px; border-radius: 20px; font-weight: bold; font-size: 14px;">
                                        <i class="bi bi-ticket-perforated"></i> {{ $jadwal->nomor_antrian }}
                                    </span>
                                </div>
                            @endif
                        </div>
                                    {{ $jadwal->status_label }}
                                </span>
                            </div>

                            <div class="jadwal-info mb-3">
                                <p class="mb-2">
                                    <strong><i class="bi bi-calendar-check"></i> Tanggal:</strong><br>
                                    {{ \Carbon\Carbon::parse($jadwal->tanggal_kunjungan)->format('d F Y') }}
                                </p>
                                <p class="mb-2">
                                    <strong><i class="bi bi-clock"></i> Jam:</strong><br>
                                    {{ $jadwal->jam_kunjungan }}
                                </p>
                                @if ($jadwal->dokter)
                                    <p class="mb-2">
                                        <strong><i class="bi bi-person-badge"></i> Dokter:</strong><br>
                                        Dr. {{ $jadwal->dokter->nama_dokter }}
                                    </p>
                                @endif
                                <p class="mb-2">
                                    <strong><i class="bi bi-chat-dots"></i> Keluhan:</strong><br>
                                    <small style="color: #636e72;">{{ Str::limit($jadwal->keluhan, 100) }}</small>
                                </p>
                            </div>

                            @if ($jadwal->status === 'pending')
                                <div class="d-flex gap-2 mb-2">
                                    <a href="{{ route('user.jadwal.antrian', $jadwal) }}" class="btn btn-sm btn-info flex-fill">
                                        <i class="bi bi-ticket-perforated"></i> Lihat Antrian
                                    </a>
                                </div>
                                <div class="btn-group w-100" role="group">
                                    <a href="{{ route('user.jadwal.edit', $jadwal) }}" class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    <form method="POST" action="{{ route('user.jadwal.destroy', $jadwal) }}" class="d-inline" 
                                          onsubmit="return confirm('Yakin ingin membatalkan jadwal ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="bi bi-trash"></i> Batalkan
                                        </button>
                                    </form>
                                </div>
                            @else
                                @if($jadwal->nomor_antrian)
                                    <a href="{{ route('user.jadwal.antrian', $jadwal) }}" class="btn btn-sm btn-outline-info w-100 mb-2">
                                        <i class="bi bi-ticket-perforated"></i> Lihat Antrian
                                    </a>
                                @endif
                                <small class="text-muted">
                                    <i class="bi bi-info-circle"></i> Jadwal tidak dapat diubah atau dibatalkan
                                </small>
                            @endif
                        </div>
                        <div class="card-footer bg-light">
                            <small class="text-muted">
                                <i class="bi bi-clock-history"></i> Dibuat: {{ $jadwal->created_at->format('d M Y H:i') }}
                            </small>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <nav aria-label="Page navigation" class="mt-4">
            {{ $jadwals->links() }}
        </nav>
    @else
        <div class="alert alert-info text-center py-5">
            <i class="bi bi-calendar-x" style="font-size: 3rem; display: block; margin-bottom: 10px;"></i>
            <h5>Belum Ada Jadwal Berobat</h5>
            <p>Buat jadwal berobat pertama Anda sekarang untuk memulai konsultasi dengan dokter.</p>
            <a href="{{ route('user.jadwal.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Buat Jadwal
            </a>
        </div>
    @endif
</div>

<style>
    .card {
        border: none;
        border-radius: 8px;
        transition: transform 0.3s, box-shadow 0.3s;
    }

    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15) !important;
    }

    .jadwal-info p {
        color: #2d3436;
    }

    .btn-group {
        gap: 5px;
    }
</style>
@endsection
