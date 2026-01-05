@extends('layouts.app')

@section('title', 'Daftar Pasien')

@section('content')
<div class="container-fluid">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
        <h2 style="margin: 0; color: #2d3436; font-weight: 700;">Daftar Rekam Medis</h2>
        <a href="{{ route('pasien.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Pasien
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
                        <th>ID_REKAM_MEDIS</th>
                        <th>NIK</th>
                        <th>NAMA_LENGKAP</th>
                        <th>JENIS_KELAMIN</th>
                        <th>TTL</th>
                        <th>ALAMAT</th>
                        <th>NO_TELP</th>
                        <th>GOLONGAN_DARAH</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pasiens as $pasien)
                        <tr>
                            <td><input type="checkbox" /></td>
                            <td>{{ $pasien->id }}</td>
                            <td>{{ $pasien->nik ?? $pasien->no_rm ?? '-' }}</td>
                            <td>{{ $pasien->nama_pasien ?? '-' }}</td>
                            <td>{{ $pasien->jenis_kelamin ?? '-' }}</td>
                            <td>
                                @if(!empty($pasien->tempat_lahir) && $pasien->tanggal_lahir)
                                    {{ $pasien->tempat_lahir }}, {{ $pasien->tanggal_lahir->format('Y-m-d') }}
                                @elseif($pasien->tanggal_lahir)
                                    {{ $pasien->tanggal_lahir->format('Y-m-d') }}
                                @else
                                    -
                                @endif
                            </td>
                            <td>{{ $pasien->alamat ?? '-' }}</td>
                            <td>{{ $pasien->no_telepon ?? '-' }}</td>
                            <td>{{ $pasien->golongan_darah ?? '-' }}</td>
                            <td>
                                @php
                                    $last = $pasien->riwayatMedis->first() ?? null;
                                @endphp
                                @if($last)
                                    <div style="font-weight:600;">{{ $last->tanggal_kunjungan->format('d/m/Y') }}</div>
                                    <div style="font-size:12px;color:#6b7280;">{{ $last->dokter->nama_dokter ?? '-' }} • {{ $last->poli->nama_poli ?? '-' }}</div>
                                @else
                                    -
                                @endif
                            </td>
                            <td style="white-space: nowrap;">
                                <a href="{{ route('pasien.edit', $pasien->id) }}" class="btn btn-sm btn-outline-primary" title="Ubah">Ubah</a>
                                <form action="{{ route('pasien.duplicate', $pasien->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-secondary" title="Salin">Salin</button>
                                </form>
                                <form action="{{ route('pasien.destroy', $pasien->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin hapus?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center text-muted py-4">
                                Belum ada data pasien
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div style="margin-top: 20px;">
            {{ $pasiens->links('pagination::bootstrap-5') }}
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

    /* Make table data text black for better readability in Manajemen Pasien */
    .table.table-hover tbody td {
        color: #0b0c0f !important;
    }

    .table.table-hover tbody td strong {
        color: #0b0c0f !important;
    }
</style>
@endsection
