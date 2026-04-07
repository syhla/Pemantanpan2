@extends('layouts.app')

@section('content')
<div class="container">

    <h3 class="mb-4">Form Peminjaman Buku</h3>

    <form action="{{ route('peminjaman.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Nama Anggota</label>
            <input type="text" class="form-control" 
                value="{{ $anggota->user->name }}" readonly>
        </div>

        <h5>Pilih Buku</h5>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Pilih</th>
                    <th>Judul Buku</th>
                    <th>Stok</th>
                    <th>Qty</th>
                </tr>
            </thead>

            <tbody>
                @foreach($bukus as $buku)
                <tr>
                    <td>
                        <input type="checkbox" name="buku_id[]" value="{{ $buku->id }}">
                    </td>
                    <td>{{ $buku->judul }}</td>
                    <td>{{ $buku->stok }}</td>
                    <td width="120">
                        <input type="number" name="qty[]" class="form-control" value="1" min="1">
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <button class="btn btn-primary">Pinjam Buku</button>
        <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">Kembali</a>

    </form>
</div>
@endsection