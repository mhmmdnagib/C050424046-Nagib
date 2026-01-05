@extends('layouts.app')

@section('title', 'Edit Riwayat Medis')

@section('content')
<div class="container-fluid">
    <div style="max-width: 700px;">
        <h2 style="margin-bottom: 25px; color: #2d3436; font-weight: 700;">Edit Riwayat Medis</h2>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('riwayat-medis.update', ['riwayat_medi' => $riwayat->id]) }}" method="POST" class="form-container">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="pasien_id">Pasien <span style="color: red;">*</span></label>
                <select id="pasien_id" name="pasien_id" class="form-control @error('pasien_id') is-invalid @enderror" required>
                    <option value="">-- Pilih Pasien --</option>
                    @foreach($pasiens as $pasien)
                        <option value="{{ $pasien->id }}" {{ old('pasien_id', $riwayat->pasien_id) == $pasien->id ? 'selected' : '' }}>{{ $pasien->nama_pasien }} ({{ $pasien->no_rm }})</option>
                    @endforeach
                </select>
                @error('pasien_id') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label for="dokter_id">Dokter <span style="color: red;">*</span></label>
                <select id="dokter_id" name="dokter_id" class="form-control @error('dokter_id') is-invalid @enderror" required>
                    <option value="">-- Pilih Dokter --</option>
                    @foreach($dokters as $dokter)
                        <option value="{{ $dokter->id }}" {{ old('dokter_id', $riwayat->dokter_id) == $dokter->id ? 'selected' : '' }}>{{ $dokter->nama_dokter }} ({{ $dokter->spesialisasi }})</option>
                    @endforeach
                </select>
                @error('dokter_id') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label for="poli_id">Poli <span style="color: red;">*</span></label>
                <select id="poli_id" name="poli_id" class="form-control @error('poli_id') is-invalid @enderror" required>
                    <option value="">-- Pilih Poli --</option>
                    @foreach($polis as $poli)
                        <option value="{{ $poli->id }}" {{ old('poli_id', $riwayat->poli_id) == $poli->id ? 'selected' : '' }}>{{ $poli->nama_poli }}</option>
                    @endforeach
                </select>
                @error('poli_id') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label for="tanggal_kunjungan">Tanggal & Waktu Kunjungan <span style="color: red;">*</span></label>
                <input type="datetime-local" id="tanggal_kunjungan" name="tanggal_kunjungan" class="form-control @error('tanggal_kunjungan') is-invalid @enderror" value="{{ old('tanggal_kunjungan', $riwayat->tanggal_kunjungan->format('Y-m-d\TH:i')) }}" required>
                @error('tanggal_kunjungan') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label for="keluhan">Keluhan <span style="color: red;">*</span></label>
                <textarea id="keluhan" name="keluhan" class="form-control @error('keluhan') is-invalid @enderror" rows="3" required>{{ old('keluhan', $riwayat->keluhan) }}</textarea>
                @error('keluhan') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label>Vital Signs (Optional)</label>
                <div style="display:flex; gap:10px; flex-wrap:wrap;">
                    <div style="flex:1; min-width:160px;">
                        <label for="tekanan_darah">Tekanan Darah</label>
                        <input type="text" id="tekanan_darah" name="tekanan_darah" class="form-control @error('tekanan_darah') is-invalid @enderror" value="{{ old('tekanan_darah', $riwayat->tekanan_darah) }}" placeholder="e.g. 120/80">
                        @error('tekanan_darah') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                    <div style="flex:1; min-width:140px;">
                        <label for="suhu_tubuh">Suhu Tubuh (°C)</label>
                        <input type="number" step="0.1" id="suhu_tubuh" name="suhu_tubuh" class="form-control @error('suhu_tubuh') is-invalid @enderror" value="{{ old('suhu_tubuh', $riwayat->suhu_tubuh) }}" placeholder="36.7">
                        @error('suhu_tubuh') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                    <div style="flex:1; min-width:140px;">
                        <label for="berat_badan">Berat Badan (kg)</label>
                        <input type="number" step="0.01" id="berat_badan" name="berat_badan" class="form-control @error('berat_badan') is-invalid @enderror" value="{{ old('berat_badan', $riwayat->berat_badan) }}" placeholder="65.50">
                        @error('berat_badan') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                    <div style="flex:1; min-width:140px;">
                        <label for="tinggi_badan">Tinggi Badan (cm)</label>
                        <input type="number" step="0.01" id="tinggi_badan" name="tinggi_badan" class="form-control @error('tinggi_badan') is-invalid @enderror" value="{{ old('tinggi_badan', $riwayat->tinggi_badan) }}" placeholder="170.00">
                        @error('tinggi_badan') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label for="diagnosis">Diagnosis</label>
                <textarea id="diagnosis" name="diagnosis" class="form-control" rows="3">{{ old('diagnosis', $riwayat->diagnosis) }}</textarea>
            </div>

            <div class="form-group">
                <label for="resep">Resep</label>
                <textarea id="resep" name="resep" class="form-control" rows="3">{{ old('resep', $riwayat->resep) }}</textarea>
            </div>

            <div class="form-group">
                <label for="catatan">Catatan</label>
                <textarea id="catatan" name="catatan" class="form-control" rows="3">{{ old('catatan', $riwayat->catatan) }}</textarea>
            </div>

            <div style="display: flex; gap: 10px; margin-top: 25px;">
                <button type="submit" class="btn btn-primary" style="flex: 1;">
                    <i class="bi bi-save"></i> Perbarui
                </button>
                <a href="{{ route('riwayat-medis.index') }}" class="btn btn-secondary" style="flex: 1;">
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
