@extends('layouts.user.app')

@section('title', 'Buat Jadwal Berobat')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm" style="border-radius: 12px;">
                <div class="card-header bg-primary text-white" style="border-radius: 12px 12px 0 0;">
                    <h4 class="mb-0">
                        <i class="bi bi-calendar-plus"></i> Buat Jadwal Berobat Baru
                    </h4>
                </div>

                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show">
                            <strong><i class="bi bi-exclamation-circle"></i> Ada Kesalahan:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form action="{{ route('user.jadwal.store') }}" method="POST">
                        @csrf

                        <!-- Poli Selection -->
                        <div class="form-group mb-3">
                            <label for="poli_id" class="form-label">
                                <i class="bi bi-hospital"></i> Pilih Poli <span style="color: red;">*</span>
                            </label>
                            <select name="poli_id" id="poli_id" class="form-select @error('poli_id') is-invalid @enderror" required onchange="updateDokter()">
                                <option value="">-- Pilih Poli --</option>
                                @foreach ($polis as $poli)
                                    <option value="{{ $poli->id }}" {{ old('poli_id') == $poli->id ? 'selected' : '' }}>
                                        {{ $poli->nama_poli }}
                                    </option>
                                @endforeach
                            </select>
                            @error('poli_id')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Tanggal Kunjungan -->
                        <div class="form-group mb-3">
                            <label for="tanggal_kunjungan" class="form-label">
                                <i class="bi bi-calendar-event"></i> Tanggal Kunjungan <span style="color: red;">*</span>
                            </label>
                            <input type="date" name="tanggal_kunjungan" id="tanggal_kunjungan" 
                                   class="form-control @error('tanggal_kunjungan') is-invalid @enderror"
                                   value="{{ old('tanggal_kunjungan', $defaultDate) }}"
                                   min="{{ $minDate }}" max="{{ $maxDate }}" required>
                            <small class="text-muted">Hari ini ({{ date('d/m/Y', strtotime($minDate)) }}) atau lebih, maksimal 30 hari ke depan</small>
                            @error('tanggal_kunjungan')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Dokter Selection -->
                        <div class="form-group mb-3">
                            <label for="dokter_id" class="form-label">
                                <i class="bi bi-person-badge"></i> Pilih Dokter (Opsional)
                            </label>
                            <select name="dokter_id" id="dokter_id" class="form-select @error('dokter_id') is-invalid @enderror">
                                <option value="">-- Pilih Dokter --</option>
                                @foreach ($dokters as $dokter)
                                    <option value="{{ $dokter->id }}" {{ old('dokter_id') == $dokter->id ? 'selected' : '' }}>
                                        Dr. {{ $dokter->nama_dokter }}
                                    </option>
                                @endforeach
                            </select>
                            @error('dokter_id')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Jam Kunjungan -->
                        <div class="form-group mb-3">
                            <label for="jam_kunjungan" class="form-label">
                                <i class="bi bi-clock"></i> Jam Kunjungan <span style="color: red;">*</span>
                            </label>
                            <input type="time" name="jam_kunjungan" id="jam_kunjungan"
                                   class="form-control @error('jam_kunjungan') is-invalid @enderror"
                                   value="{{ old('jam_kunjungan') }}" required>
                            <small class="text-muted" id="jam-info">Jam akan otomatis menyesuaikan nomor antrian (slot 25 menit)</small>
                            @error('jam_kunjungan')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Keluhan -->
                        <div class="form-group mb-4">
                            <label for="keluhan" class="form-label">
                                <i class="bi bi-chat-dots"></i> Keluhan <span style="color: red;">*</span>
                            </label>
                            <textarea name="keluhan" id="keluhan" rows="5"
                                      class="form-control @error('keluhan') is-invalid @enderror"
                                      placeholder="Jelaskan keluhan atau gejala yang Anda rasakan..."
                                      required>{{ old('keluhan') }}</textarea>
                            <small class="text-muted">Minimal 10 karakter, maksimal 500 karakter</small>
                            <div id="keluhan-count" class="text-end mt-1 text-muted"></div>
                            @error('keluhan')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Buttons -->
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary flex-grow-1">
                                <i class="bi bi-check-circle"></i> Buat Jadwal
                            </button>
                            <a href="{{ route('user.jadwal.index') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Character counter for keluhan
    const keluhanInput = document.getElementById('keluhan');
    const keluhanCount = document.getElementById('keluhan-count');

    keluhanInput.addEventListener('input', function() {
        const length = this.value.length;
        keluhanCount.textContent = `${length} / 500 karakter`;
        
        if (length < 10) {
            keluhanCount.style.color = '#d63031';
        } else if (length > 500) {
            keluhanCount.style.color = '#d63031';
        } else {
            keluhanCount.style.color = '#636e72';
        }
    });

    // Validasi tanggal kunjungan
    const tanggalInput = document.getElementById('tanggal_kunjungan');
    tanggalInput.addEventListener('change', function() {
        const selectedDate = new Date(this.value);
        const minDate = new Date('{{ $minDate }}');
        const maxDate = new Date('{{ $maxDate }}');
        
        if (selectedDate < minDate) {
            alert('Tanggal kunjungan tidak boleh kurang dari hari ini ({{ date("d/m/Y", strtotime($minDate)) }})');
            this.value = '{{ $defaultDate }}';
        } else if (selectedDate > maxDate) {
            alert('Tanggal kunjungan tidak boleh lebih dari 30 hari ke depan ({{ date("d/m/Y", strtotime($maxDate)) }})');
            this.value = '{{ $defaultDate }}';
        }
    });

    // Update dokter based on selected poli
    function updateDokter() {
        const poliId = document.getElementById('poli_id').value;
        const dokterSelect = document.getElementById('dokter_id');

        // Reset dokter select
        dokterSelect.innerHTML = '<option value="">-- Pilih Dokter --</option>';

        if (poliId) {
            fetch(`{{ route('user.jadwal.getDoktersByPoli') }}?poli_id=${poliId}`)
                .then(response => response.json())
                .then(dokters => {
                    // Remove duplicates by dokter id
                    const uniqueDokters = [];
                    const dokterIds = new Set();
                    
                    dokters.forEach(dokter => {
                        if (!dokterIds.has(dokter.id)) {
                            dokterIds.add(dokter.id);
                            uniqueDokters.push(dokter);
                        }
                    });
                    
                    uniqueDokters.forEach(dokter => {
                        const option = document.createElement('option');
                        option.value = dokter.id;
                        option.textContent = `Dr. ${dokter.nama_dokter}`;
                        dokterSelect.appendChild(option);
                    });
                });
        }
    }

    // Auto-select dokter & jam berdasarkan tanggal + poli
    function suggestDokterOtomatis() {
        const poliId = document.getElementById('poli_id').value;
        const tanggal = document.getElementById('tanggal_kunjungan').value;
        const dokterSelect = document.getElementById('dokter_id');
        const jamInput = document.getElementById('jam_kunjungan');
        const jamInfo = document.getElementById('jam-info');

        if (!poliId || !tanggal) {
            jamInput.value = '';
            jamInfo.textContent = 'Jam akan otomatis terisi setelah Anda memilih poli dan tanggal kunjungan';
            jamInput.min = '';
            jamInput.max = '';
            return;
        }

        fetch(`{{ route('user.jadwal.getDokterOtomatis') }}?poli_id=${poliId}&tanggal_kunjungan=${tanggal}`)
            .then(response => response.json())
            .then(data => {
                if (data.error) {
                    jamInfo.textContent = '❌ ' + data.error;
                    jamInput.value = '';
                    jamInput.min = '';
                    jamInput.max = '';
                    return;
                }

                if (data.dokter_id) {
                    dokterSelect.value = data.dokter_id;

                    // Set jam sesuai antrian (slot 25 menit)
                    if (data.jam_otomatis) {
                        jamInput.value = data.jam_otomatis;
                        jamInfo.textContent = `✓ Dokter: Dr. ${data.dokter_nama} | Antrian #${data.urutan_antrian} | Jam: ${data.jam_otomatis} (Jadwal: ${data.jam_mulai} - ${data.jam_akhir})`;
                        jamInput.min = data.jam_mulai;
                        jamInput.max = data.jam_akhir;
                    } else {
                        jamInput.value = data.jam_mulai;
                        jamInfo.textContent = `✓ Dokter: Dr. ${data.dokter_nama} | Jam kerja: ${data.jam_mulai} - ${data.jam_akhir}`;
                        jamInput.min = data.jam_mulai;
                        jamInput.max = data.jam_akhir;
                    }
                }
            })
            .catch(error => {
                console.error('Error:', error);
                jamInfo.textContent = 'Gagal memproses auto-sugesti dokter dan jam';
            });
    }

    // Event listeners
    document.getElementById('tanggal_kunjungan').addEventListener('change', suggestDokterOtomatis);
    document.getElementById('poli_id').addEventListener('change', () => {
        updateDokter();
        // Jalankan autosuggest setelah dokter list diperbarui
        setTimeout(suggestDokterOtomatis, 200);
    });

    // Initialize character counter on page load
    window.addEventListener('load', function() {
        const length = keluhanInput.value.length;
        if (length > 0) {
            keluhanCount.textContent = `${length} / 500 karakter`;
        }

        // autosuggest dokter & jam saat halaman pertama kali dimuat
        suggestDokterOtomatis();
    });
</script>

<style>
    .card {
        border: none;
    }

    .form-label {
        color: #2d3436;
        font-weight: 500;
        margin-bottom: 0.5rem;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
    }

    small {
        display: block;
        margin-top: 0.25rem;
    }
</style>
@endsection
