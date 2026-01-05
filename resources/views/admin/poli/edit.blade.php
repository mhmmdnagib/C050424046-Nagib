@extends('layouts.app')

@section('title', 'Edit Poli')

@section('content')
<div class="container-fluid">
    <div style="max-width: 600px;">
        <h2 style="margin-bottom: 25px; color: #2d3436; font-weight: 700;">Edit Poli</h2>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('poli.update', $poli->id) }}" method="POST" class="form-container">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="nama_poli">Nama Poli <span style="color: red;">*</span></label>
                <input type="text" id="nama_poli" name="nama_poli" class="form-control @error('nama_poli') is-invalid @enderror" value="{{ old('nama_poli', $poli->nama_poli) }}" required>
                @error('nama_poli') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label for="lokasi">Lokasi</label>
                <input type="text" id="lokasi" name="lokasi" class="form-control @error('lokasi') is-invalid @enderror" value="{{ old('lokasi', $poli->lokasi) }}" placeholder="Lantai 1, Lantai 2">
                @error('lokasi') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label for="deskripsi">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" class="form-control" rows="4">{{ old('deskripsi', $poli->deskripsi) }}</textarea>
            </div>

            <div style="display: flex; gap: 10px; margin-top: 25px;">
                <button type="submit" class="btn btn-primary" style="flex: 1;">
                    <i class="bi bi-save"></i> Perbarui
                </button>
                <a href="{{ route('poli.index') }}" class="btn btn-secondary" style="flex: 1;">
                    <i class="bi bi-x"></i> Batal
                </a>
            </div>
        </form>
    </div>
</div>

<style>
    .form-container {
        background: white;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }

    .form-group {
        margin-bottom: 18px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: #2d3436;
    }

    .form-control {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #e9ecef;
        border-radius: 6px;
        font-size: 14px;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    }

    .form-control.is-invalid {
        border-color: #dc3545;
    }

    .btn {
        padding: 10px 20px;
        border: none;
        border-radius: 6px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .btn-primary:hover {
        opacity: 0.9;
        color: white;
    }

    .btn-secondary {
        background-color: #e9ecef;
        color: #2d3436;
    }

    .btn-secondary:hover {
        background-color: #dee2e6;
        color: #2d3436;
    }

    .alert {
        border-radius: 8px;
        border: none;
        margin-bottom: 20px;
    }
</style>
@endsection
