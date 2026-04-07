@extends('layouts.app')
@section('content')

<style>
  @import url('https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:wght@400;500;600&display=swap');

  :root {
    --teal-dark:  #1B2D2A;
    --teal-mid:   #2E4F48;
    --teal-soft:  #A8DFD2;
    --teal-pale:  #D4EDE7;
    --cream:      #F4F1EB;
    --cream-dark: #DDD8CC;
    --amber:      #FBDCAA;
    --amber-dark: #8B5000;
    --amber-pale: #FEF0D9;
    --slate-pale: #D9E8F5;
    --slate-dark: #1B3A5C;
    --muted:      #7A8C7F;
    --red-pale:   #FCEBEB;
    --red-dark:   #A32D2D;
    --red-border: #F7C1C1;
  }

  .bk-wrap {
    padding: 0 0 3rem;
    font-family: 'DM Sans', sans-serif;
    color: var(--teal-dark);
  }

  /* ── Hero Header ── */
  .bk-hero {
    background: var(--teal-mid);
    border-radius: 20px;
    padding: 28px 32px;
    margin-bottom: 24px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    position: relative;
    overflow: hidden;
  }
  .bk-hero::before {
    content: '';
    position: absolute;
    right: -30px; top: -40px;
    width: 180px; height: 180px;
    border-radius: 50%;
    background: rgba(168,223,210,.12);
  }
  .bk-hero::after {
    content: '';
    position: absolute;
    right: 60px; bottom: -50px;
    width: 120px; height: 120px;
    border-radius: 50%;
    background: rgba(168,223,210,.08);
  }
  .bk-hero-left { position: relative; z-index: 1; }
  .bk-eyebrow {
    font-size: 10px; letter-spacing: 2px; text-transform: uppercase;
    color: var(--teal-soft); margin-bottom: 6px; font-weight: 500;
  }
  .bk-title {
    font-family: 'DM Serif Display', serif;
    font-size: 28px; color: #fff;
    margin: 0 0 4px; line-height: 1.2;
  }
  .bk-subtitle { font-size: 12px; color: rgba(168,223,210,.7); }

  .btn-add-buku {
    position: relative; z-index: 1;
    display: inline-flex; align-items: center; gap: 8px;
    background: var(--teal-pale); color: var(--teal-mid);
    border: none; border-radius: 10px;
    padding: 11px 22px; font-size: 13px; font-weight: 600;
    cursor: pointer; text-decoration: none;
    transition: background .15s, transform .1s;
    font-family: 'DM Sans', sans-serif;
  }
  .btn-add-buku:hover { background: #fff; transform: translateY(-1px); color: var(--teal-mid); }
  .btn-add-buku .plus-icon {
    width: 20px; height: 20px; border-radius: 50%;
    background: var(--teal-mid); color: var(--teal-pale);
    display: inline-flex; align-items: center; justify-content: center;
    font-size: 14px; line-height: 1;
  }

  /* ── Stats Strip ── */
  .stats-strip {
    display: flex; gap: 12px; margin-bottom: 20px;
  }
  .stat-card {
    flex: 1; background: #fff;
    border: 1.5px solid var(--cream-dark);
    border-radius: 12px; padding: 14px 16px;
    display: flex; align-items: center; gap: 12px;
  }
  .stat-icon {
    width: 36px; height: 36px; border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 16px; flex-shrink: 0;
  }
  .stat-icon.teal  { background: var(--teal-pale); }
  .stat-icon.amber { background: var(--amber-pale); }
  .stat-icon.slate { background: var(--slate-pale); }
  .stat-num { font-size: 20px; font-weight: 700; color: var(--teal-dark); line-height: 1; }
  .stat-label { font-size: 11px; color: var(--muted); margin-top: 2px; }

  /* ── Search ── */
  .bk-toolbar {
    display: flex; gap: 10px; align-items: center; margin-bottom: 16px;
  }
  .bk-search-wrap {
    flex: 1; position: relative;
  }
  .bk-search-icon {
    position: absolute; left: 13px; top: 50%; transform: translateY(-50%);
    color: var(--muted); font-size: 14px; pointer-events: none;
  }
  .bk-search {
    width: 100%; border: 1.5px solid var(--cream-dark);
    border-radius: 10px; padding: 10px 13px 10px 36px;
    font-size: 13px; color: var(--teal-dark);
    background: #fff; outline: none;
    transition: border-color .15s, box-shadow .15s;
    font-family: 'DM Sans', sans-serif;
    box-sizing: border-box;
  }
  .bk-search:focus { border-color: var(--teal-mid); box-shadow: 0 0 0 3px rgba(46,79,72,.1); }
  .bk-search::placeholder { color: #A8B8B4; }
  .bk-count {
    background: var(--cream); border: 1.5px solid var(--cream-dark);
    border-radius: 10px; padding: 10px 16px;
    font-size: 12px; color: var(--muted); white-space: nowrap;
    font-weight: 500;
  }

  /* ── Table Card ── */
  .bk-card {
    background: #fff;
    border: 1.5px solid var(--cream-dark);
    border-radius: 16px;
    overflow: hidden;
  }

  .bk-tbl { width: 100%; border-collapse: collapse; font-size: 13px; }

  .bk-tbl thead tr {
    background: var(--cream);
    border-bottom: 1.5px solid var(--cream-dark);
  }
  .bk-tbl thead th {
    padding: 12px 16px;
    font-size: 10px; letter-spacing: 1px;
    text-transform: uppercase; color: var(--muted);
    font-weight: 600; text-align: left;
  }

  .bk-tbl tbody tr {
    border-bottom: 1.5px solid #F0EDE6;
    transition: background .12s;
  }
  .bk-tbl tbody tr:last-child { border-bottom: none; }
  .bk-tbl tbody tr:hover { background: #FAFAF7; }

  .bk-tbl td { padding: 13px 16px; vertical-align: middle; }
  .bk-tbl td.no { color: var(--muted); font-size: 12px; width: 44px; }

  /* Book title cell */
  .book-cell { display: flex; align-items: center; gap: 10px; }
  .book-spine {
    width: 8px; border-radius: 3px; flex-shrink: 0;
    align-self: stretch; min-height: 32px;
  }
  .spine-0 { background: var(--teal-mid); }
  .spine-1 { background: var(--amber-dark); }
  .spine-2 { background: var(--slate-dark); }
  .spine-3 { background: #6B4C9A; }
  .spine-4 { background: #A32D2D; }
  .book-info .book-title { font-weight: 600; color: var(--teal-dark); font-size: 13px; }
  .book-info .book-meta  { font-size: 11px; color: var(--muted); margin-top: 1px; }

  .year-badge {
    display: inline-block;
    background: var(--cream); border: 1.5px solid var(--cream-dark);
    border-radius: 20px; padding: 3px 10px;
    font-size: 11px; font-weight: 600; color: var(--teal-dark);
  }

  /* Actions */
  .bk-actions { display: flex; gap: 6px; }
  .bk-btn {
    display: inline-flex; align-items: center; gap: 5px;
    border-radius: 7px; padding: 6px 12px;
    font-size: 11px; font-weight: 600;
    cursor: pointer; border: 1.5px solid;
    transition: opacity .15s, transform .1s;
    white-space: nowrap; text-decoration: none;
    font-family: 'DM Sans', sans-serif;
  }
  .bk-btn:hover { opacity: .8; transform: translateY(-1px); }
  .bk-edit { background: var(--amber-pale); color: var(--amber-dark); border-color: var(--amber); }
  .bk-del  { background: var(--red-pale);   color: var(--red-dark);   border-color: var(--red-border); }

  /* Empty state */
  .empty-state {
    text-align: center; padding: 60px 20px;
    color: var(--muted);
  }
  .empty-state .empty-icon { font-size: 40px; margin-bottom: 12px; }
  .empty-state p { font-size: 13px; }

  @media (max-width: 768px) {
    .stats-strip { display: none; }
    .bk-hero { padding: 20px 18px; border-radius: 14px; }
    .bk-title { font-size: 22px; }
    .bk-tbl thead th:nth-child(4),
    .bk-tbl td:nth-child(4),
    .bk-tbl thead th:nth-child(3),
    .bk-tbl td:nth-child(3) { display: none; }
  }
</style>

<div class="bk-wrap">

  {{-- Hero Header --}}
  <div class="bk-hero">
    <div class="bk-hero-left">
      <div class="bk-eyebrow">Katalog Perpustakaan</div>
      <h1 class="bk-title">Data Buku</h1>
      <div class="bk-subtitle">{{ $bukus->count() }} buku tersedia di katalog</div>
    </div>
    <a href="{{ route('buku.create') }}" class="btn-add-buku">
      <span class="plus-icon">+</span>
      Tambah Buku
    </a>
  </div>

  {{-- Stats Strip --}}
  <div class="stats-strip">
    <div class="stat-card">
      <div class="stat-icon teal">📚</div>
      <div>
        <div class="stat-num">{{ $bukus->count() }}</div>
        <div class="stat-label">Total Buku</div>
      </div>
    </div>
    <div class="stat-card">
      <div class="stat-icon amber">✏️</div>
      <div>
        <div class="stat-num">{{ $bukus->pluck('penulis')->unique()->count() }}</div>
        <div class="stat-label">Penulis</div>
      </div>
    </div>
    <div class="stat-card">
      <div class="stat-icon slate">🏢</div>
      <div>
        <div class="stat-num">{{ $bukus->pluck('penerbit')->unique()->count() }}</div>
        <div class="stat-label">Penerbit</div>
      </div>
    </div>
  </div>

  {{-- Toolbar --}}
  <div class="bk-toolbar">
    <div class="bk-search-wrap">
      <span class="bk-search-icon">🔍</span>
      <input class="bk-search" id="bukuSearch"
             placeholder="Cari judul, penulis, atau penerbit..."
             oninput="filterBuku()" />
    </div>
    <div class="bk-count" id="bukuCount">{{ $bukus->count() }} buku</div>
  </div>

  {{-- Table Card --}}
  <div class="bk-card">
    <table class="bk-tbl">
      <thead>
        <tr>
          <th>No</th>
          <th>Judul Buku</th>
          <th>Penerbit</th>
          <th>Tahun</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody id="bukuBody">
        @forelse($bukus as $buku)
          @php $spineClass = 'spine-' . ($loop->index % 5); @endphp
          <tr
            data-judul="{{ strtolower($buku->judul) }}"
            data-penulis="{{ strtolower($buku->penulis) }}"
            data-penerbit="{{ strtolower($buku->penerbit) }}"
          >
            <td class="no">{{ $loop->iteration }}</td>

            <td>
              <div class="book-cell">
                <div class="book-spine {{ $spineClass }}"></div>
                <div class="book-info">
                  <div class="book-title">{{ $buku->judul }}</div>
                  <div class="book-meta">{{ $buku->penulis }}</div>
                </div>
              </div>
            </td>

            <td style="color:var(--muted); font-size:12px;">{{ $buku->penerbit }}</td>

            <td>
              <span class="year-badge">{{ $buku->tahun_terbit }}</span>
            </td>

            <td>
              <div class="bk-actions">
                <a href="{{ route('buku.edit', $buku->id) }}" class="bk-btn bk-edit">
                  ✏️ Edit
                </a>
                <form action="{{ route('buku.destroy', $buku->id) }}" method="POST" style="display:inline">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="bk-btn bk-del"
                          onclick="return confirm('Yakin hapus buku \"{{ $buku->judul }}\"?')">
                    🗑 Hapus
                  </button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="5">
              <div class="empty-state">
                <div class="empty-icon">📭</div>
                <p>Belum ada data buku.<br>Tambahkan buku pertama kamu!</p>
              </div>
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

</div>

<script>
function filterBuku() {
  const q = document.getElementById('bukuSearch').value.toLowerCase();
  const rows = document.querySelectorAll('#bukuBody tr[data-judul]');
  let visible = 0;
  rows.forEach(row => {
    const match = row.dataset.judul.includes(q)
                || row.dataset.penulis.includes(q)
                || row.dataset.penerbit.includes(q);
    row.style.display = match ? '' : 'none';
    if (match) visible++;
  });
  document.getElementById('bukuCount').textContent = visible + ' buku';
}
</script>

@endsection