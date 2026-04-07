@extends('layouts.app')

@section('content')

<style>
/* ===== STAT CARDS ===== */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 14px;
    margin-bottom: 24px;
}

.stat-card {
    border-radius: 14px;
    padding: 20px 20px 18px;
    position: relative;
    overflow: hidden;
}

.stat-card-deco {
    position: absolute;
    right: -10px;
    bottom: -10px;
    width: 64px;
    height: 64px;
    border-radius: 50%;
    opacity: 0.12;
}

.stat-card-label {
    font-size: 11px;
    letter-spacing: 1.2px;
    text-transform: uppercase;
    margin-bottom: 10px;
    font-weight: 500;
    opacity: 0.75;
}

.stat-card-value {
    font-family: 'Playfair Display', serif;
    font-size: 40px;
    line-height: 1;
    font-weight: 700;
    margin-bottom: 8px;
}

.stat-card-trend {
    font-size: 11px;
    opacity: 0.6;
}

/* Card color themes */
.card-sage  { background: #2E4F48; color: #D4EDE7; }
.card-sage  .stat-card-deco { background: #A8DFD2; }

.card-amber { background: #C17B3A; color: #FDEFD8; }
.card-amber .stat-card-deco { background: #FDEFD8; }

.card-slate { background: #3B4F62; color: #D9E8F5; }
.card-slate .stat-card-deco { background: #9FC5E8; }

.card-dark  { background: #1B2D2A; color: #C9D9D6; }
.card-dark  .stat-card-deco { background: #7AAFA5; }

/* ===== BOTTOM SECTION ===== */
.bottom-grid {
    display: grid;
    grid-template-columns: 1.5fr 1fr;
    gap: 14px;
}

.section-card {
    background: #FFFFFF;
    border-radius: 14px;
    padding: 20px;
    border: 0.5px solid #DDD8CC;
}

.section-title {
    font-size: 13px;
    font-weight: 600;
    color: #1B2D2A;
    letter-spacing: 0.2px;
    margin-bottom: 16px;
}

/* ===== ACTIVITY LIST ===== */
.activity-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px 0;
    border-bottom: 0.5px solid #EDEAE3;
}

.activity-item:last-child { border-bottom: none; }

.activity-avatar {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    font-weight: 600;
    flex-shrink: 0;
}

.av-teal  { background: #C5E8E0; color: #1B5C50; }
.av-amber { background: #FDEFD8; color: #8B5000; }
.av-slate { background: #D9E8F5; color: #1B3A5C; }

.activity-info { flex: 1; min-width: 0; }

.activity-name {
    font-size: 13px;
    font-weight: 500;
    color: #1B2D2A;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.activity-book {
    font-size: 11px;
    color: #7A8C7F;
    margin-top: 1px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.activity-badge {
    font-size: 10px;
    padding: 3px 9px;
    border-radius: 20px;
    font-weight: 500;
    letter-spacing: 0.3px;
    white-space: nowrap;
}

.badge-dipinjam { background: #FEF0D9; color: #8B5000; }
.badge-kembali  { background: #D4EDE7; color: #1B5C50; }

/* ===== MINI CHART ===== */
.chart-bars {
    display: flex;
    align-items: flex-end;
    gap: 6px;
    height: 110px;
    padding-top: 8px;
}

.bar-wrap {
    flex: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 5px;
    height: 100%;
    justify-content: flex-end;
}

.bar {
    width: 100%;
    border-radius: 4px 4px 0 0;
    background: #2E4F48;
    transition: opacity 0.15s;
    cursor: default;
}

.bar:hover { opacity: 0.7; }
.bar.weekend { background: #C17B3A; }

.bar-label {
    font-size: 10px;
    color: #7A8C7F;
}

/* ===== QUICK STATS ===== */
.quick-stats {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 10px;
    margin-top: 14px;
}

.qs-item {
    background: #F4F1EB;
    border-radius: 10px;
    padding: 12px;
}

.qs-label {
    font-size: 10px;
    color: #7A8C7F;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    margin-bottom: 4px;
}

.qs-value {
    font-size: 20px;
    font-weight: 700;
    color: #1B2D2A;
    font-family: 'Playfair Display', serif;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 992px) {
    .stats-grid { grid-template-columns: repeat(2, 1fr); }
    .bottom-grid { grid-template-columns: 1fr; }
}

@media (max-width: 576px) {
    .stats-grid { grid-template-columns: 1fr; }
}
</style>

<!-- Page Header -->
<div class="page-header mb-4 d-flex justify-content-between align-items-center">
    <h2>Dashboard Admin</h2>
    <div class="page-date">{{ \Carbon\Carbon::now()->translatedFormat('F Y') }}</div>
</div>

<!-- Stat Cards -->
<div class="stats-grid">
    <div class="stat-card card-sage">
        <div class="stat-card-deco"></div>
        <div class="stat-card-label">Total Buku</div>
        <div class="stat-card-value">{{ $totalBuku }}</div>
        <div class="stat-card-trend">Koleksi perpustakaan</div>
    </div>

    <div class="stat-card card-amber">
        <div class="stat-card-deco"></div>
        <div class="stat-card-label">Total Anggota</div>
        <div class="stat-card-value">{{ $totalAnggota }}</div>
        <div class="stat-card-trend">Anggota terdaftar</div>
    </div>

    <div class="stat-card card-slate">
        <div class="stat-card-deco"></div>
        <div class="stat-card-label">Sedang Dipinjam</div>
        <div class="stat-card-value">{{ $dipinjam }}</div>
        <div class="stat-card-trend">Buku belum kembali</div>
    </div>

    <div class="stat-card card-dark">
        <div class="stat-card-deco"></div>
        <div class="stat-card-label">Sudah Kembali</div>
        <div class="stat-card-value">{{ $kembali }}</div>
        <div class="stat-card-trend">Total pengembalian</div>
    </div>
</div>

<!-- Bottom Section -->
<div class="bottom-grid">

    <!-- Aktivitas Terkini -->
    <div class="section-card">
        <div class="section-title">Aktivitas Terkini</div>
        @forelse($aktivitasTerkini as $item)
            @php
                $inisial = strtoupper(substr($item->anggota->user->name ?? '-', 0, 2));
                $avColors = ['av-teal','av-amber','av-slate'];
                $avClass  = $avColors[$loop->index % 3];
                $status   = $item->status === 'kembali' ? 'kembali' : 'dipinjam';
            @endphp
            <div class="activity-item">
                <div class="activity-avatar {{ $avClass }}">{{ $inisial }}</div>
                <div class="activity-info">
                    <div class="activity-name">{{ $item->anggota->user->name ?? '-' }}</div>
                    <div class="activity-book">
                        @foreach($item->details as $d)
                            {{ $d->buku->judul ?? '-' }}@if(!$loop->last), @endif
                        @endforeach
                    </div>
                </div>
                <span class="activity-badge badge-{{ $status }}">
                    {{ $status === 'kembali' ? 'Kembali' : 'Dipinjam' }}
                </span>
            </div>
        @empty
            <p style="font-size:13px; color:#7A8C7F; text-align:center; padding: 20px 0;">
                Belum ada aktivitas.
            </p>
        @endforelse
    </div>

    <!-- Statistik Mingguan -->
    <div class="section-card">
        <div class="section-title">Peminjaman Mingguan</div>

        @php
            $hariLabels = ['Sen','Sel','Rab','Kam','Jum','Sab','Min'];
            $maxVal = max($statMingguan ?? [0]);
        @endphp

        <div class="chart-bars">
            @foreach($statMingguan as $index => $val)
                @php $pct = $maxVal > 0 ? round(($val / $maxVal) * 100) : 0; @endphp
                <div class="bar-wrap">
                    <div class="bar {{ $index >= 5 ? 'weekend' : '' }}" style="height: {{ $pct }}%;"></div>
                    <div class="bar-label">{{ $hariLabels[$index] }}</div>
                </div>
            @endforeach
        </div>

        <div class="quick-stats">
            <div class="qs-item">
                <div class="qs-label">Total minggu ini</div>
                <div class="qs-value">{{ array_sum($statMingguan ?? []) }}</div>
            </div>
            <div class="qs-item">
                <div class="qs-label">Rata-rata/hari</div>
                <div class="qs-value">{{ $statMingguan ? round(array_sum($statMingguan)/7) : 0 }}</div>
            </div>
        </div>
    </div>

</div>

@endsection
