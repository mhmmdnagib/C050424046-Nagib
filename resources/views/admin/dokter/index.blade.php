@extends('layouts.app')

@section('title', 'Daftar Dokter')

@section('content')
<div class="container-fluid">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
        <h2 style="margin: 0; color: #2d3436; font-weight: 700;">Manajemen Dokter</h2>
        <a href="{{ route('dokter.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Dokter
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
                        <th>Nama Dokter</th>
                        <th>NIP</th>
                        <th>Spesialisasi</th>
                        <th>Poli</th>
                        <th>No. Telepon</th>
                        <th>Alamat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($dokters as $dokter)
                        <tr>
                            <td><strong>{{ $dokter->nama_dokter }}</strong></td>
                            <td>{{ $dokter->nip }}</td>
                            <td>{{ $dokter->spesialisasi }}</td>
                            <td>
                                <span class="badge bg-primary">{{ $dokter->poli->nama_poli ?? '-' }}</span>
                            </td>
                            <td>{{ $dokter->no_telepon ?? '-' }}</td>
                            <td>{{ Str::limit($dokter->alamat ?? '-', 30) }}</td>
                            <td>
                                <a href="{{ route('dokter.edit', $dokter->id) }}" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('dokter.destroy', $dokter->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                Belum ada data dokter
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div style="margin-top: 20px;">
            {{ $dokters->links('pagination::bootstrap-5') }}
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

    /* Make table data text black for better readability in Manajemen Dokter */
    .table.table-hover tbody td {
        color: #0b0c0f !important;
    }

    .table.table-hover tbody td strong {
        color: #0b0c0f !important;
    }
</style>
@endsection
