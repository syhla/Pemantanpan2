@extends('layouts.app')
@section('content')

<style>
  @import url('https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:wght@400;500;600;700&display=swap');

  :root {
    --teal-dark:  #1B2D2A;
    --teal-mid:   #2E4F48;
    --teal-soft:  #A8DFD2;
    --teal-pale:  #D4EDE7;
    --cream:      #F4F1EB;
    --cream-dark: #DDD8CC;
    --cream-border: #C5DDD8;
    --muted:      #7A8C7F;
    --amber:      #FBDCAA;
    --amber-dark: #8B5000;
    --amber-pale: #FEF0D9;
    --slate-pale: #D9E8F5;
    --slate-dark: #1B3A5C;
    --red-pale:   #FCEBEB;
    --red-dark:   #A32D2D;
    --red-border: #F7C1C1;
    --green-pale: #D4EDE7;
    --green-dark: #1B5C50;
    --green-border:#A8DFD2;
  }

  .wrap { padding: 0 0 3rem; font-family: 'DM Sans', sans-serif; color: var(--teal-dark); }

  /* ── Hero Header ── */
  .bk-hero {
    background: var(--teal-mid); border-radius: 20px;
    padding: 28px 32px; margin-bottom: 24px;
    display: flex; align-items: center; justify-content: space-between;
    position: relative; overflow: hidden;
  }
  .bk-hero::before {
    content: ''; position: absolute; right: -30px; top: -40px;
    width: 180px; height: 180px; border-radius: 50%;
    background: rgba(168,223,210,.12);
  }
  .bk-hero::after {
    content: ''; position: absolute; right: 60px; bottom: -50px;
    width: 120px; height: 120px; border-radius: 50%;
    background: rgba(168,223,210,.08);
  }
  .bk-hero-left { position: relative; z-index: 1; }
  .bk-eyebrow { font-size: 10px; letter-spacing: 2px; text-transform: uppercase; color: var(--teal-soft); margin-bottom: 6px; font-weight: 500; }
  .bk-title { font-family: 'DM Serif Display', serif; font-size: 28px; color: #fff; margin: 0 0 4px; line-height: 1.2; }
  .bk-subtitle { font-size: 12px; color: rgba(168,223,210,.7); }

  /* ── Stats Strip ── */
  .stats-strip { display: flex; gap: 12px; margin-bottom: 20px; }
  .stat-card { flex: 1; background: #fff; border: 1.5px solid var(--cream-dark); border-radius: 12px; padding: 14px 16px; display: flex; align-items: center; gap: 12px; }
  .stat-icon { width: 36px; height: 36px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0; }
  .stat-icon.teal  { background: var(--teal-pale); }
  .stat-icon.amber { background: var(--amber-pale); }
  .stat-icon.red   { background: var(--red-pale); }
  .stat-icon.green { background: var(--green-pale); }
  .stat-num { font-size: 20px; font-weight: 700; color: var(--teal-dark); line-height: 1; }
  .stat-label { font-size: 11px; color: var(--muted); margin-top: 2px; }

  /* ── Alert ── */
  .alert-success-custom { background: var(--green-pale); color: var(--green-dark); border: 1.5px solid var(--green-border); border-radius: 12px; padding: 13px 16px; font-size: 13px; margin-bottom: 16px; }

  /* ── Search ── */
  .bk-toolbar { display: flex; gap: 10px; align-items: center; margin-bottom: 16px; }
  .bk-search-wrap { flex: 1; position: relative; }
  .bk-search-icon { position: absolute; left: 13px; top: 50%; transform: translateY(-50%); color: var(--muted); font-size: 14px; pointer-events: none; }
  .bk-search { width: 100%; border: 1.5px solid var(--cream-border); border-radius: 10px; padding: 10px 13px 10px 36px; font-size: 13px; color: var(--teal-dark); background: #fff; outline: none; transition: border-color .15s, box-shadow .15s; font-family: 'DM Sans', sans-serif; box-sizing: border-box; }
  .bk-search:focus { border-color: var(--teal-mid); box-shadow: 0 0 0 3px rgba(46,79,72,.1); }
  .bk-search::placeholder { color: #A8B8B4; }
  .bk-count { background: var(--cream); border: 1.5px solid var(--cream-dark); border-radius: 10px; padding: 10px 16px; font-size: 12px; color: var(--muted); white-space: nowrap; font-weight: 500; }

  /* ── Table Card ── */
  .bk-card { background: #fff; border: 1.5px solid var(--cream-dark); border-radius: 16px; overflow: hidden; }
  .bk-tbl { width: 100%; border-collapse: collapse; font-size: 13px; }
  .bk-tbl thead tr { background: var(--cream); border-bottom: 1.5px solid var(--cream-dark); }
  .bk-tbl thead th { padding: 12px 16px; font-size: 10px; letter-spacing: 1px; text-transform: uppercase; color: var(--muted); font-weight: 600; text-align: left; }
  .bk-tbl tbody tr { border-bottom: 1.5px solid #F0EDE6; transition: background .12s; }
  .bk-tbl tbody tr:last-child { border-bottom: none; }
  .bk-tbl tbody tr:hover { background: #FAFAF7; }
  .bk-tbl td { padding: 13px 16px; vertical-align: middle; }
  .bk-tbl td.no { color: var(--muted); font-size: 12px; width: 44px; }

  /* ── Member Cell ── */
  .member-cell { display: flex; align-items: center; gap: 9px; }
  .avatar { width: 30px; height: 30px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-size: 11px; font-weight: 700; flex-shrink: 0; }
  .av-teal  { background: #C5E8E0; color: #1B5C50; }
  .av-amber { background: var(--amber-pale); color: var(--amber-dark); }
  .av-slate { background: var(--slate-pale); color: var(--slate-dark); }
  .member-name { font-weight: 600; font-size: 13px; }

  /* ── Date Cell ── */
  .date-pill { display: inline-block; background: var(--cream); border: 1.5px solid var(--cream-dark); border-radius: 8px; padding: 4px 10px; font-size: 12px; font-weight: 500; color: var(--teal-dark); }
  .date-missing { font-size: 12px; color: var(--red-dark); font-style: italic; }

  /* ── Book List ── */
  .book-list { display: flex; flex-direction: column; gap: 4px; }
  .book-item { display: flex; align-items: center; gap: 7px; }
  .book-spine-sm { width: 6px; height: 6px; border-radius: 2px; flex-shrink: 0; }
  .spine-0 { background: var(--teal-mid); }
  .spine-1 { background: var(--amber-dark); }
  .spine-2 { background: var(--slate-dark); }
  .spine-3 { background: #6B4C9A; }
  .spine-4 { background: var(--red-dark); }
  .book-item-title { font-size: 12px; color: var(--teal-dark); }
  .book-qty { font-size: 11px; color: var(--muted); background: var(--cream); border: 1px solid var(--cream-dark); border-radius: 10px; padding: 1px 7px; }

  /* ── Status Badge ── */
  .status-badge { display: inline-flex; align-items: center; gap: 5px; font-size: 11px; padding: 5px 11px; border-radius: 20px; font-weight: 600; border: 1.5px solid; white-space: nowrap; }
  .status-badge .dot { width: 6px; height: 6px; border-radius: 50%; flex-shrink: 0; }
  .badge-kembali  { background: var(--green-pale); color: var(--green-dark); border-color: var(--green-border); }
  .badge-kembali .dot { background: var(--green-dark); }
  .badge-terlambat { background: var(--red-pale); color: var(--red-dark); border-color: var(--red-border); }
  .badge-terlambat .dot { background: var(--red-dark); }
  .badge-dipinjam { background: var(--amber-pale); color: var(--amber-dark); border-color: var(--amber); }
  .badge-dipinjam .dot { background: var(--amber-dark); }

  /* ── Empty State ── */
  .empty-state { text-align: center; padding: 60px 20px; color: var(--muted); }
  .empty-state .empty-icon { font-size: 40px; margin-bottom: 12px; }
  .empty-state p { font-size: 13px; }

  @media (max-width: 768px) {
    .stats-strip { display: none; }
    .bk-hero { padding: 20px 18px; border-radius: 14px; }
    .bk-title { font-size: 22px; }
    .bk-tbl thead th:nth-child(3),
    .bk-tbl td:nth-child(3),
    .bk-tbl thead th:nth-child(4),
    .bk-tbl td:nth-child(4) { display: none; }
  }
</style>

<div class="wrap">

  {{-- Hero Header --}}
  <div class="bk-hero">
    <div class="bk-hero-left">
      <div class="bk-eyebrow">Manajemen Perpustakaan</div>
      <h1 class="bk-title">Transaksi Peminjaman</h1>
      <div class="bk-subtitle">{{ $data->count() }} total transaksi tercatat</div>
    </div>
  </div>

  {{-- Alert Success --}}
  @if(session('success'))
    <div class="alert-success-custom">{{ session('success') }}</div>
  @endif

  {{-- Stats Strip --}}
  @php
    $totalTrx     = $data->count();
    $totalKembali = $data->where('status', 'kembali')->count();
    $totalDipinjam = $data->where('status', '!=', 'kembali')->count();
    $totalTerlambat = $data->filter(function($trx) {
      return $trx->status != 'kembali' && \Carbon\Carbon::parse($trx->tanggal_pinjam)->addDays(7)->isPast();
    })->count();
  @endphp
  <div class="stats-strip">
    <div class="stat-card">
      <div class="stat-icon teal">📋</div>
      <div><div class="stat-num">{{ $totalTrx }}</div><div class="stat-label">Total Transaksi</div></div>
    </div>
    <div class="stat-card">
      <div class="stat-icon green">✅</div>
      <div><div class="stat-num">{{ $totalKembali }}</div><div class="stat-label">Sudah Kembali</div></div>
    </div>
    <div class="stat-card">
      <div class="stat-icon amber">📖</div>
      <div><div class="stat-num">{{ $totalDipinjam }}</div><div class="stat-label">Sedang Dipinjam</div></div>
    </div>
    <div class="stat-card">
      <div class="stat-icon red">⚠️</div>
      <div><div class="stat-num">{{ $totalTerlambat }}</div><div class="stat-label">Terlambat</div></div>
    </div>
  </div>

  {{-- Toolbar --}}
  <div class="bk-toolbar">
    <div class="bk-search-wrap">
      <span class="bk-search-icon">🔍</span>
      <input class="bk-search" id="trxSearch"
             placeholder="Cari nama anggota atau judul buku..."
             oninput="filterTrx()" />
    </div>
    <div class="bk-count" id="trxCount">{{ $data->count() }} transaksi</div>
  </div>

  {{-- Table Card --}}
  <div class="bk-card">
    <table class="bk-tbl">
      <thead>
        <tr>
          <th>No</th>
          <th>Anggota</th>
          <th>Tgl Pinjam</th>
          <th>Tgl Kembali</th>
          <th>Buku</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody id="trxBody">
        @php $avColors = ['av-teal', 'av-amber', 'av-slate']; @endphp
        @forelse($data as $trx)
          @php
            $namaParts = explode(' ', $trx->anggota->user->name ?? 'AN');
            $inisial = strtoupper(substr($namaParts[0], 0, 1) . substr($namaParts[1] ?? $namaParts[0], 0, 1));
            $av = $avColors[$loop->index % 3];
            $telat = $trx->status != 'kembali' && \Carbon\Carbon::parse($trx->tanggal_pinjam)->addDays(7)->isPast();
            $namaLower = strtolower($trx->anggota->user->name ?? '');
            $bukuLower = strtolower($trx->details->pluck('buku.judul')->join(' '));
          @endphp
          <tr data-nama="{{ $namaLower }}" data-buku="{{ $bukuLower }}">

            <td class="no">{{ $loop->iteration }}</td>

            <td>
              <div class="member-cell">
                <span class="avatar {{ $av }}">{{ $inisial }}</span>
                <span class="member-name">{{ $trx->anggota->user->name ?? '-' }}</span>
              </div>
            </td>

            <td>
              <span class="date-pill">
                {{ \Carbon\Carbon::parse($trx->tanggal_pinjam)->format('d M Y') }}
              </span>
            </td>

            <td>
              @if($trx->tanggal_kembali)
                <span class="date-pill">
                  {{ \Carbon\Carbon::parse($trx->tanggal_kembali)->format('d M Y') }}
                </span>
              @else
                <span class="date-missing">Belum kembali</span>
              @endif
            </td>

            <td>
              <div class="book-list">
                @foreach($trx->details as $i => $d)
                  <div class="book-item">
                    <span class="book-spine-sm spine-{{ $i % 5 }}"></span>
                    <span class="book-item-title">{{ $d->buku->judul ?? '-' }}</span>
                    <span class="book-qty">×{{ $d->qty }}</span>
                  </div>
                @endforeach
              </div>
            </td>

            <td>
              @if($trx->status == 'kembali')
                <span class="status-badge badge-kembali"><span class="dot"></span>Kembali</span>
              @elseif($telat)
                <span class="status-badge badge-terlambat"><span class="dot"></span>Terlambat</span>
              @else
                <span class="status-badge badge-dipinjam"><span class="dot"></span>Dipinjam</span>
              @endif
            </td>

          </tr>
        @empty
          <tr>
            <td colspan="6">
              <div class="empty-state">
                <div class="empty-icon">📭</div>
                <p>Belum ada data peminjaman.</p>
              </div>
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

</div>

<script>
function filterTrx() {
  const q = document.getElementById('trxSearch').value.toLowerCase();
  const rows = document.querySelectorAll('#trxBody tr[data-nama]');
  let visible = 0;
  rows.forEach(row => {
    const match = row.dataset.nama.includes(q) || row.dataset.buku.includes(q);
    row.style.display = match ? '' : 'none';
    if (match) visible++;
  });
  document.getElementById('trxCount').textContent = visible + ' transaksi';
}
</script>

@endsection