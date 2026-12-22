<div class="print-header">
    <div class="d-flex align-items-center justify-content-center gap-3">
        <img src="{{ asset('assets/images/logo-bapenda.png') }}" alt="Logo" style="height: 56px;">
        <div class="text-center">
            <div class="fw-bold text-uppercase" style="font-size: 13px;">Pemerintah Provinsi Kalimantan Selatan</div>
            <div class="fw-bold text-uppercase" style="font-size: 16px; color: #313187;">Badan Pendapatan Daerah (Bapenda)</div>
            <div class="text-muted" style="font-size: 11px;">Jl. Raya Dharma Praja, Kawasan Perkantoran Pemprov Kalsel – Trikora, Banjarbaru 70700 | Telp. (0511) 5910591</div>
        </div>
    </div>
    <div class="text-center mt-2 pt-2 border-top">
        <h6 class="fw-bold text-uppercase mb-0">{{ $title }}</h6>
        <small class="text-muted">
            Periode: {{ $startDate ? \Carbon\Carbon::parse($startDate)->format('d/m/Y') : 'Awal' }} s.d. {{ $endDate ? \Carbon\Carbon::parse($endDate)->format('d/m/Y') : 'Sekarang' }}
            | Dicetak: {{ now()->format('d/m/Y H:i') }} WITA
        </small>
    </div>
</div>
