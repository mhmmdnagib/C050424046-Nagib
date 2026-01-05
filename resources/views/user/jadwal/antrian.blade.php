@extends('layouts.user.app')

@section('title', 'Nomor Antrian')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Success Animation & Message -->
            <div class="text-center mb-4 animate-fadeIn">
                <div class="success-icon mb-3">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
                <h2 class="text-success mb-2">Jadwal Berhasil Dibuat!</h2>
                <p class="text-muted">Silakan simpan atau cetak nomor antrian Anda</p>
            </div>

            <!-- Queue Card -->
            <div class="card queue-card shadow-lg mb-4" id="queueCard">
                <div class="card-header text-center queue-header">
                    <h4 class="mb-0 text-white">
                        <i class="bi bi-hospital"></i> SISTEM INFORMASI RUMAH SAKIT
                    </h4>
                    <small class="text-white">Nomor Antrian Pendaftaran</small>
                </div>
                
                <div class="card-body p-4">
                    <!-- Queue Number Display -->
                    <div class="queue-number-display text-center mb-4">
                        <div class="queue-label">NOMOR ANTRIAN</div>
                        <div class="queue-number-large">{{ $jadwal->nomor_antrian }}</div>
                        <div class="queue-subtitle">{{ $jadwal->poli->nama_poli }}</div>
                        
                        <!-- Barcode Display -->
                        <div class="barcode-container mt-4">
                            <div class="barcode-wrapper">
                                {!! $barcode !!}
                            </div>
                            <small class="text-muted d-block mt-2">Scan barcode di loket pendaftaran</small>
                        </div>
                    </div>

                    <!-- Patient Info -->
                    <div class="patient-info mb-4">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="info-box">
                                    <i class="bi bi-person-fill"></i>
                                    <div>
                                        <small class="text-muted">Nama Pasien</small>
                                        <p class="mb-0 fw-bold">{{ $pasien->nama_pasien }}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="info-box">
                                    <i class="bi bi-card-text"></i>
                                    <div>
                                        <small class="text-muted">No. RM</small>
                                        <p class="mb-0 fw-bold">{{ $pasien->no_rm }}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="info-box">
                                    <i class="bi bi-calendar-event"></i>
                                    <div>
                                        <small class="text-muted">Tanggal Kunjungan</small>
                                        <p class="mb-0 fw-bold">{{ \Carbon\Carbon::parse($jadwal->tanggal_kunjungan)->isoFormat('dddd, D MMMM Y') }}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="info-box">
                                    <i class="bi bi-clock-fill"></i>
                                    <div>
                                        <small class="text-muted">Jam Kunjungan</small>
                                        <p class="mb-0 fw-bold">{{ $jadwal->jam_kunjungan }} WIB</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="info-box">
                                    <i class="bi bi-hospital"></i>
                                    <div>
                                        <small class="text-muted">Poli</small>
                                        <p class="mb-0 fw-bold">{{ $jadwal->poli->nama_poli }}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="info-box">
                                    <i class="bi bi-person-badge"></i>
                                    <div>
                                        <small class="text-muted">Dokter</small>
                                        <p class="mb-0 fw-bold">Dr. {{ $jadwal->dokter->nama_dokter }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Important Notes -->
                    <div class="alert alert-info">
                        <h6 class="alert-heading"><i class="bi bi-info-circle"></i> Informasi Penting:</h6>
                        <ul class="mb-0 small">
                            <li>Harap datang <strong>15 menit</strong> sebelum jam kunjungan</li>
                            <li>Bawa kartu identitas (KTP/SIM) dan kartu BPJS (jika ada)</li>
                            <li>Tunjukkan nomor antrian ini kepada petugas pendaftaran</li>
                            <li>Jika berhalangan hadir, hubungi rumah sakit untuk reschedule</li>
                        </ul>
                    </div>

                    <!-- Queue Position Info -->
                    <div class="queue-position-info text-center mt-3">
                        <small class="text-muted">
                            <i class="bi bi-people-fill"></i> Urutan Anda: <strong>{{ $jadwal->urutan_antrian }}</strong> 
                            (Estimasi waktu tunggu: <strong>{{ ($jadwal->urutan_antrian - 1) * 25 }} menit</strong>)
                        </small>
                    </div>
                </div>

                <div class="card-footer text-center bg-light">
                    <small class="text-muted">
                        <i class="bi bi-calendar-check"></i> Dibuat: {{ $jadwal->created_at->isoFormat('dddd, D MMMM Y - HH:mm') }} WIB
                    </small>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="row mb-4">
                <div class="col-md-4 mb-2">
                    <button onclick="printCompactTicket()" class="btn btn-primary w-100">
                        <i class="bi bi-printer"></i> Cetak Antrian
                    </button>
                </div>
                <div class="col-md-4 mb-2">
                    <button onclick="printCompactTicket()" class="btn btn-success w-100">
                        <i class="bi bi-download"></i> Download PDF
                    </button>
                </div>
                <div class="col-md-4 mb-2">
                    <a href="{{ route('user.jadwal.index') }}" class="btn btn-outline-secondary w-100">
                        <i class="bi bi-list-ul"></i> Lihat Semua Jadwal
                    </a>
                </div>
            </div>

            <!-- Additional Actions -->
            <div class="text-center">
                <a href="{{ route('user.jadwal.create') }}" class="btn btn-link">
                    <i class="bi bi-plus-circle"></i> Buat Jadwal Baru
                </a>
                <span class="mx-2">|</span>
                <a href="{{ route('user.dashboard') }}" class="btn btn-link">
                    <i class="bi bi-house"></i> Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>
</div>

            <!-- Hidden compact ticket for printing -->
            <div id="compactTicket" style="display:none;">
                <div style="font-family: Arial, Helvetica, sans-serif; padding:20px;">
                    <div style="text-align:center;">
                        <div style="font-size:12px; color:#6c757d; letter-spacing:2px;">NOMOR ANTRIAN</div>
                        <div style="font-size:64px; font-weight:900; color:#333; margin:10px 0;">{{ $jadwal->nomor_antrian }}</div>
                        <div style="font-size:18px; color:#495057; font-weight:700;">{{ $jadwal->poli->nama_poli }}</div>
                        <div style="height:14px"></div>
                        <div style="font-size:14px; color:#333;">{{ \Carbon\Carbon::parse($jadwal->tanggal_kunjungan)->isoFormat('D MMMM Y') }} - {{ $jadwal->jam_kunjungan }} WIB</div>
                        <div style="font-size:14px; color:#333; margin-top:6px;">Dr. {{ $jadwal->dokter->nama_dokter }}</div>
                        <div style="height:18px"></div>
                        <div style="display:inline-block; padding:12px 18px; background:#fff; border-radius:6px; box-shadow:0 2px 6px rgba(0,0,0,0.08);">
                            {!! $barcode !!}
                        </div>
                        <div style="height:8px"></div>
                        <div style="font-size:11px; color:#6c757d; margin-top:6px;">Scan barcode di loket pendaftaran</div>
                    </div>
                </div>
            </div>

<style>
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .animate-fadeIn {
        animation: fadeIn 0.6s ease-out;
    }

    .success-icon {
        font-size: 80px;
        color: #28a745;
        animation: fadeIn 0.8s ease-out;
    }

    .queue-card {
        border: none;
        border-radius: 15px;
        overflow: hidden;
        animation: fadeIn 0.8s ease-out 0.2s backwards;
    }

    .queue-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 20px;
        border-bottom: 4px solid #f8f9fa;
    }

    .queue-number-display {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        padding: 30px 20px;
        border-radius: 12px;
        margin: 20px 0;
        border: 3px dashed #667eea;
    }

    .queue-label {
        font-size: 14px;
        font-weight: 600;
        color: #6c757d;
        letter-spacing: 2px;
        margin-bottom: 10px;
    }

    .queue-number {
        font-size: 72px;
        font-weight: 900;
        color: #667eea;
        line-height: 1;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
        font-family: 'Arial Black', sans-serif;
    }

    .queue-number-large {
        font-size: 90px;
        font-weight: 900;
        color: #667eea;
        line-height: 1;
        text-shadow: 3px 3px 6px rgba(0,0,0,0.15);
        font-family: 'Arial Black', sans-serif;
        letter-spacing: 3px;
    }

    .barcode-container {
        background: white;
        padding: 20px;
        border-radius: 10px;
        display: inline-block;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    .barcode-wrapper {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 80px;
    }

    .barcode-wrapper svg {
        max-width: 100%;
        height: auto;
    }

    .queue-subtitle {
        font-size: 18px;
        font-weight: 600;
        color: #495057;
        margin-top: 10px;
    }

    .patient-info {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 10px;
    }

    .info-box {
        display: flex;
        gap: 15px;
        align-items: start;
        padding: 10px;
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }

    .info-box i {
        font-size: 24px;
        color: #667eea;
        flex-shrink: 0;
        margin-top: 5px;
    }

    .info-box small {
        display: block;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .queue-position-info {
        padding: 15px;
        background: #fff3cd;
        border-radius: 8px;
        border-left: 4px solid #ffc107;
    }

    .btn {
        border-radius: 8px;
        padding: 12px 20px;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #5568d3 0%, #65408b 100%);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
    }

    .btn-success:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(40, 167, 69, 0.4);
    }

    .alert-info {
        background-color: #e7f3ff;
        border-color: #b3d9ff;
        border-left: 4px solid #0066cc;
    }

    @page { size: A4 landscape; margin: 10mm; }

    @media print {
        html, body {
            margin: 0 !important;
            padding: 0 !important;
            -webkit-print-color-adjust: exact;
            color-adjust: exact;
        }

        /* Hide interactive elements */
        .btn, .text-center:last-child, nav, .page-header, .animate-fadeIn, .success-icon {
            display: none !important;
        }

        /* Use full width and remove extra container padding for print */
        .container {
            max-width: 100% !important;
            padding: 0 !important;
        }

        /* Strong compression to make the ticket fit one physical page */
        .queue-card {
            box-shadow: none !important;
            border: 1px solid #000 !important;
            page-break-inside: avoid;
            break-inside: avoid;
            -webkit-column-break-inside: avoid;
            width: 100% !important;
            max-height: calc(210mm - 20mm); /* A4 landscape height minus margins */
            overflow: hidden !important;
            padding: 6px !important;
        }

        .card-body {
            page-break-inside: avoid;
            break-inside: avoid;
            padding: 6px !important;
        }

        .queue-number-display {
            padding: 12px !important;
            margin: 8px 0 !important;
            border-width: 2px !important;
        }

        /* Reduce large number size aggressively for print */
        .queue-number-large {
            font-size: 40px !important;
            line-height: 1 !important;
            white-space: nowrap !important;
            letter-spacing: 1px !important;
        }

        .queue-number {
            font-size: 36px !important;
        }

        .queue-label { font-size: 11px !important; }
        .queue-subtitle { font-size: 13px !important; }

        .patient-info { padding: 8px !important; }
        .info-box { padding: 6px !important; gap: 8px !important; }
        .info-box i { font-size: 18px !important; }

        .barcode-container { padding: 10px !important; }
        .barcode-wrapper { min-height: 40px !important; }
        .barcode-wrapper svg { height: 36px !important; }

        .queue-position-info { padding: 8px !important; }

        /* Minimal footer info */
        .card-footer { font-size: 10px !important; padding: 6px !important; }

        /* Final fallback: small uniform scale if still overflows */
        body.print-scale-95 .queue-card { transform: scale(0.95); transform-origin: top center; }
        body.print-scale-90 .queue-card { transform: scale(0.9); transform-origin: top center; }
    }

    @media (max-width: 768px) {
        .queue-number {
            font-size: 56px;
        }

        .success-icon {
            font-size: 60px;
        }
    }
</style>

<script>
    function adjustPrintScale() {
        const card = document.getElementById('queueCard');
        if (!card) return;

        // Reset first
        card.style.transform = 'none';
        card.style.transformOrigin = 'center top';

        // Get available printable viewport size (approx)
        const pageWidth = Math.max(document.documentElement.clientWidth, window.innerWidth || 0);
        const pageHeight = Math.max(document.documentElement.clientHeight, window.innerHeight || 0);

        // Card natural size
        const rect = card.getBoundingClientRect();
        const cardWidth = rect.width;
        const cardHeight = rect.height;

        // Small padding to avoid touching edges
        const PAD = 20;

        const scaleW = (pageWidth - PAD) / cardWidth;
        const scaleH = (pageHeight - PAD) / cardHeight;
        const scale = Math.min(1, scaleW, scaleH);

        if (scale < 1) {
            card.style.transform = `scale(${scale})`;
            card.style.webkitTransform = `scale(${scale})`;
        }
    }

    function resetPrintScale() {
        const card = document.getElementById('queueCard');
        if (!card) return;
        card.style.transform = '';
        card.style.webkitTransform = '';
        card.style.transformOrigin = '';
    }

    function printQueue() {
        // Open compact print in a new window so the current page is not navigated away
        printCompactTicket();
    }

    function downloadQueue() {
        // Scale then trigger print-to-PDF flow
        adjustPrintScale();
        setTimeout(() => {
            alert('Silakan pilih "Save as PDF" di dialog cetak browser.');
            window.print();
        }, 120);
    }

    // Listen for native print events (supported in most browsers)
    if (window.matchMedia) {
        try {
            window.matchMedia('print').addListener((mql) => {
                if (mql.matches) {
                    adjustPrintScale();
                } else {
                    resetPrintScale();
                }
            });
        } catch (e) {
            // ignore
        }
    }

    window.addEventListener('beforeprint', adjustPrintScale);
    window.addEventListener('afterprint', resetPrintScale);

    // Auto focus and scroll to queue card
    document.addEventListener('DOMContentLoaded', function() {
        const queueCard = document.getElementById('queueCard');
        if (queueCard) {
            queueCard.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    });

    function printCompactTicket() {
        const payload = document.getElementById('compactTicket');
        if (!payload) {
            printQueue();
            return;
        }

        // Create or reuse a hidden iframe to avoid navigating away and bypass popup blockers
        let iframe = document.getElementById('print-iframe');
        if (!iframe) {
            iframe = document.createElement('iframe');
            iframe.id = 'print-iframe';
            iframe.style.position = 'fixed';
            iframe.style.right = '0';
            iframe.style.bottom = '0';
            iframe.style.width = '0';
            iframe.style.height = '0';
            iframe.style.border = '0';
            iframe.style.visibility = 'hidden';
            document.body.appendChild(iframe);
        }

        const doc = iframe.contentWindow.document;
        const styles = `
            <style>
                @page { size: A4 landscape; margin: 10mm; }
                body { font-family: Arial, Helvetica, sans-serif; -webkit-print-color-adjust: exact; color-adjust: exact; margin:0; padding:0; }
                .ticket-wrapper { width: 100%; display:flex; align-items:center; justify-content:center; height:100vh; box-sizing:border-box; }
            </style>
        `;

        doc.open();
        doc.write('<!doctype html><html><head><meta charset="utf-8"><title>Nomor Antrian</title>' + styles + '</head><body><div class="ticket-wrapper">' + payload.innerHTML + '</div></body></html>');
        doc.close();

        // Try to print from the iframe; fallback to new window if that fails
        const tryPrint = () => {
            try {
                iframe.contentWindow.focus();
                iframe.contentWindow.print();
            } catch (e) {
                const w = window.open('', '_blank');
                w.document.write('<!doctype html><html><head><meta charset="utf-8"><title>Nomor Antrian</title>' + styles + '</head><body><div class="ticket-wrapper">' + payload.innerHTML + '</div></body></html>');
                w.document.close();
                w.focus();
                setTimeout(() => { w.print(); w.close(); }, 300);
            }
        };

        // Some browsers don't fire iframe.onload; use short timeout to ensure render
        setTimeout(tryPrint, 400);
    }
</script>
@endsection
