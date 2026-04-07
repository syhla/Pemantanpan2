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
    --cream-dark: #C5DDD8;
    --muted:      #7A8C7F;
    --amber:      #FBDCAA;
    --amber-dark: #8B5000;
    --amber-pale: #FEF0D9;
    --red-pale:   #FEF0EE;
    --red-border: #F0997B;
    --red-dark:   #993C1D;
    --red-text:   #712B13;
  }

  .wrap { padding: 0 0 3rem; font-family: 'DM Sans', sans-serif; color: var(--teal-dark); }

  /* ── Header ── */
  .pg-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; }
  .pg-left { display: flex; align-items: center; gap: 12px; }
  .back-circle {
    width: 36px; height: 36px; border-radius: 50%;
    background: #E8F4F1; border: 1.5px solid var(--cream-dark);
    display: flex; align-items: center; justify-content: center;
    color: var(--teal-mid); font-size: 16px; text-decoration: none;
    transition: background .15s;
  }
  .back-circle:hover { background: var(--teal-pale); color: var(--teal-mid); }
  .pg-eyebrow { font-size: 10px; letter-spacing: 1.2px; text-transform: uppercase; color: #7AAFA5; margin-bottom: 3px; }
  .pg-title {
    font-family: 'DM Serif Display', serif;
    font-size: 22px; color: var(--teal-dark); margin: 0;
  }
  .pg-badge {
    background: var(--teal-mid); color: var(--teal-soft);
    font-size: 11px; padding: 6px 15px; border-radius: 20px; font-weight: 500;
  }

  /* ── Error Box ── */
  .err-box {
    background: var(--red-pale); border: 1.5px solid var(--red-border);
    border-radius: 12px; padding: 14px 16px; margin-bottom: 18px;
    display: flex; gap: 12px; align-items: flex-start;
  }
  .err-icon {
    width: 22px; height: 22px; border-radius: 50%;
    background: #D85A30; color: #fff;
    display: flex; align-items: center; justify-content: center;
    font-size: 12px; font-weight: 700; flex-shrink: 0;
  }
  .err-title { font-size: 11px; letter-spacing: .5px; text-transform: uppercase; color: var(--red-dark); font-weight: 700; margin-bottom: 4px; }
  .err-list { font-size: 12px; color: var(--red-text); }
  .err-list ul { margin: 4px 0 0 14px; padding: 0; }
  .err-list li { margin-bottom: 2px; }

  /* ── Form Card ── */
  .form-card {
    background: var(--cream); border: 1.5px solid var(--cream-dark);
    border-radius: 16px; padding: 26px 24px 22px;
  }

  /* ── Section Pill ── */
  .section-pill {
    display: inline-flex; align-items: center; gap: 7px;
    background: var(--teal-mid); color: var(--teal-soft);
    font-size: 10px; letter-spacing: 1px; text-transform: uppercase;
    font-weight: 600; padding: 5px 13px; border-radius: 20px;
    margin: 22px 0 14px;
  }
  .section-pill:first-of-type { margin-top: 0; }
  .pill-dot { width: 6px; height: 6px; border-radius: 50%; background: #5DCAA5; flex-shrink: 0; }

  /* ── Form Elements ── */
  .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
  .form-group { display: flex; flex-direction: column; gap: 5px; margin-bottom: 14px; }
  .form-group:last-child { margin-bottom: 0; }

  label { font-size: 12px; font-weight: 600; color: var(--teal-dark); letter-spacing: .2px; }
  .req { color: #D85A30; margin-left: 2px; }

  .form-input {
    border: 1.5px solid var(--cream-dark); border-radius: 9px;
    padding: 10px 13px; font-size: 13px; color: var(--teal-dark);
    background: #fff; outline: none; width: 100%; box-sizing: border-box;
    transition: border-color .15s, box-shadow .15s;
    font-family: 'DM Sans', sans-serif;
  }
  .form-input:focus { border-color: var(--teal-mid); box-shadow: 0 0 0 3px rgba(46,79,72,.1); }
  .form-input::placeholder { color: #A8B8B4; }
  .form-input.is-error { border-color: #D85A30; background: #FEF8F6; }
  .hint { font-size: 11px; color: var(--muted); margin-top: 2px; }

  /* ── Actions ── */
  .form-actions {
    display: flex; gap: 10px;
    padding-top: 20px; margin-top: 20px;
    border-top: 1.5px solid var(--cream-dark);
  }
  .btn-save {
    display: inline-flex; align-items: center; gap: 8px;
    background: var(--teal-mid); color: var(--teal-pale);
    border: none; border-radius: 9px; padding: 11px 26px;
    font-size: 13px; font-weight: 700; cursor: pointer;
    text-decoration: none; transition: background .15s;
    font-family: 'DM Sans', sans-serif;
  }
  .btn-save:hover { background: var(--teal-dark); color: var(--teal-pale); }
  .btn-cancel {
    display: inline-flex; align-items: center;
    background: #fff; color: #5A7A74;
    border: 1.5px solid var(--cream-dark); border-radius: 9px;
    padding: 11px 20px; font-size: 13px; font-weight: 500;
    text-decoration: none; transition: all .15s;
  }
  .btn-cancel:hover { background: #E8F4F1; border-color: var(--teal-soft); color: var(--teal-dark); }

  @media (max-width: 576px) {
    .form-row { grid-template-columns: 1fr; }
    .form-card { padding: 18px 14px; }
    .pg-header { flex-direction: column; align-items: flex-start; gap: 10px; }
  }
</style>

<div class="wrap">

  {{-- Header --}}
  <div class="pg-header">
    <div class="pg-left">
      <a href="{{ route('buku.index') }}" class="back-circle">&#8592;</a>
      <div>
        <div class="pg-eyebrow">Katalog Perpustakaan</div>
        <div class="pg-title">Tambah Buku Baru</div>
      </div>
    </div>
    <span class="pg-badge">Form Tambah Buku</span>
  </div>

  {{-- Error --}}
  @if($errors->any())
    <div class="err-box">
      <div class="err-icon">!</div>
      <div>
        <div class="err-title">Mohon periksa kembali</div>
        <div class="err-list">
          <ul>
            @foreach($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      </div>
    </div>
  @endif

  {{-- Form Card --}}
  <div class="form-card">
    <form action="{{ route('buku.store') }}" method="POST">
      @csrf

      {{-- Identitas Buku --}}
      <div class="section-pill"><span class="pill-dot"></span>Identitas Buku</div>
      <div class="form-row">
        <div class="form-group">
          <label>Kode Buku <span class="req">*</span></label>
          <input class="form-input {{ $errors->has('kode_buku') ? 'is-error' : '' }}"
                 type="text" name="kode_buku"
                 placeholder="contoh: BK-001"
                 value="{{ old('kode_buku') }}" required>
          <span class="hint">Kode unik untuk identifikasi buku</span>
        </div>
        <div class="form-group">
          <label>Tahun Terbit <span class="req">*</span></label>
          <input class="form-input {{ $errors->has('tahun_terbit') ? 'is-error' : '' }}"
                 type="number" name="tahun_terbit"
                 placeholder="contoh: 2023"
                 value="{{ old('tahun_terbit') }}" required>
        </div>
      </div>

      <div class="form-group">
        <label>Judul Buku <span class="req">*</span></label>
        <input class="form-input {{ $errors->has('judul') ? 'is-error' : '' }}"
               type="text" name="judul"
               placeholder="contoh: Laskar Pelangi"
               value="{{ old('judul') }}" required>
      </div>

      {{-- Penerbit & Penulis --}}
      <div class="section-pill"><span class="pill-dot"></span>Penulis &amp; Penerbit</div>
      <div class="form-row">
        <div class="form-group">
          <label>Penulis <span class="req">*</span></label>
          <input class="form-input {{ $errors->has('penulis') ? 'is-error' : '' }}"
                 type="text" name="penulis"
                 placeholder="contoh: Andrea Hirata"
                 value="{{ old('penulis') }}" required>
        </div>
        <div class="form-group">
          <label>Penerbit <span class="req">*</span></label>
          <input class="form-input {{ $errors->has('penerbit') ? 'is-error' : '' }}"
                 type="text" name="penerbit"
                 placeholder="contoh: Bentang Pustaka"
                 value="{{ old('penerbit') }}" required>
        </div>
      </div>

      <div class="form-actions">
        <button type="submit" class="btn-save">Simpan Buku</button>
        <a href="{{ route('buku.index') }}" class="btn-cancel">Batal</a>
      </div>

    </form>
  </div>

</div>

@endsection