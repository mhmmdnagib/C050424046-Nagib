@extends('layouts.app')

@section('title', 'Daftar Poli')

@section('content')
<div class="container-fluid">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
        <h2 style="margin: 0; color: #2d3436; font-weight: 700;">Manajemen Poli</h2>
        <a href="{{ route('poli.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Poli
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
                        <th>Aksi</th>
                        <th>ID_POLI</th>
                        <th>NAMA_POLI</th>
                        <th>LOKASI</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($polis as $poli)
                        <tr>
                            <td><input type="checkbox" /></td>
                            <td style="white-space: nowrap;">
                                <a href="{{ route('poli.edit', $poli->id) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                                <form action="{{ route('poli.duplicate', $poli->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-secondary">Salin</button>
                                </form>
                                <form action="{{ route('poli.destroy', $poli->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin hapus?')">Hapus</button>
                                </form>
                            </td>
                            <td>{{ $poli->id }}</td>
                            <td>{{ $poli->nama_poli }}</td>
                            <td>{{ $poli->lokasi ?? $poli->deskripsi ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Belum ada data poli</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div style="margin-top: 20px;">
            {{ $polis->links('pagination::bootstrap-5') }}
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

    /* Make table header and data text black for better readability in Manajemen Poli */
    .table.table-hover thead th {
        color: #0b0c0f !important;
        background: #ffffff !important;
    }

    .table.table-hover tbody td {
        color: #000000 !important;
    }

    .table.table-hover tbody td strong {
        color: #000000 !important;
    }

    /* pagination and misc */
    .pagination .page-link, .table-container h5 {
        color: #0b0c0f !important;
    }
</style>
@endsection
