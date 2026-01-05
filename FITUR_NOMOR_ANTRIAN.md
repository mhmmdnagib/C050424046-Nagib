# Fitur Nomor Antrian Otomatis

## Deskripsi
Sistem akan secara otomatis menggenerate nomor antrian setelah pasien membuat jadwal berobat. Nomor antrian menggunakan format: `POLI-YYYYMMDD-XXX`

Contoh: `UMUM-20260101-001`, `GIGI-20260101-002`

## Fitur Utama

### 1. Generate Nomor Antrian Otomatis
- Nomor antrian dibuat saat jadwal berobat disimpan
- Format: `{KodePoli}-{TanggalKunjungan}-{NomorUrut}`
- Urutan antrian direset setiap hari untuk masing-masing poli

### 2. Halaman Konfirmasi Nomor Antrian
Setelah berhasil membuat jadwal, pasien akan diarahkan ke halaman khusus yang menampilkan:
- **Nomor Antrian** (dengan tampilan besar dan menarik)
- **Informasi Pasien** (Nama, No. RM)
- **Detail Jadwal** (Tanggal, Jam, Poli, Dokter)
- **Urutan Antrian** dan estimasi waktu tunggu
- **Informasi Penting** untuk pasien

### 3. Fitur Cetak dan Download
- **Tombol Cetak**: Cetak kartu antrian langsung
- **Tombol Download PDF**: Simpan sebagai PDF
- Print-friendly design (otomatis hide elemen yang tidak perlu saat print)

### 4. Akses Nomor Antrian
Pasien dapat mengakses nomor antrian kapan saja melalui:
- Halaman daftar jadwal → tombol "Lihat Antrian"
- Direct link: `/user/jadwal/{id}/antrian`

## Route Baru
```php
Route::get('/jadwal/{jadwal}/antrian', [JadwalController::class, 'showAntrian'])
    ->name('user.jadwal.antrian');
```

## Perubahan Controller

### JadwalController.php
1. Method `store()` - redirect ke halaman antrian setelah create
2. Method `showAntrian()` - menampilkan halaman nomor antrian dengan validasi ownership

## View Baru
- `resources/views/user/jadwal/antrian.blade.php` - Halaman tampilan nomor antrian

## Cara Penggunaan

### Untuk Pasien:
1. Login ke sistem
2. Buat jadwal berobat baru
3. Setelah berhasil, akan otomatis diarahkan ke halaman nomor antrian
4. Simpan/cetak nomor antrian
5. Tunjukkan nomor antrian saat datang ke rumah sakit

### Informasi Estimasi Waktu:
- Setiap slot antrian = 25 menit
- Estimasi tunggu = (Urutan - 1) × 25 menit
- Contoh: Urutan ke-3 → estimasi 50 menit

## Keamanan
- Validasi ownership: hanya pemilik jadwal yang bisa lihat nomor antrian
- Middleware pasien: hanya pasien yang login yang bisa akses
- Authorization check di controller

## Database
Kolom yang digunakan:
- `nomor_antrian` (string, unique) - Nomor antrian format readable
- `urutan_antrian` (integer) - Urutan numerik untuk sorting
