@extends('layouts.app')

@section('title', 'Daftar Riwayat Medis')

@section('content')
<div class="container-fluid">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
        <h2 style="margin: 0; color: #2d3436; font-weight: 700;">Manajemen Riwayat Medis</h2>
        <a href="{{ route('riwayat-medis.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Riwayat
        </a>
    </div>

    @if ($message = Session::get('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle"></i> {{ $message }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="table-container">
        <div style="overflow-x: auto;">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th><input type="checkbox" /></th>
                        <th>ID_PEMERIKSAAN</th>
                        <th>ID_REKAM_MEDIS</th>
                        <th>ID_DOKTER</th>
                        <th>ID_POLI</th>
                        <th>TEKANAN_DARAH</th>
                        <th>SUHU_TUBUH</th>
                        <th>BERAT_BADAN</th>
                        <th>TINGGI_BADAN</th>
                        <th>DIAGNOSIS</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($riwayats as $riwayat)
                        <tr>
                            <td><input type="checkbox" /></td>
                            <td>{{ $riwayat->id }}</td>
                            <td>{{ $riwayat->pasien->nama_pasien ?? ('Pasien #' . $riwayat->pasien_id) }}</td>
                            <td>{{ $riwayat->dokter->nama_dokter ?? ('Dokter #' . $riwayat->dokter_id) }}</td>
                            <td>{{ $riwayat->poli->nama_poli ?? ('Poli #' . $riwayat->poli_id) }}</td>
                            <td>
                                @if(!empty($riwayat->tekanan_darah))
                                    {{ $riwayat->tekanan_darah }}
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                @if(isset($riwayat->suhu_tubuh))
                                    {{ number_format($riwayat->suhu_tubuh, 1) }} °C
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                @if(isset($riwayat->berat_badan))
                                    {{ number_format($riwayat->berat_badan, 2) }} kg
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                @if(isset($riwayat->tinggi_badan))
                                    {{ number_format($riwayat->tinggi_badan, 2) }} cm
                                @else
                                    -
                                @endif
                            </td>
                            <td>{{ $riwayat->diagnosis ? Str::limit($riwayat->diagnosis, 60) : '-' }}</td>
                            <td style="white-space: nowrap;">
                                <a href="{{ route('riwayat-medis.edit', ['riwayat_medi' => $riwayat->id]) }}" class="btn btn-sm btn-outline-primary" title="Ubah">Ubah</a>
                                <form action="{{ route('riwayat-medis.duplicate', ['riwayatMedis' => $riwayat->id]) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-secondary" title="Salin">Salin</button>
                                </form>
                                <form action="{{ route('riwayat-medis.destroy', ['riwayat_medi' => $riwayat->id]) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin hapus?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="text-center text-muted py-4">
                                Belum ada data riwayat medis
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div style="margin-top: 20px;">
            {{ $riwayats->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>

<style>
    .btn-primary, .btn-warning, .btn-danger {
        padding: 6px 12px;
        font-size: 12px;
        border-radius: 6px;
    }

    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        color: white;
    }

    .btn-primary:hover {
        opacity: 0.9;
        color: white;
    }

    .btn-warning {
        background-color: #ffc107;
        border: none;
        color: white;
    }

    .btn-warning:hover {
        background-color: #e0a800;
        color: white;
    }

    .btn-danger {
        background-color: #dc3545;
        border: none;
        color: white;
    }

    .btn-danger:hover {
        background-color: #c82333;
        color: white;
    }

    .alert {
        border-radius: 8px;
        border: none;
        margin-bottom: 20px;
    }

    .badge {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
    }

    /* Make table data text black for better readability in Manajemen Riwayat Medis */
    .table.table-hover tbody td {
        color: #0b0c0f !important;
    }

    .table.table-hover tbody td small {
        color: #0b0c0f !important;
    }
</style>
@endsection
