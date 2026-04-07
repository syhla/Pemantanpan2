@extends('layouts.app')

@section('content')
<div class="container">

    <h3 class="mb-4">Data Peminjaman Buku</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('peminjaman.create') }}" class="btn btn-primary mb-3">
        + Pinjam Buku
    </a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Anggota</th>
                <th>Tgl Pinjam</th>
                <th>Tgl Kembali</th>
                <th>Buku</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @foreach($data as $trx)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $trx->anggota->user->name }}</td>
                <td>{{ $trx->tanggal_pinjam }}</td>
                <td>{{ $trx->tanggal_kembali ?? '-' }}</td>

                <td>
                    <ul>
                        @foreach($trx->details as $detail)
                            <li>{{ $detail->buku->judul }} ({{ $detail->qty }})</li>
                        @endforeach
                    </ul>
                </td>

                <td>
                    @if($trx->status == 'dipinjam')
                        <span class="badge bg-warning">Dipinjam</span>
                    @else
                        <span class="badge bg-success">Kembali</span>
                    @endif
                </td>

                <td>
                    @if($trx->status == 'dipinjam')
                    <form action="{{ route('peminjaman.kembali',$trx->id) }}" method="POST">
                        @csrf
                        <button class="btn btn-success btn-sm">
                            Kembalikan
                        </button>
                    </form>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</div>
@endsection