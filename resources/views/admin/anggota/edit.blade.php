@extends('layouts.app')
@section('content')

<style>
  .wrap { padding: 0 0 2rem; }

  .pg-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px; }
  .pg-left { display: flex; align-items: center; gap: 12px; }
  .back-circle { width: 36px; height: 36px; border-radius: 50%; background: #E8F4F1; border: 1.5px solid #A8DFD2; display: flex; align-items: center; justify-content: center; color: #1B5C50; font-size: 16px; text-decoration: none; transition: background .15s; }
  .back-circle:hover { background: #C5E8E0; color: #1B5C50; }
  .pg-eyebrow { font-size: 10px; letter-spacing: 1.2px; text-transform: uppercase; color: #7AAFA5; margin-bottom: 3px; }
  .pg-title { font-size: 22px; font-weight: 700; color: #1B2D2A; margin: 0; }
  .pg-badge { background: #2E4F48; color: #A8DFD2; font-size: 11px; padding: 6px 15px; border-radius: 20px; font-weight: 500; }

  .err-box { background: #FEF0EE; border: 1.5px solid #F0997B; border-radius: 12px; padding: 14px 16px; margin-bottom: 18px; display: flex; gap: 12px; align-items: flex-start; }
  .err-icon { width: 22px; height: 22px; border-radius: 50%; background: #D85A30; color: #fff; display: flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 700; flex-shrink: 0; }
  .err-title { font-size: 11px; letter-spacing: .5px; text-transform: uppercase; color: #993C1D; font-weight: 700; margin-bottom: 4px; }
  .err-list { font-size: 12px; color: #712B13; }
  .err-list ul { margin: 4px 0 0 14px; padding: 0; }
  .err-list li { margin-bottom: 2px; }

  .form-card { background: #F4F1EB; border: 1.5px solid #C5DDD8; border-radius: 16px; padding: 26px 24px 22px; }

  .section-pill { display: inline-flex; align-items: center; gap: 7px; background: #2E4F48; color: #A8DFD2; font-size: 10px; letter-spacing: 1px; text-transform: uppercase; font-weight: 600; padding: 5px 13px; border-radius: 20px; margin: 22px 0 14px; }
  .section-pill:first-of-type { margin-top: 0; }
  .pill-dot { width: 6px; height: 6px; border-radius: 50%; background: #5DCAA5; flex-shrink: 0; }

  .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
  .form-group { display: flex; flex-direction: column; gap: 5px; margin-bottom: 14px; }
  .form-group:last-child { margin-bottom: 0; }

  label { font-size: 12px; font-weight: 600; color: #1B2D2A; letter-spacing: .2px; }
  .req { color: #D85A30; margin-left: 2px; }
  .opt { font-size: 10px; color: #7A8C7F; font-weight: 400; margin-left: 5px; }

  .form-input { border: 1.5px solid #C5DDD8; border-radius: 9px; padding: 10px 13px; font-size: 13px; color: #1B2D2A; background: #FFFFFF; outline: none; width: 100%; box-sizing: border-box; transition: border-color .15s, box-shadow .15s; }
  .form-input:focus { border-color: #2E4F48; box-shadow: 0 0 0 3px rgba(46,79,72,.1); }
  .form-input::placeholder { color: #A8B8B4; }
  .form-input.is-error { border-color: #D85A30; background: #FEF8F6; }
  textarea.form-input { resize: vertical; }
  .hint { font-size: 11px; color: #7A8C7F; margin-top: 2px; }

  .form-actions { display: flex; gap: 10px; padding-top: 20px; margin-top: 20px; border-top: 1.5px solid #C5DDD8; }
  .btn-save { display: inline-flex; align-items: center; gap: 8px; background: #2E4F48; color: #D4EDE7; border: none; border-radius: 9px; padding: 11px 26px; font-size: 13px; font-weight: 700; cursor: pointer; text-decoration: none; transition: background .15s; }
  .btn-save:hover { background: #1B2D2A; color: #D4EDE7; }
  .btn-cancel { display: inline-flex; align-items: center; background: #fff; color: #5A7A74; border: 1.5px solid #C5DDD8; border-radius: 9px; padding: 11px 20px; font-size: 13px; font-weight: 500; text-decoration: none; transition: all .15s; }
  .btn-cancel:hover { background: #E8F4F1; border-color: #A8DFD2; color: #1B2D2A; }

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
      <a href="{{ route('anggota.index') }}" class="back-circle">&#8592;</a>
      <div>
        <div class="pg-eyebrow">Manajemen Anggota</div>
        <div class="pg-title">Edit Anggota</div>
      </div>
    </div>
    <span class="pg-badge">Form Edit</span>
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
    <form action="{{ route('anggota.update', $anggota->id) }}" method="POST">
      @csrf
      @method('PUT')

      {{-- Akun --}}
      <div class="section-pill"><span class="pill-dot"></span>Informasi Akun</div>
      <div class="form-row">
        <div class="form-group">
          <label>Nama Lengkap <span class="req">*</span></label>
          <input class="form-input {{ $errors->has('name') ? 'is-error' : '' }}"
                 name="name"
                 placeholder="contoh: Andi Rahmat"
                 value="{{ old('name', $anggota->user->name) }}" required>
        </div>
        <div class="form-group">
          <label>Email <span class="req">*</span></label>
          <input type="email"
                 class="form-input {{ $errors->has('email') ? 'is-error' : '' }}"
                 name="email"
                 placeholder="contoh: andi@sekolah.sch.id"
                 value="{{ old('email', $anggota->user->email) }}" required>
        </div>
      </div>

      {{-- Data Siswa --}}
      <div class="section-pill"><span class="pill-dot"></span>Data Siswa</div>
      <div class="form-row">
        <div class="form-group">
          <label>NIS <span class="req">*</span></label>
          <input class="form-input {{ $errors->has('nis') ? 'is-error' : '' }}"
                 name="nis"
                 placeholder="contoh: 2024001"
                 value="{{ old('nis', $anggota->nis) }}" required>
        </div>
        <div class="form-group">
          <label>Kelas <span class="req">*</span></label>
          <input class="form-input {{ $errors->has('kelas') ? 'is-error' : '' }}"
                 name="kelas"
                 placeholder="contoh: XI-A"
                 value="{{ old('kelas', $anggota->kelas) }}" required>
        </div>
      </div>

      {{-- Kontak --}}
      <div class="section-pill"><span class="pill-dot"></span>Kontak &amp; Alamat</div>
      <div class="form-group">
        <label>No HP <span class="opt">(opsional)</span></label>
        <input class="form-input" name="no_hp"
               placeholder="contoh: 081234567890"
               value="{{ old('no_hp', $anggota->no_hp) }}">
        <span class="hint">Digunakan untuk keperluan notifikasi</span>
      </div>
      <div class="form-group">
        <label>Alamat <span class="opt">(opsional)</span></label>
        <textarea class="form-input" name="alamat" rows="3"
                  placeholder="Alamat lengkap siswa">{{ old('alamat', $anggota->alamat) }}</textarea>
      </div>

      <div class="form-actions">
        <button type="submit" class="btn-save">Update Anggota</button>
        <a href="{{ route('anggota.index') }}" class="btn-cancel">Batal</a>
      </div>

    </form>
  </div>

</div>

@endsection