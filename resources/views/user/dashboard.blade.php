@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-4">Dashboard Saya</h3>

    <div class="card">
        <div class="card-header">Riwayat Peminjaman Saya</div>
        <div class="card-body">

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal Pinjam</th>
                        <th>Status</th>
                        <th>Buku</th>
                    </tr>
                </thead>

                <tbody>
                @forelse($riwayat as $trx)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $trx->tanggal_pinjam }}</td>
                        <td>
                            @if($trx->status == 'dipinjam')
                                <span class="badge bg-warning">Dipinjam</span>
                            @else
                                <span class="badge bg-success">Kembali</span>
                            @endif
                        </td>
                        <td>
                            <ul>
                            @foreach($trx->details as $d)
                                <li>{{ $d->buku->judul }} ({{ $d->qty }})</li>
                            @endforeach
                            </ul>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">
                            Belum pernah meminjam buku 📚
                        </td>
                    </tr>
                @endforelse
                </tbody>

            </table>

        </div>
    </div>
</div>
@endsection