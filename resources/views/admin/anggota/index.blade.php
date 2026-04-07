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

  .bk-wrap { padding: 0 0 3rem; font-family: 'DM Sans', sans-serif; color: var(--teal-dark); }

  /* Hero Header */
  .bk-hero { background: var(--teal-mid); border-radius: 20px; padding: 28px 32px; margin-bottom: 24px; display: flex; align-items: center; justify-content: space-between; position: relative; overflow: hidden; }
  .bk-hero::before { content: ''; position: absolute; right: -30px; top: -40px; width: 180px; height: 180px; border-radius: 50%; background: rgba(168,223,210,.12); }
  .bk-hero::after { content: ''; position: absolute; right: 60px; bottom: -50px; width: 120px; height: 120px; border-radius: 50%; background: rgba(168,223,210,.08); }
  .bk-hero-left { position: relative; z-index: 1; }
  .bk-eyebrow { font-size: 10px; letter-spacing: 2px; text-transform: uppercase; color: var(--teal-soft); margin-bottom: 6px; font-weight: 500; }
  .bk-title { font-family: 'DM Serif Display', serif; font-size: 28px; color: #fff; margin: 0 0 4px; line-height: 1.2; }
  .bk-subtitle { font-size: 12px; color: rgba(168,223,210,.7); }

  .btn-add-anggota { position: relative; z-index: 1; display: inline-flex; align-items: center; gap: 8px; background: var(--teal-pale); color: var(--teal-mid); border: none; border-radius: 10px; padding: 11px 22px; font-size: 13px; font-weight: 600; cursor: pointer; text-decoration: none; transition: background .15s, transform .1s; font-family: 'DM Sans', sans-serif; }
  .btn-add-anggota:hover { background: #fff; transform: translateY(-1px); color: var(--teal-mid); }
  .btn-add-anggota .plus-icon { width: 20px; height: 20px; border-radius: 50%; background: var(--teal-mid); color: var(--teal-pale); display: inline-flex; align-items: center; justify-content: center; font-size: 14px; line-height: 1; }

  /* Toolbar & Search */
  .bk-toolbar { display: flex; gap: 10px; align-items: center; margin-bottom: 16px; }
  .bk-search-wrap { flex: 1; position: relative; }
  .bk-search-icon { position: absolute; left: 13px; top: 50%; transform: translateY(-50%); color: var(--muted); font-size: 14px; pointer-events: none; }
  .bk-search { width: 100%; border: 1.5px solid var(--cream-dark); border-radius: 10px; padding: 10px 13px 10px 36px; font-size: 13px; color: var(--teal-dark); background: #fff; outline: none; transition: border-color .15s, box-shadow .15s; font-family: 'DM Sans', sans-serif; box-sizing: border-box; }
  .bk-search:focus { border-color: var(--teal-mid); box-shadow: 0 0 0 3px rgba(46,79,72,.1); }
  .bk-search::placeholder { color: #A8B8B4; }
  .bk-count { background: var(--cream); border: 1.5px solid var(--cream-dark); border-radius: 10px; padding: 10px 16px; font-size: 12px; color: var(--muted); white-space: nowrap; font-weight: 500; }

  /* Table Card */
  .bk-card { background: #fff; border: 1.5px solid var(--cream-dark); border-radius: 16px; overflow: hidden; }
  .bk-tbl { width: 100%; border-collapse: collapse; font-size: 13px; }
  .bk-tbl thead tr { background: var(--cream); border-bottom: 1.5px solid var(--cream-dark); }
  .bk-tbl thead th { padding: 12px 16px; font-size: 10px; letter-spacing: 1px; text-transform: uppercase; color: var(--muted); font-weight: 600; text-align: left; }
  .bk-tbl tbody tr { border-bottom: 1.5px solid #F0EDE6; transition: background .12s; }
  .bk-tbl tbody tr:last-child { border-bottom: none; }
  .bk-tbl tbody tr:hover { background: #FAFAF7; }
  .bk-tbl td { padding: 13px 16px; vertical-align: middle; }
  .bk-tbl td.no { color: var(--muted); font-size: 12px; width: 44px; }

  /* Avatar + badge */
  .name-cell { display: flex; align-items: center; gap: 8px; }
  .avatar { width: 30px; height: 30px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 11px; font-weight: 600; flex-shrink: 0; }
  .av-teal  { background: var(--teal-pale); color: var(--teal-dark); }
  .av-amber { background: var(--amber-pale); color: var(--amber-dark); }
  .av-slate { background: var(--slate-pale); color: var(--slate-dark); }
  .badge { font-size: 11px; padding: 3px 9px; border-radius: 20px; font-weight: 500; display: inline-block; }

  /* Actions */
  .bk-actions { display: flex; gap: 6px; }
  .bk-btn { display: inline-flex; align-items: center; gap: 5px; border-radius: 7px; padding: 6px 12px; font-size: 11px; font-weight: 600; cursor: pointer; border: 1.5px solid; transition: opacity .15s, transform .1s; white-space: nowrap; text-decoration: none; font-family: 'DM Sans', sans-serif; }
  .bk-btn:hover { opacity: .8; transform: translateY(-1px); }
  .bk-edit { background: var(--amber-pale); color: var(--amber-dark); border-color: var(--amber); }
  .bk-reset{ background: var(--teal-pale); color: var(--teal-dark); border-color: var(--teal-soft); }
  .bk-del  { background: var(--red-pale);   color: var(--red-dark);   border-color: var(--red-border); }

  @media (max-width:768px){
    .bk-tbl thead th:nth-child(4), .bk-tbl td:nth-child(4),
    .bk-tbl thead th:nth-child(6), .bk-tbl td:nth-child(6) { display:none; }
    /* Kelas tetap tampil di semua layar */
  }

  /* Password alert */
  .password-alert { margin-bottom: 16px; padding: 12px 16px; background: #DFF2BF; color: #4F8A10; border-radius: 8px; display: flex; align-items: center; justify-content: space-between; }
  .password-alert button { padding: 6px 12px; border:none; background: var(--teal-mid); color:#fff; border-radius:6px; cursor:pointer; }
</style>

<div class="bk-wrap">

  {{-- Hero Header --}}
  <div class="bk-hero">
    <div class="bk-hero-left">
      <div class="bk-eyebrow">Manajemen Perpustakaan</div>
      <h1 class="bk-title">Data Anggota</h1>
      <div class="bk-subtitle">{{ $anggotas->count() }} anggota terdaftar</div>
    </div>
    <a href="{{ route('anggota.create') }}" class="btn-add-anggota">
      <span class="plus-icon">+</span>
      Tambah Anggota
    </a>
  </div>

  {{-- Password Baru Alert --}}
  @if(session('password'))
    <div class="password-alert">
      <span>Password baru: <strong id="newPassword">{{ session('password') }}</strong></span>
      <button onclick="copyPassword()">Copy</button>
    </div>
    <script>
      function copyPassword() {
        const text = document.getElementById('newPassword').textContent;
        navigator.clipboard.writeText(text).then(() => alert('Password berhasil dicopy!'));
      }
    </script>
  @endif

  {{-- Toolbar / Search --}}
  <div class="bk-toolbar">
    <div class="bk-search-wrap">
      <span class="bk-search-icon">🔍</span>
      <input type="text" class="bk-search" id="searchInput" placeholder="Cari nama, NIS, atau kelas..." oninput="filterTable()">
    </div>
    <div class="bk-count" id="totalInfo">{{ $anggotas->count() }} anggota</div>
  </div>

  {{-- Table Card --}}
  <div class="bk-card">
    <table class="bk-tbl">
      <thead>
        <tr>
          <th class="no">No</th>
          <th>Nama</th>
          <th>Email</th>
          <th>NIS</th>
          <th>Kelas</th>
          <th>No HP</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody id="tableBody">
        @php $avColors = ['av-teal','av-amber','av-slate']; @endphp
        @foreach($anggotas as $a)
          @php
            $namaParts = explode(' ', $a->user->name ?? 'AN');
            $inisial = strtoupper(substr($namaParts[0],0,1).substr($namaParts[1]??$namaParts[0],0,1));
            $av = $avColors[$loop->index % 3];
          @endphp
          <tr data-nama="{{ strtolower($a->user->name ?? '') }}" data-nis="{{ strtolower($a->nis) }}" data-kelas="{{ strtolower($a->kelas ?? '') }}">
            <td class="no">{{ $loop->iteration }}</td>
            <td>
              <div class="name-cell">
                <span class="avatar {{ $av }}">{{ $inisial }}</span>
                {{ $a->user->name ?? '-' }}
              </div>
            </td>
            <td>{{ $a->user->email ?? '-' }}</td>
            <td>{{ $a->nis ?? '-' }}</td>
            <td><span class="badge">{{ $a->kelas ?? '-' }}</span></td>
            <td>{{ $a->no_hp ?? '-' }}</td>
            <td>
              <div class="bk-actions">
                <a href="{{ route('anggota.edit', $a->id) }}" class="bk-btn bk-edit">Edit</a>
                <a href="{{ route('anggota.resetPassword', $a->id) }}" class="bk-btn bk-reset" onclick="return confirm('Reset password {{ $a->user->name ?? 'siswa ini' }}?')">Reset</a>
                <form action="{{ route('anggota.destroy', $a->id) }}" method="POST" style="display:inline">
                  @csrf @method('DELETE')
                  <button type="submit" class="bk-btn bk-del" onclick="return confirm('Yakin hapus {{ $a->user->name ?? 'anggota ini' }}?')">Hapus</button>
                </form>
              </div>
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>

<script>
function filterTable() {
  const q = document.getElementById('searchInput').value.toLowerCase();
  const rows = document.querySelectorAll('#tableBody tr');
  let visible = 0;
  rows.forEach(row => {
    const nama = row.dataset.nama || '';
    const nis = row.dataset.nis || '';
    const kelas = row.dataset.kelas || '';
    const match = nama.includes(q) || nis.includes(q) || kelas.includes(q);
    row.style.display = match ? '' : 'none';
    if(match) visible++;
  });
  document.getElementById('totalInfo').textContent = visible + ' anggota';
}
</script>

@endsection